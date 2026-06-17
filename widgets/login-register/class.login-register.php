<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easyel_Login_Register {
    public function __construct() {
        add_action( 'wp_ajax_eel_login', [$this, 'easyel_handle_login'] );
        add_action( 'wp_ajax_nopriv_eel_login', [$this, 'easyel_handle_login'] );
        add_action( 'wp_ajax_eel_register', [$this, 'easyel_handle_register'] );
        add_action( 'wp_ajax_nopriv_eel_register', [$this, 'easyel_handle_register'] );
    }
    
    /**
	 * Handle login form submission
	 */
	public function easyel_handle_login() {

        $posted_nonce = '';
        if ( ! empty( $_POST['eel_login_nonce'] ) ) {
            $posted_nonce = sanitize_text_field( wp_unslash( $_POST['eel_login_nonce'] ) );
        } elseif ( ! empty( $_POST['nonce'] ) ) {
            $posted_nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
        }
        if ( ! $posted_nonce || ! wp_verify_nonce( $posted_nonce, 'easy_elements_nonce' ) ) {
            return wp_send_json_error( ['msg' => 'security failed!'] );
        }

        if ( is_user_logged_in() ) {
            return wp_send_json_error( ['msg' => 'You are already logged in.'] );
        }

        $user_login = !empty($_POST['user']) ? sanitize_user( wp_unslash( $_POST['user'] ) ) : '';
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
        $user_pass  = !empty($_POST['pwd']) ? wp_unslash( $_POST['pwd'] ) : '';
        $remember   = !empty($_POST['remember']);

        $creds = [
            'user_login'    => $user_login,
            'user_password' => $user_pass,
            'remember'      => $remember,
        ];

        $user = wp_signon( $creds, is_ssl() );

        if ( is_wp_error( $user ) ) {
           
            return wp_send_json_error( ['msg' => 'Invalid username or password.'] );
        }

        wp_set_current_user( $user->ID );

        return wp_send_json_success();
	}

    /**
	 * Handle registration form submission
	 */
    public function easyel_handle_register() {

        $posted_nonce = '';
        if ( ! empty( $_POST['eel_register_nonce'] ) ) {
            $posted_nonce = sanitize_text_field( wp_unslash( $_POST['eel_register_nonce'] ) );
        } elseif ( ! empty( $_POST['nonce'] ) ) {
            $posted_nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
        }
        if ( ! $posted_nonce || ! wp_verify_nonce( $posted_nonce, 'easy_elements_nonce' ) ) {
            return wp_send_json_error( ['msg' => 'Security failed!'] );
        }

        if ( is_user_logged_in() ) {
            return wp_send_json_error( ['msg' => 'You are already logged in.'] );
        }

        if ( ! get_option( 'users_can_register' ) ) {
            return wp_send_json_error( ['msg' => 'User registration is currently disabled.'] );
        }

        $custom_meta = !empty($_POST['custom_meta'])
        ? map_deep( wp_unslash( $_POST['custom_meta'] ), 'sanitize_text_field' )
        : [];

        $easyel_consent     = !empty($_POST['easyel_consent']) ? 'yes' : 'no';

        $page_id   = ! empty( $_POST['eel_page_id'] ) ? absint( $_POST['eel_page_id'] ) : 0;
        $widget_id = ! empty( $_POST['eel_widget_id'] ) ? sanitize_text_field( wp_unslash( $_POST['eel_widget_id'] ) ) : '';

        $safe_role = $this->easyel_get_safe_registration_role( $page_id, $widget_id );

        $user_data = [
           'user_login' => ! empty( $_POST['user_login'] )
            ? sanitize_user( wp_unslash( $_POST['user_login'] ), true )
            : '',
            'user_email'    => !empty($_POST['user_email']) ? sanitize_email( wp_unslash($_POST['user_email']) ) : '',
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            'user_pass'     => !empty($_POST['user_pass']) ? wp_unslash($_POST['user_pass']) : '',
            'role'          => $safe_role,
            'first_name'    => !empty($_POST['first_name']) ? sanitize_text_field( wp_unslash($_POST['first_name']) ) : '',
            'last_name'     => !empty($_POST['last_name']) ? sanitize_text_field( wp_unslash($_POST['last_name']) ) : '',
            'display_name'  => !empty($_POST['display_name']) ? sanitize_text_field( wp_unslash($_POST['display_name']) ) : '',
            'user_nicename' => !empty($_POST['user_nicename']) ? sanitize_text_field( wp_unslash($_POST['user_nicename']) ) : '',
            'nickname'      => !empty($_POST['nickname']) ? sanitize_text_field( wp_unslash($_POST['nickname']) ) : '',
            'user_url'      => !empty($_POST['user_url']) ? esc_url_raw( wp_unslash($_POST['user_url']) ) : '',
            'description'   => !empty($_POST['description']) ? sanitize_textarea_field( wp_unslash($_POST['description']) ) : '',
        ];

        $auto_login_raw = isset( $_POST['auto_login'] ) ? sanitize_text_field( wp_unslash( $_POST['auto_login'] ) ) : 'no';

        if ( ! in_array( $auto_login_raw, [ 'yes', 'no' ], true ) ) {
            return wp_send_json_error( ['msg' => 'Registration failed: invalid request.'] );
        }

        $auto_login = $auto_login_raw;

        if ( empty( $user_data['user_login'] ) ) {
            return wp_send_json_error( ['msg' => 'Username is required.'] );
        }
        if ( ! validate_username( $user_data['user_login'] ) ) {
            return wp_send_json_error( ['msg' => 'Invalid username.'] );
        }
        if ( username_exists( $user_data['user_login'] ) ) {
            return wp_send_json_error( ['msg' => 'Username already exists.'] );
        }

        if ( empty( $user_data['user_email'] ) || ! is_email( $user_data['user_email'] ) ) {
            return wp_send_json_error( ['msg' => 'Invalid email address.'] );
        }
        if ( email_exists( $user_data['user_email'] ) ) {
            return wp_send_json_error( ['msg' => 'Email already exists.'] );
        }

        if ( empty( $user_data['user_pass'] ) ) {
            return wp_send_json_error( ['msg' => 'Password is required.'] );
        }
        if ( strlen( $user_data['user_pass'] ) < 8 ) {
            return wp_send_json_error( ['msg' => 'Password must be at least 8 characters.'] );
        }

        if ( isset( $_POST['confirm_password'] ) ) {
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $confirm_password = wp_unslash( $_POST['confirm_password'] );
            if ( ! hash_equals( $user_data['user_pass'], (string) $confirm_password ) ) {
                return wp_send_json_error( ['msg' => 'Confirm password does not match.'] );
            }
        }

        $user_id = wp_insert_user( $user_data );

        if ( is_wp_error( $user_id ) ) {
            return wp_send_json_error( ['msg' => $user_id->get_error_message()] );
        }

        if ( is_array( $custom_meta ) ) {
            foreach ( $custom_meta as $key => $value ) {
                if ( $this->easyel_is_meta_key_allowed( $key ) ) {
                    update_user_meta( $user_id, $key, $value );
                }
            }
        }

        update_user_meta( $user_id, 'easyel_consent', $easyel_consent );

        $msg = 'User created successfully';

        if ( $auto_login === 'yes' ) {
            wp_set_current_user( $user_id );
            wp_set_auth_cookie( $user_id, true, is_ssl() );
        }

        return wp_send_json_success( ['msg' => $msg] );
    }

    /**
     * Decide whether a user meta key is safe to write from the public
     * registration request.
     *
     * Blocks WordPress protected meta (keys beginning with "_"), capability /
     * user-level / role / session meta, and anything that could be used to
     * escalate privileges. Everything else (plain custom profile fields) is
     * allowed.
     *
     * @param mixed $key The meta key coming from $_POST['custom_meta'].
     * @return bool
     */
    private function easyel_is_meta_key_allowed( $key ) {

        if ( ! is_string( $key ) || $key === '' ) {
            return false;
        }

        // Reject WordPress protected meta (e.g. anything starting with "_").
        if ( function_exists( 'is_protected_meta' ) && is_protected_meta( $key, 'user' ) ) {
            return false;
        }

        $blocked_keys = [
            'wp_capabilities',
            'wp_user_level',
            'session_tokens',
            'role',
            'roles',
            'default_password_nag',
            'user_status',
        ];

        if ( in_array( strtolower( $key ), $blocked_keys, true ) ) {
            return false;
        }

        if ( preg_match( '/(^|_)(capabilities|user_level)$/i', $key ) ) {
            return false;
        }

        if ( ! preg_match( '/^[A-Za-z0-9_]+$/', $key ) ) {
            return false;
        }

        return true;
    }

    /**
     * Resolve a safe role for front-end registration.
     *
     * The role is NEVER read from $_POST. The form-builder's selected role is
     * read from the saved Elementor widget settings (looked up via the page id
     * and widget id), and only trusted when:
     *   - the page was last saved by an administrator, and
     *   - the requested role carries no privileged capability.
     * Otherwise we fall back to the site's configured default registration
     * role, which is itself validated the same way.
     *
     * @param int    $page_id   The Elementor document (post) id the form lives on.
     * @param string $widget_id The Elementor widget id of the form.
     * @return string A safe role slug.
     */
    private function easyel_get_safe_registration_role( $page_id = 0, $widget_id = '' ) {

        $requested_role = '';

        if ( $page_id && $widget_id ) {
            $settings = $this->easyel_get_widget_settings( $page_id, $widget_id );

            if ( ! empty( $settings['role'] ) && is_string( $settings['role'] ) ) {
               
                $last_editor_id = (int) get_post_meta( $page_id, '_edit_last', true );
                if ( ! $last_editor_id ) {
                    $last_editor_id = (int) get_post_field( 'post_author', $page_id );
                }
                $last_editor    = $last_editor_id ? get_userdata( $last_editor_id ) : false;
                $saved_by_admin = $last_editor && in_array( 'administrator', (array) $last_editor->roles, true );

                if ( $saved_by_admin ) {
                    $requested_role = sanitize_text_field( $settings['role'] );
                }
            }
        }

        if ( $requested_role !== '' && $this->easyel_is_role_safe( $requested_role ) ) {
            return $requested_role;
        }

        $role = get_option( 'default_role', 'subscriber' );
        if ( is_string( $role ) && $role !== '' && $this->easyel_is_role_safe( $role ) ) {
            return $role;
        }

        return 'subscriber';
    }

    /**
     * Whether a role is safe to assign on public registration, i.e. it exists
     * and holds none of the privileged capabilities below.
     *
     * @param string $role Role slug.
     * @return bool
     */
    private function easyel_is_role_safe( $role ) {
        $role_obj = get_role( $role );
        if ( ! $role_obj ) {
            return false;
        }

        $blocked_caps = [
            'manage_options',
            'edit_users',
            'delete_users',
            'promote_users',
        ];

        foreach ( $blocked_caps as $cap ) {
            if ( ! empty( $role_obj->capabilities[ $cap ] ) ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Load the saved settings of a specific Elementor widget from its document.
     *
     * @param int    $page_id   Elementor document (post) id.
     * @param string $widget_id Elementor widget id.
     * @return array Widget settings, or empty array on failure.
     */
    private function easyel_get_widget_settings( $page_id, $widget_id ) {
        if ( ! class_exists( '\Elementor\Plugin' ) ) {
            return [];
        }

        $document = \Elementor\Plugin::$instance->documents->get( $page_id );
        if ( ! $document ) {
            return [];
        }

        $elements    = $document->get_elements_data();
        $widget_data = $this->easyel_find_element_recursive( $elements, $widget_id );

        if ( empty( $widget_data ) ) {
            return [];
        }

        $widget = \Elementor\Plugin::$instance->elements_manager->create_element_instance( $widget_data );
        if ( ! $widget ) {
            return [];
        }

        return $widget->get_settings_for_display();
    }

    /**
     * Recursively find an element by id within Elementor elements data.
     *
     * @param array  $elements Elements data tree.
     * @param string $widget_id Target widget id.
     * @return array|false
     */
    private function easyel_find_element_recursive( $elements, $widget_id ) {
        foreach ( $elements as $element ) {
            if ( isset( $element['id'] ) && $widget_id === $element['id'] ) {
                return $element;
            }

            if ( ! empty( $element['elements'] ) ) {
                $found = $this->easyel_find_element_recursive( $element['elements'], $widget_id );
                if ( $found ) {
                    return $found;
                }
            }
        }

        return false;
    }

}

new Easyel_Login_Register();