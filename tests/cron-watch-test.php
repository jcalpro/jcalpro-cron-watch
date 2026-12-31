<?php
/**
 * Standalone synthetic regression checks; never loads WordPress.
 */
if ( 'cli' !== PHP_SAPI ) {
    exit;
}
define( 'ABSPATH', __DIR__ );
require __DIR__ . '/../includes/class-jcalpro-inspector.php';

use JcalPro\CronWatch\Inspector;

function verify( $condition, $message ) {
    if ( ! $condition ) {
        fwrite( STDERR, "FAIL: $message\n" );
        exit( 1 );
    }
    echo "PASS: $message\n";
}

$now = 1800000000;
$single = array( 'schedule' => false, 'args' => array( 'private-value' ) );
$repeat = array( 'schedule' => 'hourly', 'interval' => 3600, 'args' => array() );
$repeat2 = array( 'schedule' => 'daily', 'interval' => 86400, 'args' => array() );
$queue = array(
    'version' => 2,
    $now + 60 => array( 'next_hook' => array( 'next' => $repeat ) ),
    $now - 300 => array( 'late_hook' => array( 'secret_hash' => $single, 'two' => $repeat, 'three' => $repeat2 ) ),
    $now - 299 => array( 'recent_hook' => array( 'recent' => $single ) ),
    $now => array( 'now_hook' => array( 'now' => $single ) ),
    $now - 900 => array( 'oldest_hook' => array( 'oldest' => $repeat ) ),
);
$original = $queue;
$result = Inspector::scan( $queue, $now );
verify( '' === $result['error'] && ! $result['partial'], 'Valid queue' );
verify( 7 === $result['total'] && 4 === $result['overdue'] && 2 === $result['due'] && 1 === $result['future'], 'Threshold boundary and event counts' );
verify( 4 === $result['recurring'] && 3 === $result['single'], 'Recurring and one-time counts' );
verify( $now - 900 === $result['oldest_overdue'] && $now + 60 === $result['next_future'], 'Earliest observed timestamps' );
verify( 'oldest_hook' === $result['rows'][0]['hook'] && 'next_hook' === $result['rows'][4]['hook'], 'Rows sorted oldest first' );
verify( 3 === $result['rows'][1]['count'] && 2 === $result['rows'][1]['recurring'] && $result['rows'][1]['mixed_intervals'], 'Hook/time grouping and mixed intervals' );
verify( $original === $queue, 'Input unchanged' );
verify( false === strpos( serialize( $result ), 'private-value' ) && false === strpos( serialize( $result ), 'secret_hash' ), 'No arguments or hashes returned' );

$empty = Inspector::scan( array(), $now );
verify( 0 === $empty['total'] && '' === $empty['error'], 'Empty queue' );
verify( 'version' === Inspector::scan( array( $now => array() ), $now )['error'], 'Legacy format is not upgraded' );
verify( 'format' === Inspector::scan( 'invalid', $now )['error'], 'Malformed option' );
$invalid = Inspector::scan( array( 'version' => 2, 'badtime' => array(), $now => array( 'bad_hook' => null, 'bad_record' => array( 'x' => null ), 'valid' => array( 'x' => $single ) ) ), $now );
verify( 3 === $invalid['invalid'] && 1 === $invalid['total'], 'Malformed nodes skipped without hiding valid events' );

$large = array( 'version' => 2 );
for ( $i = 220; $i >= 1; --$i ) {
    $large[ $now + $i ] = array( 'hook' => array( 'x' => $single ) );
}
$bounded = Inspector::scan( $large, $now );
verify( 220 === $bounded['total'] && 100 === count( $bounded['rows'] ), 'Display cap does not reduce count' );
verify( $now + 1 === $bounded['rows'][0]['timestamp'] && $now + 100 === $bounded['rows'][99]['timestamp'], 'Earliest groups retained from an unsorted option' );
$partial = Inspector::scan( $large, $now, 3 );
verify( $partial['partial'] && 1 === $partial['total'], 'Partial scan explicitly flagged' );
$short = Inspector::scan( array( 'version' => 2, $now => array( str_repeat( 'x', 400 ) => array( 'event' => $single ) ) ), $now );
verify( 240 === strlen( $short['rows'][0]['hook'] ) && $short['rows'][0]['truncated_hook'], 'Bounded hook display' );
echo "Cron Watch regression checks passed.\n";
