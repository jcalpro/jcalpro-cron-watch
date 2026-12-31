<?php
/**
 * Administrator-only integration for Cron Watch.
 *
 * @package JcalPro\CronWatch
 */

namespace JcalPro\CronWatch;

use JcalPro\Admin\Navigation;

defined( 'ABSPATH' ) || exit;

final class Plugin {
    const VERSION = '1.0.0';
    const SLUG = 'jcalpro-cron-watch';
    const CHECK_ACTION = 'jcalpro_cron_watch_inspect';
    const NONCE = 'jcalpro_cron_watch_nonce';

    private $plugin_file;

    private function __construct( $plugin_file ) {
        $this->plugin_file = $plugin_file;
    }

    public static function boot( $plugin_file ) {
        if ( ! is_admin() ) {
            return;
        }
        $plugin = new self( $plugin_file );
        Navigation::add_tool(
            self::SLUG,
            __( 'Cron Watch', 'jcalpro-cron-watch' ),
            __( 'Inspect scheduled and overdue WordPress events and review cron dispatch settings.', 'jcalpro-cron-watch' ),
            array( $plugin, 'render_page' )
        );
        add_action( 'admin_enqueue_scripts', array( $plugin, 'enqueue_assets' ) );
    }

    public function enqueue_assets( $hook_suffix ) {
        if ( Navigation::hook( self::SLUG ) !== $hook_suffix || ! current_user_can( Navigation::CAPABILITY ) ) {
            return;
        }
        wp_enqueue_style( self::SLUG, plugin_dir_url( $this->plugin_file ) . 'assets/jcalpro-cron-watch.css', array(), self::VERSION );
    }

    public function render_page() {
        if ( ! current_user_can( Navigation::CAPABILITY ) ) {
            wp_die( esc_html__( 'You do not have permission to view this page.', 'jcalpro-cron-watch' ), '', array( 'response' => 403 ) );
            return;
        }

        $supported = ! is_multisite();
        $result = null;
        if ( $supported && isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST[ self::CHECK_ACTION ] ) ) {
            check_admin_referer( self::CHECK_ACTION, self::NONCE );
            // Do not call _get_cron_array(): it can upgrade a legacy option.
            // Reading through get_option() respects WordPress's normal cache.
            $result = Inspector::scan( get_option( 'cron', array() ), time() );
        }

        require plugin_dir_path( $this->plugin_file ) . 'views/admin-page.php';
    }
}
