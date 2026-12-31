<?php
/**
 * Bounded, read-only inspection of the native WordPress cron option.
 *
 * @package JcalPro\CronWatch
 */

namespace JcalPro\CronWatch;

defined( 'ABSPATH' ) || exit;

final class Inspector {
    const GRACE_SECONDS = 300;
    const MAX_NODES = 20000;
    const MAX_ROWS = 100;
    const MAX_SCAN_SECONDS = 0.25;

    /**
     * Count individual event records, retaining only a bounded set of display rows.
     * No callbacks, event arguments, hashes, queries or writes are performed here.
     *
     * @param mixed $cron Raw WordPress cron option.
     * @param int   $now  Unix timestamp at inspection.
     * @param int   $limit Optional lower traversal budget for tests.
     * @return array Snapshot.
     */
    public static function scan( $cron, $now, $limit = self::MAX_NODES ) {
        $result = array(
            'now' => $now,
            'error' => '',
            'partial' => false,
            'invalid' => 0,
            'total' => 0,
            'overdue' => 0,
            'due' => 0,
            'future' => 0,
            'recurring' => 0,
            'single' => 0,
            'oldest_overdue' => null,
            'next_future' => null,
            'rows' => array(),
        );

        if ( ! is_array( $cron ) ) {
            $result['error'] = 'format';
            return $result;
        }
        if ( empty( $cron ) ) {
            return $result;
        }
        if ( ! isset( $cron['version'] ) || 2 !== $cron['version'] ) {
            $result['error'] = 'version';
            return $result;
        }

        $limit = max( 1, min( self::MAX_NODES, (int) $limit ) );
        $deadline = microtime( true ) + self::MAX_SCAN_SECONDS;
        $visited = 0;
        // Max-heap: when full, replace the latest retained group with an earlier one.
        $heap = new \SplPriorityQueue();
        $heap->setExtractFlags( \SplPriorityQueue::EXTR_BOTH );

        foreach ( $cron as $timestamp => $hooks ) {
            if ( 'version' === $timestamp ) {
                continue;
            }
            if ( ++$visited > $limit || microtime( true ) >= $deadline ) {
                $result['partial'] = true;
                break;
            }
            if ( ! is_int( $timestamp ) || $timestamp < 1 || $timestamp > 253402300799 || ! is_array( $hooks ) || empty( $hooks ) ) {
                ++$result['invalid'];
                continue;
            }

            if ( $timestamp <= $now - self::GRACE_SECONDS ) {
                $status = 'overdue';
            } elseif ( $timestamp <= $now ) {
                $status = 'due';
            } else {
                $status = 'future';
            }

            foreach ( $hooks as $hook => $events ) {
                if ( ++$visited > $limit || microtime( true ) >= $deadline ) {
                    $result['partial'] = true;
                    break 2;
                }
                if ( ( ! is_string( $hook ) && ! is_int( $hook ) ) || '' === (string) $hook || ! is_array( $events ) || empty( $events ) ) {
                    ++$result['invalid'];
                    continue;
                }
                $count = 0;
                $recurring = 0;
                $interval = null;
                $mixed = false;

                foreach ( $events as $event ) {
                    if ( ++$visited > $limit || microtime( true ) >= $deadline ) {
                        $result['partial'] = true;
                        break;
                    }
                    if ( ! is_array( $event ) || ! array_key_exists( 'schedule', $event ) || ! ( false === $event['schedule'] || ( is_string( $event['schedule'] ) && '' !== $event['schedule'] ) ) ) {
                        ++$result['invalid'];
                        continue;
                    }
                    ++$count;
                    ++$result['total'];
                    ++$result[ $status ];
                    if ( 'overdue' === $status && ( null === $result['oldest_overdue'] || $timestamp < $result['oldest_overdue'] ) ) {
                        $result['oldest_overdue'] = $timestamp;
                    }
                    if ( 'future' === $status && ( null === $result['next_future'] || $timestamp < $result['next_future'] ) ) {
                        $result['next_future'] = $timestamp;
                    }
                    if ( false === $event['schedule'] ) {
                        ++$result['single'];
                    } else {
                        ++$result['recurring'];
                        ++$recurring;
                        $seconds = isset( $event['interval'] ) && is_int( $event['interval'] ) && $event['interval'] > 0 ? $event['interval'] : 0;
                        if ( null !== $interval && $seconds !== $interval ) {
                            $mixed = true;
                        }
                        $interval = $seconds;
                    }
                }

                if ( $count > 0 ) {
                    $row = array(
                        'timestamp' => $timestamp,
                        'hook' => substr( (string) $hook, 0, 240 ),
                        'truncated_hook' => strlen( (string) $hook ) > 240,
                        'status' => $status,
                        'count' => $count,
                        'recurring' => $recurring,
                        'interval' => $mixed ? null : $interval,
                        'mixed_intervals' => $mixed,
                    );
                    // Include hook name in priority for a deterministic tie-break.
                    // Sort by timestamp first, then the bounded display name.
                    $priority = array( $timestamp, $row['hook'] );
                    if ( $heap->count() < self::MAX_ROWS ) {
                        $heap->insert( $row, $priority );
                    } elseif ( $priority < $heap->top()['priority'] ) {
                        $heap->extract();
                        $heap->insert( $row, $priority );
                    }
                }

                if ( $result['partial'] ) {
                    break 2;
                }
            }
        }

        $rows = array();
        while ( ! $heap->isEmpty() ) {
            $entry = $heap->extract();
            $rows[] = $entry['data'];
        }
        $result['rows'] = array_reverse( $rows );
        return $result;
    }
}
