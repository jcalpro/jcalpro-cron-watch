<?php
/**
 * Escaped Cron Watch administrator view.
 *
 * @package JcalPro\CronWatch
 */

namespace JcalPro\CronWatch;

defined( 'ABSPATH' ) || exit;

$disabled = defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON;
$alternate = defined( 'ALTERNATE_WP_CRON' ) && ALTERNATE_WP_CRON;
?>
<div class="wrap jcalpro-cronwatch">
    <div class="jcalpro-cronwatch-shell">
        <header class="jcalpro-cronwatch-header">
            <div class="jcalpro-cronwatch-brand">
                <div class="jcalpro-cronwatch-mark" aria-hidden="true">J.</div>
                <div>
                    <span class="jcalpro-cronwatch-kicker">JCALPRO</span>
                    <h1><?php esc_html_e( 'Cron Watch', 'jcalpro-cron-watch' ); ?></h1>
                    <p><?php esc_html_e( 'Inspect the WordPress cron queue and investigate delayed scheduled events.', 'jcalpro-cron-watch' ); ?></p>
                </div>
            </div>
            <span class="jcalpro-cronwatch-version"><?php echo esc_html( 'v' . Plugin::VERSION ); ?></span>
        </header>

        <section class="jcalpro-cronwatch-panel jcalpro-cronwatch-run" aria-labelledby="jcalpro-cronwatch-inspect">
            <div>
                <h2 id="jcalpro-cronwatch-inspect"><?php esc_html_e( 'Scheduled event inspection', 'jcalpro-cron-watch' ); ?></h2>
                <p class="jcalpro-cronwatch-url"><?php echo esc_html( home_url( '/' ) ); ?></p>
                <p><?php esc_html_e( 'Read the current queue. No jobs are run, rescheduled or deleted by this tool.', 'jcalpro-cron-watch' ); ?></p>
            </div>
            <?php if ( $supported ) : ?>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=' . Plugin::SLUG ) ); ?>">
                    <?php wp_nonce_field( Plugin::CHECK_ACTION, Plugin::NONCE ); ?>
                    <button type="submit" class="jcalpro-cronwatch-button" name="<?php echo esc_attr( Plugin::CHECK_ACTION ); ?>" value="1"><?php echo esc_html( null === $result ? __( 'Inspect cron queue', 'jcalpro-cron-watch' ) : __( 'Inspect again', 'jcalpro-cron-watch' ) ); ?></button>
                </form>
            <?php endif; ?>
        </section>

        <?php if ( ! $supported ) : ?>
            <div class="jcalpro-cronwatch-notice" role="status"><?php esc_html_e( 'This release supports single-site WordPress installations only.', 'jcalpro-cron-watch' ); ?></div>
        <?php else : ?>
            <section class="jcalpro-cronwatch-panel" aria-labelledby="jcalpro-cronwatch-config">
                <h2 id="jcalpro-cronwatch-config"><?php esc_html_e( 'Cron configuration', 'jcalpro-cron-watch' ); ?></h2>
                <div class="jcalpro-cronwatch-status">
                    <div><span>DISABLE_WP_CRON</span><strong class="jcalpro-cronwatch-cyan"><?php echo esc_html( $disabled ? __( 'True', 'jcalpro-cron-watch' ) : __( 'False / not set', 'jcalpro-cron-watch' ) ); ?></strong><small><?php echo esc_html( $disabled ? __( 'Normal automatic spawning disabled', 'jcalpro-cron-watch' ) : __( 'Normal automatic spawning permitted', 'jcalpro-cron-watch' ) ); ?></small></div>
                    <div><span>ALTERNATE_WP_CRON</span><strong class="jcalpro-cronwatch-cyan"><?php echo esc_html( $alternate ? __( 'True', 'jcalpro-cron-watch' ) : __( 'False / not set', 'jcalpro-cron-watch' ) ); ?></strong></div>
                    <div><span><?php esc_html_e( 'Site timezone', 'jcalpro-cron-watch' ); ?></span><strong><?php echo esc_html( wp_timezone_string() ); ?></strong></div>
                    <div><span><?php esc_html_e( 'External scheduler', 'jcalpro-cron-watch' ); ?></span><strong><?php esc_html_e( 'Not verified', 'jcalpro-cron-watch' ); ?></strong><small><?php esc_html_e( 'Server cron and execution history are outside this inspection.', 'jcalpro-cron-watch' ); ?></small></div>
                </div>
                <p><?php echo esc_html( $disabled ? __( 'Traffic-driven cron is disabled. This can be intentional; verify that a server scheduler or other approved runner processes due events.', 'jcalpro-cron-watch' ) : __( 'WordPress permits its normal automatic cron spawning. This setting does not establish that a runner is working.', 'jcalpro-cron-watch' ) ); ?></p>
            </section>

            <?php if ( null === $result ) : ?>
                <section class="jcalpro-cronwatch-panel">
                    <h2><?php esc_html_e( 'Ready to inspect', 'jcalpro-cron-watch' ); ?></h2>
                    <p><?php esc_html_e( 'Run an inspection to count scheduled events, see overdue hooks and identify the next pending work.', 'jcalpro-cron-watch' ); ?></p>
                </section>
            <?php elseif ( '' !== $result['error'] ) : ?>
                <div class="jcalpro-cronwatch-notice" role="alert"><?php echo esc_html( 'version' === $result['error'] ? __( 'The stored cron option has an unsupported or legacy format. No upgrade or repair was attempted.', 'jcalpro-cron-watch' ) : __( 'The cron option could not be interpreted as an event array. No changes were attempted.', 'jcalpro-cron-watch' ) ); ?></div>
            <?php else : ?>
                <?php if ( $result['partial'] || $result['invalid'] > 0 ) : ?>
                    <div class="jcalpro-cronwatch-notice" role="status">
                        <?php if ( $result['partial'] ) : ?>
                            <p><?php esc_html_e( 'Partial inspection: the traversal limit was reached. All counts and earliest-event times apply only to the inspected records.', 'jcalpro-cron-watch' ); ?></p>
                        <?php endif; ?>
                        <?php if ( $result['invalid'] > 0 ) : ?>
                            <p><?php echo esc_html( sprintf( __( '%s malformed queue entries were skipped. Valid-event counts do not include them.', 'jcalpro-cron-watch' ), number_format_i18n( $result['invalid'] ) ) ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="jcalpro-cronwatch-summary">
                    <?php
                    $stats = array(
                        array( 'total', __( 'Scheduled events', 'jcalpro-cron-watch' ), 'cyan', __( 'Individual event records', 'jcalpro-cron-watch' ) ),
                        array( 'overdue', __( 'Overdue', 'jcalpro-cron-watch' ), 'amber', __( 'At least 5 minutes past due', 'jcalpro-cron-watch' ) ),
                        array( 'due', __( 'Due now', 'jcalpro-cron-watch' ), 'cyan', __( 'Due less than 5 minutes ago', 'jcalpro-cron-watch' ) ),
                        array( 'future', __( 'Upcoming', 'jcalpro-cron-watch' ), 'accent', __( 'Scheduled after inspection time', 'jcalpro-cron-watch' ) ),
                    );
                    foreach ( $stats as $stat ) :
                        ?>
                        <article class="jcalpro-cronwatch-stat">
                            <span><?php echo esc_html( $stat[1] . ( $result['partial'] ? ' (scanned)' : '' ) ); ?></span>
                            <strong class="<?php echo esc_attr( 'jcalpro-cronwatch-' . $stat[2] ); ?>"><?php echo esc_html( number_format_i18n( $result[ $stat[0] ] ) ); ?></strong>
                            <p><?php echo esc_html( $stat[3] ); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <section class="jcalpro-cronwatch-panel" aria-labelledby="jcalpro-cronwatch-analysis">
                    <h2 id="jcalpro-cronwatch-analysis"><?php esc_html_e( 'Queue findings', 'jcalpro-cron-watch' ); ?></h2>
                    <p><?php echo esc_html( sprintf( __( 'Snapshot: %s. All displayed times use the site timezone.', 'jcalpro-cron-watch' ), wp_date( 'Y-m-d H:i:s T', $result['now'] ) ) ); ?></p>
                    <?php if ( $result['total'] > 0 ) : ?>
                        <div class="jcalpro-cronwatch-distribution" aria-hidden="true">
                            <?php foreach ( array( 'overdue', 'due', 'future' ) as $category ) : ?>
                                <span class="<?php echo esc_attr( 'jcalpro-cronwatch-' . $category . '-bar' ); ?>" style="<?php echo esc_attr( 'width:' . number_format( 100 * $result[ $category ] / $result['total'], 4, '.', '' ) . '%' ); ?>"></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="jcalpro-cronwatch-status">
                        <div><span><?php esc_html_e( 'Recurring events', 'jcalpro-cron-watch' ); ?></span><strong><?php echo esc_html( number_format_i18n( $result['recurring'] ) ); ?></strong></div>
                        <div><span><?php esc_html_e( 'One-time events', 'jcalpro-cron-watch' ); ?></span><strong><?php echo esc_html( number_format_i18n( $result['single'] ) ); ?></strong></div>
                        <div><span><?php esc_html_e( 'Oldest observed overdue', 'jcalpro-cron-watch' ); ?></span><strong><?php echo esc_html( null === $result['oldest_overdue'] ? __( 'None observed', 'jcalpro-cron-watch' ) : wp_date( 'Y-m-d H:i:s T', $result['oldest_overdue'] ) ); ?></strong></div>
                        <div><span><?php esc_html_e( 'Earliest observed upcoming', 'jcalpro-cron-watch' ); ?></span><strong><?php echo esc_html( null === $result['next_future'] ? __( 'None observed', 'jcalpro-cron-watch' ) : wp_date( 'Y-m-d H:i:s T', $result['next_future'] ) ); ?></strong></div>
                    </div>
                    <?php if ( $result['overdue'] > 0 ) : ?>
                        <article class="jcalpro-cronwatch-finding jcalpro-cronwatch-finding-review">
                            <h3><?php esc_html_e( 'Overdue events found', 'jcalpro-cron-watch' ); ?></h3>
                            <p><?php esc_html_e( 'Inspect the oldest hooks below. A persistent backlog can indicate a stalled runner, long-running work or application errors. Check the relevant plugin logs and server scheduler before changing any events.', 'jcalpro-cron-watch' ); ?></p>
                        </article>
                    <?php elseif ( $result['partial'] || $result['invalid'] > 0 ) : ?>
                        <article class="jcalpro-cronwatch-finding jcalpro-cronwatch-finding-review">
                            <h3><?php esc_html_e( 'No overdue events in inspected records', 'jcalpro-cron-watch' ); ?></h3>
                            <p><?php esc_html_e( 'The inspection was incomplete or some queue entries could not be interpreted. The full queue cannot be assessed.', 'jcalpro-cron-watch' ); ?></p>
                        </article>
                    <?php else : ?>
                        <article class="jcalpro-cronwatch-finding">
                            <h3><?php esc_html_e( 'No events beyond the overdue threshold', 'jcalpro-cron-watch' ); ?></h3>
                            <p><?php esc_html_e( 'This snapshot shows no scheduled events at least five minutes late. It does not verify successful past executions or future dispatch.', 'jcalpro-cron-watch' ); ?></p>
                        </article>
                    <?php endif; ?>
                    <article class="jcalpro-cronwatch-finding">
                        <h3><?php esc_html_e( 'Action Scheduler is separate', 'jcalpro-cron-watch' ); ?></h3>
                        <p><?php esc_html_e( 'WooCommerce and other plugins may keep background actions in separate tables. This tool sees native WordPress cron hooks only; it does not count, query or process those actions or their logs. Review the Scheduled Actions screen separately if available.', 'jcalpro-cron-watch' ); ?></p>
                    </article>
                </section>

                <section class="jcalpro-cronwatch-panel" aria-labelledby="jcalpro-cronwatch-events">
                    <h2 id="jcalpro-cronwatch-events"><?php esc_html_e( 'Scheduled hooks', 'jcalpro-cron-watch' ); ?></h2>
                    <p><?php echo esc_html( sprintf( __( 'Up to %s earliest observed hook/time groups, with identical hooks at the same scheduled time combined. Arguments and event hashes are not displayed.', 'jcalpro-cron-watch' ), number_format_i18n( Inspector::MAX_ROWS ) ) ); ?></p>
                    <?php if ( empty( $result['rows'] ) ) : ?>
                        <p><?php esc_html_e( 'No valid scheduled hooks were observed.', 'jcalpro-cron-watch' ); ?></p>
                    <?php else : ?>
                        <div class="jcalpro-cronwatch-table-wrap jcalpro-cronwatch-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Scheduled hooks table', 'jcalpro-cron-watch' ); ?>">
                            <table class="jcalpro-cronwatch-table">
                                <thead><tr><th scope="col"><?php esc_html_e( 'Hook', 'jcalpro-cron-watch' ); ?></th><th scope="col"><?php esc_html_e( 'Scheduled time', 'jcalpro-cron-watch' ); ?></th><th scope="col"><?php esc_html_e( 'Status', 'jcalpro-cron-watch' ); ?></th><th scope="col"><?php esc_html_e( 'Events', 'jcalpro-cron-watch' ); ?></th><th scope="col"><?php esc_html_e( 'Recurrence', 'jcalpro-cron-watch' ); ?></th></tr></thead>
                                <tbody>
                                <?php
                                $labels = array( 'overdue' => __( 'Overdue', 'jcalpro-cron-watch' ), 'due' => __( 'Due now', 'jcalpro-cron-watch' ), 'future' => __( 'Upcoming', 'jcalpro-cron-watch' ) );
                                $colors = array( 'overdue' => 'amber', 'due' => 'cyan', 'future' => 'accent' );
                                foreach ( $result['rows'] as $row ) :
                                    $recurrence = __( 'One-time', 'jcalpro-cron-watch' );
                                    if ( $row['recurring'] > 0 ) {
                                        $recurrence = $row['recurring'] === $row['count'] ? __( 'Recurring', 'jcalpro-cron-watch' ) : __( 'Mixed', 'jcalpro-cron-watch' );
                                    }
                                    ?>
                                    <tr>
                                        <td><code><?php echo esc_html( $row['hook'] . ( $row['truncated_hook'] ? '…' : '' ) ); ?></code></td>
                                        <td><?php echo esc_html( wp_date( 'Y-m-d H:i:s', $row['timestamp'] ) ); ?><small><?php
                                            $difference = abs( $result['now'] - $row['timestamp'] );
                                            echo esc_html( $difference < 60 ? ( 'future' === $row['status'] ? __( 'In less than a minute', 'jcalpro-cron-watch' ) : __( 'Less than a minute late', 'jcalpro-cron-watch' ) ) : sprintf( 'future' === $row['status'] ? __( 'In %s', 'jcalpro-cron-watch' ) : __( '%s late', 'jcalpro-cron-watch' ), human_time_diff( $result['now'], $row['timestamp'] ) ) );
                                        ?></small></td>
                                        <td class="<?php echo esc_attr( 'jcalpro-cronwatch-' . $colors[ $row['status'] ] ); ?>"><?php echo esc_html( $labels[ $row['status'] ] ); ?></td>
                                        <td><?php echo esc_html( number_format_i18n( $row['count'] ) ); ?></td>
                                        <td><?php echo esc_html( $recurrence ); ?>
                                            <?php if ( $row['recurring'] > 0 ) : ?>
                                                <small><?php echo esc_html( $row['mixed_intervals'] ? __( 'Different intervals', 'jcalpro-cron-watch' ) : ( $row['interval'] ? sprintf( __( 'Every %s seconds', 'jcalpro-cron-watch' ), number_format_i18n( $row['interval'] ) ) : __( 'Interval not recorded', 'jcalpro-cron-watch' ) ) ); ?></small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <p class="jcalpro-cronwatch-footnote"><?php esc_html_e( 'The five-minute overdue threshold is a diagnostic convention, not a WordPress failure rule. The scan reads the existing cron option once through WordPress, then limits traversal and display. Reading an unusually large option can still consume memory. Normal WordPress processing of an admin page may run independently of this plugin. No execution history, task runtime, disk I/O or server cron status is measured.', 'jcalpro-cron-watch' ); ?></p>
        <footer class="jcalpro-cronwatch-footer">
            <span><?php esc_html_e( 'No telemetry. No scheduled checks. No custom database writes.', 'jcalpro-cron-watch' ); ?></span>
            <a href="https://jcal.pro/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Built by Joseph (Joe) Calcagno · JCALPRO', 'jcalpro-cron-watch' ); ?></a>
        </footer>
    </div>
</div>
