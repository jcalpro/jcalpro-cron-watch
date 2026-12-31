<?php
/**
 * Plugin Name: JCALPRO Cron Watch
 * Plugin URI: https://jcal.pro/
 * Description: Inspect the WordPress cron queue, overdue events and dispatch configuration without running or changing scheduled jobs.
 * Version: 1.0.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Joseph (Joe) Calcagno
 * Author URI: https://jcal.pro/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: jcalpro-cron-watch
 *
 * @package JcalPro\CronWatch
 */

namespace JcalPro\CronWatch;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/class-jcalpro-navigation.php';
require_once __DIR__ . '/includes/class-jcalpro-inspector.php';
require_once __DIR__ . '/includes/class-jcalpro-cron-watch.php';

add_action( 'init', static function () {
    Plugin::boot( __FILE__ );
} );
