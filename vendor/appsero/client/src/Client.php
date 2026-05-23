<?php
namespace Easyel\Vendor\Appsero;

/**
 * Appsero Client
 *
 * This class is necessary to set project data
 */
class Client {

    /**
     * The client version
     *
     * @var string
     */
    public $version = '2.0.4';

    /**
     * Hash identifier of the plugin
     *
     * @var string
     */
    public $hash;

    /**
     * Name of the plugin
     *
     * @var string
     */
    public $name;

    /**
     * The plugin/theme file path
     *
     * @example .../wp-content/plugins/test-slug/test-slug.php
     *
     * @var string
     */
    public $file;

    /**
     * Main plugin file
     *
     * @example test-slug/test-slug.php
     *
     * @var string
     */
    public $basename;

    /**
     * Slug of the plugin
     *
     * @example test-slug
     *
     * @var string
     */
    public $slug;

    /**
     * The project version
     *
     * @var string
     */
    public $project_version;

    /**
     * The project type
     *
     * @var string
     */
    public $type;

    /**
     * Textdomain
     *
     * @var string
     */
    public $textdomain;

    /**
     * The Object of Insights Class
     *
     * @var object
     */
    private $insights;


    /**
     * Initialize the class
     *
     * @param string $hash hash of the plugin
     * @param string $name readable name of the plugin
     * @param string $file main plugin file path
     */
    public function __construct( $hash, $name, $file ) {
        $this->hash = $hash;
        $this->name = $name;
        $this->file = $file;

        $this->set_basename_and_slug();
    }

    /**
     * Initialize insights class
     *
     * @return \Easyel\Vendor\Appsero\Insights
     */
    public function insights() {
        if ( ! class_exists( __NAMESPACE__ . '\Insights' ) ) {
            require_once __DIR__ . '/Insights.php';
        }

        // if already instantiated, return the cached one
        if ( $this->insights ) {
            return $this->insights;
        }

        $this->insights = new Insights( $this );

        return $this->insights;
    }

    /**
     * Initialize plugin/theme updater
     *
     * @return void
     */
    public function updater() {
        // do not show update notice on ajax request and rest api request
        if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
            return;
        }

        // show deprecated notice
        _deprecated_function( __CLASS__ . '::updater', '2.0', '\Appsero\Updater::init($client);, for more details please visit: https://appsero.com/docs/appsero-developers-guide/appsero-client/appsero-sdk-updater-changes/' );

        // initialize the new updater
        if ( method_exists( '\Easyel\Vendor\Appsero\Updater', 'init' ) ) {
            \Easyel\Vendor\Appsero\Updater::init( $this );
        }
    }

    /**
     * API Endpoint
     *
     * @return string
     */
    public function endpoint() {
        $endpoint = apply_filters( 'appsero_endpoint', 'https://api.appsero.com' );

        return trailingslashit( $endpoint );
    }

    /**
     * Set project basename, slug and version
     *
     * @return void
     */
    protected function set_basename_and_slug() {
        $is_theme = false;

        // Walk every registered theme root (supports custom theme roots
        // registered via register_theme_directory(), not just WP_CONTENT_DIR/themes).
        $theme_roots = function_exists( 'get_theme_roots' ) ? (array) get_theme_roots() : array();
        $roots       = array();
        if ( function_exists( 'get_theme_root' ) ) {
            $roots[] = trailingslashit( wp_normalize_path( get_theme_root() ) );
            foreach ( array_unique( array_values( $theme_roots ) ) as $relative_root ) {
                $roots[] = trailingslashit( wp_normalize_path( get_theme_root( $relative_root ) ) );
            }
        }
        $roots         = array_unique( $roots );
        $file_normalized = wp_normalize_path( $this->file );

        $matched_root = '';
        foreach ( $roots as $root ) {
            if ( '' !== $root && 0 === strpos( $file_normalized, $root ) ) {
                $matched_root = $root;
                $is_theme     = true;
                break;
            }
        }

        if ( ! $is_theme ) {
            $this->basename = plugin_basename( $this->file );

            list( $this->slug, $mainfile ) = explode( '/', $this->basename );

            require_once ABSPATH . 'wp-admin/includes/plugin.php';

            $plugin_data = get_plugin_data( $this->file, false, false );

            $this->project_version = $plugin_data['Version'];
            $this->type            = 'plugin';
        } else {
            $this->basename = ltrim( substr( $file_normalized, strlen( $matched_root ) ), '/' );

            list( $this->slug, $mainfile ) = explode( '/', $this->basename );

            $theme = wp_get_theme( $this->slug );

            $this->project_version = $theme->version;
            $this->type            = 'theme';
        }

        $this->textdomain = $this->slug;
    }

    /**
     * Send request to remote endpoint
     *
     * @param array  $params
     * @param string $route
     *
     * @return array|WP_Error array of results including HTTP headers or WP_Error if the request failed
     */
    public function send_request( $params, $route, $blocking = false ) {
        $url = $this->endpoint() . $route;

        $headers = [
            'user-agent' => 'Appsero/' . md5( esc_url( home_url() ) ) . ';',
            'Accept'     => 'application/json',
        ];

        $response = wp_remote_post(
            $url,
            [
                'method'      => 'POST',
                'timeout'     => 30,
                'redirection' => 5,
                'httpversion' => '1.0',
                'blocking'    => $blocking,
                'headers'     => $headers,
                'body'        => array_merge( $params, [ 'client' => $this->version ] ),
                'cookies'     => [],
            ]
        );

        return $response;
    }

    /**
     * Check if the current server is localhost
     *
     * @return bool
     */
    public function is_local_server() {
        $is_local = isset( $_SERVER['REMOTE_ADDR'] ) && in_array( $_SERVER['REMOTE_ADDR'], [ '127.0.0.1', '::1' ], true );

        return apply_filters( 'appsero_is_local', $is_local );
    }

    /**
     * Translate function _e()
     */
    // phpcs:ignore
    public function _etrans( $text ) {
        call_user_func( '_e', $text, $this->textdomain );
    }

    /**
     * Translate function __()
     */
    // phpcs:ignore
    public function __trans( $text ) {
        return call_user_func( '__', $text, $this->textdomain );
    }

    /**
     * Set project textdomain
     */
    public function set_textdomain( $textdomain ) {
        $this->textdomain = $textdomain;
    }
}
