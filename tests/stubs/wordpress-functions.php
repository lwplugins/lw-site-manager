<?php
/**
 * WordPress function stubs for unit testing.
 *
 * These stubs allow unit tests to run without a full WordPress installation.
 * They provide minimal implementations of commonly used WordPress functions.
 *
 * @package LightweightPlugins\SiteManager\Tests
 */

declare(strict_types=1);

// ============================================================================
// MIME Type Functions
// ============================================================================

if ( ! function_exists( 'get_allowed_mime_types' ) ) {
    /**
     * Get allowed MIME types.
     *
     * @param int|WP_User|null $user Optional user to check.
     * @return array<string, string> Array of mime types keyed by extension.
     */
    function get_allowed_mime_types( $user = null ): array {
        // Default WordPress MIME types.
        return apply_filters(
            'upload_mimes',
            [
                // Image formats.
                'jpg|jpeg|jpe'                 => 'image/jpeg',
                'gif'                          => 'image/gif',
                'png'                          => 'image/png',
                'bmp'                          => 'image/bmp',
                'tiff|tif'                     => 'image/tiff',
                'webp'                         => 'image/webp',
                'ico'                          => 'image/x-icon',
                'heic'                         => 'image/heic',
                // Video formats.
                'mp4|m4v'                      => 'video/mp4',
                'mpeg|mpg|mpe'                 => 'video/mpeg',
                'mov|qt'                       => 'video/quicktime',
                'avi'                          => 'video/avi',
                'wmv'                          => 'video/x-ms-wmv',
                'webm'                         => 'video/webm',
                // Audio formats.
                'mp3|m4a|m4b'                  => 'audio/mpeg',
                'wav'                          => 'audio/wav',
                'ogg|oga'                      => 'audio/ogg',
                // Documents.
                'pdf'                          => 'application/pdf',
                'doc'                          => 'application/msword',
                'docx'                         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls'                          => 'application/vnd.ms-excel',
                'xlsx'                         => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'ppt'                          => 'application/vnd.ms-powerpoint',
                'pptx'                         => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'txt|asc|c|cc|h|srt'           => 'text/plain',
                'csv'                          => 'text/csv',
                'rtf'                          => 'application/rtf',
                // Archives.
                'zip'                          => 'application/zip',
                'gz|gzip'                      => 'application/x-gzip',
                'rar'                          => 'application/rar',
                '7z'                           => 'application/x-7z-compressed',
            ],
            $user
        );
    }
}

if ( ! function_exists( 'wp_check_filetype' ) ) {
    /**
     * Retrieve the file type from the file name.
     *
     * @param string        $filename File name or path.
     * @param string[]|null $mimes    Optional array of allowed mime types.
     * @return array{ext: string|false, type: string|false} Values for the extension and mime type.
     */
    function wp_check_filetype( string $filename, ?array $mimes = null ): array {
        if ( empty( $mimes ) ) {
            $mimes = get_allowed_mime_types();
        }

        $type = false;
        $ext  = false;

        $extension = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );

        if ( $extension ) {
            foreach ( $mimes as $ext_preg => $mime_match ) {
                $ext_preg = '!^(' . $ext_preg . ')$!i';
                if ( preg_match( $ext_preg, $extension, $ext_matches ) ) {
                    $type = $mime_match;
                    $ext  = $ext_matches[1];
                    break;
                }
            }
        }

        return compact( 'ext', 'type' );
    }
}

// ============================================================================
// WordPress Helper Functions
// ============================================================================

if ( ! function_exists( '__return_empty_array' ) ) {
	/**
	 * Return an empty array.
	 *
	 * @return array<mixed>
	 */
	function __return_empty_array(): array {
		return [];
	}
}

if ( ! function_exists( '__return_false' ) ) {
	/**
	 * Return false.
	 */
	function __return_false(): bool {
		return false;
	}
}

if ( ! function_exists( '__return_true' ) ) {
	/**
	 * Return true.
	 */
	function __return_true(): bool {
		return true;
	}
}

// ============================================================================
// Filter/Action Functions
// ============================================================================

// Global filters storage.
global $wp_filter;
$wp_filter = $wp_filter ?? [];

if ( ! function_exists( 'add_filter' ) ) {
    /**
     * Add a filter hook.
     *
     * @param string   $hook_name     The name of the filter to add the callback to.
     * @param callable $callback      The callback to be run when the filter is applied.
     * @param int      $priority      Optional. Priority. Default 10.
     * @param int      $accepted_args Optional. Number of accepted arguments. Default 1.
     * @return true
     */
    function add_filter( string $hook_name, callable $callback, int $priority = 10, int $accepted_args = 1 ): bool {
        global $wp_filter;

        if ( ! isset( $wp_filter[ $hook_name ] ) ) {
            $wp_filter[ $hook_name ] = [];
        }

        if ( ! isset( $wp_filter[ $hook_name ][ $priority ] ) ) {
            $wp_filter[ $hook_name ][ $priority ] = [];
        }

        $wp_filter[ $hook_name ][ $priority ][] = [
            'function'      => $callback,
            'accepted_args' => $accepted_args,
        ];

        return true;
    }
}

if ( ! function_exists( 'apply_filters' ) ) {
    /**
     * Call the functions added to a filter hook.
     *
     * @param string $hook_name The name of the filter hook.
     * @param mixed  $value     The value to filter.
     * @param mixed  ...$args   Additional parameters to pass to the callback functions.
     * @return mixed The filtered value after all hooked functions are applied.
     */
    function apply_filters( string $hook_name, $value, ...$args ) {
        global $wp_filter;

        if ( ! isset( $wp_filter[ $hook_name ] ) ) {
            return $value;
        }

        ksort( $wp_filter[ $hook_name ] );

        foreach ( $wp_filter[ $hook_name ] as $priority => $callbacks ) {
            foreach ( $callbacks as $callback ) {
                $all_args = array_merge( [ $value ], $args );
                $value    = call_user_func_array(
                    $callback['function'],
                    array_slice( $all_args, 0, $callback['accepted_args'] )
                );
            }
        }

        return $value;
    }
}

if ( ! function_exists( 'has_filter' ) ) {
    /**
     * Check if any filter has been registered for a hook.
     *
     * @param string        $hook_name The name of the filter hook.
     * @param callable|bool $callback  Optional. The callback to check for.
     * @return bool|int
     */
    function has_filter( string $hook_name, $callback = false ) {
        global $wp_filter;

        if ( ! isset( $wp_filter[ $hook_name ] ) ) {
            return false;
        }

        if ( false === $callback ) {
            return ! empty( $wp_filter[ $hook_name ] );
        }

        foreach ( $wp_filter[ $hook_name ] as $priority => $callbacks ) {
            foreach ( $callbacks as $cb ) {
                if ( $cb['function'] === $callback ) {
                    return $priority;
                }
            }
        }

        return false;
    }
}

if ( ! function_exists( 'remove_filter' ) ) {
    /**
     * Remove a filter hook.
     *
     * @param string   $hook_name The filter hook to remove.
     * @param callable $callback  The callback to remove.
     * @param int      $priority  Optional. The priority. Default 10.
     * @return bool
     */
    function remove_filter( string $hook_name, callable $callback, int $priority = 10 ): bool {
        global $wp_filter;

        if ( ! isset( $wp_filter[ $hook_name ][ $priority ] ) ) {
            return false;
        }

        foreach ( $wp_filter[ $hook_name ][ $priority ] as $key => $cb ) {
            if ( $cb['function'] === $callback ) {
                unset( $wp_filter[ $hook_name ][ $priority ][ $key ] );
                return true;
            }
        }

        return false;
    }
}

if ( ! function_exists( 'remove_action' ) ) {
    /**
     * Remove an action hook.
     *
     * Also handles WP_Hook-shaped entries (an object with a `callbacks`
     * array keyed by priority), which tests put in $wp_filter directly.
     *
     * @param string $hook_name The action hook to remove.
     * @param mixed  $callback  The callback to remove (need not be callable, as in core).
     * @param int    $priority  Optional. The priority. Default 10.
     * @return bool
     */
    function remove_action( string $hook_name, $callback, int $priority = 10 ): bool {
        global $wp_filter;

        if ( ! isset( $wp_filter[ $hook_name ] ) || ! is_object( $wp_filter[ $hook_name ] ) ) {
            return is_callable( $callback ) && remove_filter( $hook_name, $callback, $priority );
        }

        foreach ( $wp_filter[ $hook_name ]->callbacks[ $priority ] ?? [] as $key => $cb ) {
            if ( $cb['function'] === $callback ) {
                unset( $wp_filter[ $hook_name ]->callbacks[ $priority ][ $key ] );
                return true;
            }
        }

        return false;
    }
}

if ( ! function_exists( 'get_admin_page_parent' ) ) {
    /**
     * Get the parent menu slug of the current admin page.
     *
     * Tests set $GLOBALS['_lw_test_admin_page_parent'].
     *
     * @return string
     */
    function get_admin_page_parent(): string {
        return (string) ( $GLOBALS['_lw_test_admin_page_parent'] ?? '' );
    }
}

if ( ! function_exists( 'remove_all_filters' ) ) {
    /**
     * Remove all callbacks from a hook (optionally a single priority).
     *
     * @param string    $hook_name Hook name.
     * @param int|false $priority  Optional priority to clear; false clears all.
     * @return bool Always true.
     */
    function remove_all_filters( string $hook_name, $priority = false ): bool {
        global $wp_filter;

        if ( false === $priority ) {
            unset( $wp_filter[ $hook_name ] );
        } else {
            unset( $wp_filter[ $hook_name ][ $priority ] );
        }

        return true;
    }
}

// ============================================================================
// Error Handling
// ============================================================================

if ( ! class_exists( 'WP_Error' ) ) {
    /**
     * WordPress Error class stub.
     */
    class WP_Error {
        /**
         * Stores the list of errors.
         *
         * @var array
         */
        public array $errors = [];

        /**
         * Stores the most recently added error data.
         *
         * @var array
         */
        public array $error_data = [];

        /**
         * Stores additional data for errors.
         *
         * @var array[]
         */
        protected array $additional_data = [];

        /**
         * Constructor.
         *
         * @param string|int $code    Error code.
         * @param string     $message Error message.
         * @param mixed      $data    Optional. Error data.
         */
        public function __construct( $code = '', string $message = '', $data = '' ) {
            if ( empty( $code ) ) {
                return;
            }

            $this->add( $code, $message, $data );
        }

        /**
         * Retrieves all error codes.
         *
         * @return array
         */
        public function get_error_codes(): array {
            return array_keys( $this->errors );
        }

        /**
         * Retrieves the first error code.
         *
         * @return string|int
         */
        public function get_error_code() {
            $codes = $this->get_error_codes();
            return $codes[0] ?? '';
        }

        /**
         * Retrieves all error messages.
         *
         * @param string|int $code Optional. Error code.
         * @return array
         */
        public function get_error_messages( $code = '' ): array {
            if ( empty( $code ) ) {
                $all_messages = [];
                foreach ( $this->errors as $messages ) {
                    $all_messages = array_merge( $all_messages, $messages );
                }
                return $all_messages;
            }

            return $this->errors[ $code ] ?? [];
        }

        /**
         * Gets the first error message.
         *
         * @param string|int $code Optional. Error code.
         * @return string
         */
        public function get_error_message( $code = '' ): string {
            if ( empty( $code ) ) {
                $code = $this->get_error_code();
            }

            $messages = $this->get_error_messages( $code );
            return $messages[0] ?? '';
        }

        /**
         * Retrieves the error data.
         *
         * @param string|int $code Optional. Error code.
         * @return mixed
         */
        public function get_error_data( $code = '' ) {
            if ( empty( $code ) ) {
                $code = $this->get_error_code();
            }

            return $this->error_data[ $code ] ?? null;
        }

        /**
         * Verifies if the instance contains errors.
         *
         * @return bool
         */
        public function has_errors(): bool {
            return ! empty( $this->errors );
        }

        /**
         * Adds an error or appends an additional message to an existing error.
         *
         * @param string|int $code    Error code.
         * @param string     $message Error message.
         * @param mixed      $data    Optional. Error data.
         */
        public function add( $code, string $message, $data = '' ): void {
            $this->errors[ $code ][] = $message;

            if ( ! empty( $data ) ) {
                $this->add_data( $data, $code );
            }
        }

        /**
         * Adds data to an error.
         *
         * @param mixed      $data Error data.
         * @param string|int $code Error code.
         */
        public function add_data( $data, $code = '' ): void {
            if ( empty( $code ) ) {
                $code = $this->get_error_code();
            }

            $this->error_data[ $code ] = $data;
        }
    }
}

if ( ! function_exists( 'is_wp_error' ) ) {
    /**
     * Check whether a variable is a WP_Error.
     *
     * @param mixed $thing Check if variable is a WP_Error object.
     * @return bool
     */
    function is_wp_error( $thing ): bool {
        return $thing instanceof WP_Error;
    }
}

// ============================================================================
// Internationalization Functions
// ============================================================================

if ( ! function_exists( '__' ) ) {
    /**
     * Retrieve the translation of $text.
     *
     * @param string $text   Text to translate.
     * @param string $domain Optional. Text domain.
     * @return string Translated text.
     */
    function __( string $text, string $domain = 'default' ): string {
        return $text;
    }
}

if ( ! function_exists( 'is_email' ) ) {
    /**
     * Verifies that an email is valid.
     *
     * @param string $email Email address to verify.
     * @return string|false Valid email address on success, false on failure.
     */
    function is_email( string $email ) {
        if ( filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
            return $email;
        }
        return false;
    }
}

if ( ! function_exists( 'esc_html__' ) ) {
    /**
     * Retrieve and escape the translation of $text.
     *
     * @param string $text   Text to translate.
     * @param string $domain Optional. Text domain.
     * @return string Escaped translated text.
     */
    function esc_html__( string $text, string $domain = 'default' ): string {
        return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
    }
}

// ============================================================================
// Utility Functions
// ============================================================================

if ( ! function_exists( 'wp_tempnam' ) ) {
    /**
     * Create a temporary file name.
     *
     * @param string $filename Optional. Filename to base temp file on.
     * @param string $dir      Optional. Directory to put temp file in.
     * @return string|false Temporary file path or false on failure.
     */
    function wp_tempnam( string $filename = '', string $dir = '' ) {
        if ( empty( $dir ) ) {
            $dir = sys_get_temp_dir();
        }

        if ( empty( $filename ) ) {
            $filename = 'wp_temp_';
        }

        $filename = basename( $filename );
        if ( empty( $filename ) ) {
            $filename = 'wp_temp_';
        }

        return tempnam( $dir, $filename );
    }
}

if ( ! function_exists( 'wp_json_encode' ) ) {
    /**
     * Encode a variable into JSON.
     *
     * @param mixed $data    Variable to encode.
     * @param int   $options Optional. JSON encode options.
     * @param int   $depth   Optional. Maximum depth.
     * @return string|false JSON string or false on failure.
     */
    function wp_json_encode( $data, int $options = 0, int $depth = 512 ) {
        return json_encode( $data, $options, $depth );
    }
}

// ============================================================================
// Options Functions
// ============================================================================

// Global options storage.
global $wp_options;
$wp_options = $wp_options ?? [];

if ( ! function_exists( 'get_transient' ) ) {
    /**
     * Retrieve a transient value.
     *
     * @param string $transient Transient name.
     * @return mixed Value or false.
     */
    function get_transient( string $transient ) {
        global $wp_transients;
        return $wp_transients[ $transient ] ?? false;
    }
}

if ( ! function_exists( 'get_option' ) ) {
    /**
     * Retrieve option value.
     *
     * @param string $option  Option name.
     * @param mixed  $default Default value.
     * @return mixed Option value.
     */
    function get_option( string $option, $default = false ) {
        global $wp_options;
        return $wp_options[ $option ] ?? $default;
    }
}

if ( ! function_exists( 'update_option' ) ) {
    /**
     * Update option value.
     *
     * @param string $option   Option name.
     * @param mixed  $value    Option value.
     * @param bool   $autoload Whether to autoload.
     * @return bool True if updated.
     */
    function update_option( string $option, $value, $autoload = null ): bool {
        global $wp_options;
        // Mirror WordPress: bail without writing when the value is unchanged.
        // $old_value uses get_option()'s default of false for an absent option,
        // so update_option( $k, false ) is a no-op on an option that never existed.
        $old_value = array_key_exists( $option, $wp_options ) ? $wp_options[ $option ] : false;
        $value     = sanitize_option( $option, $value );
        $value     = apply_filters( "pre_update_option_{$option}", $value, $old_value, $option );
        if ( $value === $old_value ) {
            return false;
        }
        // The row exists and holds the same bytes: core's UPDATE affects 0 rows.
        if ( array_key_exists( $option, $wp_options ) && (string) maybe_serialize( $value ) === (string) maybe_serialize( $old_value ) ) {
            return false;
        }
        $wp_options[ $option ] = $value;
        return true;
    }
}

if ( ! function_exists( 'delete_option' ) ) {
    /**
     * Delete option.
     *
     * @param string $option Option name.
     * @return bool True if deleted.
     */
    function delete_option( string $option ): bool {
        global $wp_options;
        if ( isset( $wp_options[ $option ] ) ) {
            unset( $wp_options[ $option ] );
            return true;
        }
        return false;
    }
}

// ============================================================================
// Filesystem Functions
// ============================================================================

if ( ! function_exists( 'wp_upload_dir' ) ) {
    /**
     * Get uploads directory info.
     *
     * @return array Upload directory info.
     */
    function wp_upload_dir(): array {
        $base = sys_get_temp_dir() . '/wp-uploads';
        return [
            'path'    => $base . '/' . date( 'Y/m' ),
            'url'     => 'http://example.com/wp-content/uploads/' . date( 'Y/m' ),
            'subdir'  => '/' . date( 'Y/m' ),
            'basedir' => $base,
            'baseurl' => 'http://example.com/wp-content/uploads',
            'error'   => false,
        ];
    }
}

if ( ! function_exists( 'wp_mkdir_p' ) ) {
    /**
     * Create directory recursively.
     *
     * @param string $target Directory path.
     * @return bool True on success.
     */
    function wp_mkdir_p( string $target ): bool {
        if ( is_dir( $target ) ) {
            return true;
        }
        return mkdir( $target, 0755, true );
    }
}

if ( ! function_exists( 'size_format' ) ) {
    /**
     * Format file size in human readable format.
     *
     * @param int|string $bytes    Number of bytes.
     * @param int        $decimals Decimal places.
     * @return string Formatted size.
     */
    function size_format( $bytes, int $decimals = 0 ) {
        // Core returns false for negative or non-numeric sizes.
        if ( ! is_numeric( $bytes ) || $bytes < 0 ) {
            return false;
        }
        $bytes = (int) $bytes;
        if ( $bytes < 1024 ) {
            return $bytes . ' B';
        }
        $units = [ 'KB', 'MB', 'GB', 'TB' ];
        $power = floor( log( $bytes, 1024 ) );
        return round( $bytes / pow( 1024, $power ), $decimals ) . ' ' . $units[ $power - 1 ];
    }
}

// ============================================================================
// WordPress Info Functions
// ============================================================================

if ( ! function_exists( 'get_bloginfo' ) ) {
    /**
     * Get blog info.
     *
     * @param string $show What to get.
     * @return string Value.
     */
    function get_bloginfo( string $show = '' ): string {
        return match ( $show ) {
            'version' => '6.4.0',
            'name'    => 'Test Site',
            'url'     => 'http://example.com',
            default   => '',
        };
    }
}

if ( ! function_exists( 'get_site_url' ) ) {
    /**
     * Get site URL.
     *
     * @param int|null $blog_id Blog ID.
     * @param string   $path    Path to append.
     * @param string   $scheme  Scheme.
     * @return string URL.
     */
    function get_site_url( ?int $blog_id = null, string $path = '', ?string $scheme = null ): string {
        return 'http://example.com' . ( $path ? '/' . ltrim( $path, '/' ) : '' );
    }
}

// ============================================================================
// Cron Functions
// ============================================================================

if ( ! function_exists( 'wp_schedule_single_event' ) ) {
    /**
     * Schedule a single event.
     *
     * @param int    $timestamp Timestamp.
     * @param string $hook      Hook name.
     * @param array  $args      Arguments.
     * @return bool|WP_Error True on success.
     */
    function wp_schedule_single_event( int $timestamp, string $hook, array $args = [] ) {
        return true;
    }
}

if ( ! function_exists( 'wp_next_scheduled' ) ) {
    /**
     * Check next scheduled event.
     *
     * @param string $hook Hook name.
     * @param array  $args Arguments.
     * @return int|false Timestamp or false.
     */
    function wp_next_scheduled( string $hook, array $args = [] ) {
        return false;
    }
}

if ( ! function_exists( 'wp_clear_scheduled_hook' ) ) {
    /**
     * Clear scheduled hook.
     *
     * @param string $hook Hook name.
     * @param array  $args Arguments.
     * @return int|false Number of events unscheduled.
     */
    function wp_clear_scheduled_hook( string $hook, array $args = [] ) {
        return 1;
    }
}

if ( ! function_exists( 'spawn_cron' ) ) {
    /**
     * Spawn cron.
     *
     * @return bool|WP_Error True on success.
     */
    function spawn_cron() {
        return true;
    }
}

// ============================================================================
// Date/Time Functions
// ============================================================================

if ( ! function_exists( 'current_time' ) ) {
    /**
     * Get current time.
     *
     * @param string $type Type (mysql, timestamp, etc).
     * @param bool   $gmt  Whether to use GMT.
     * @return int|string Current time.
     */
    function current_time( string $type, bool $gmt = false ) {
        if ( $type === 'mysql' ) {
            return date( 'Y-m-d H:i:s' );
        }
        if ( $type === 'timestamp' ) {
            return time();
        }
        return date( $type );
    }
}

// ============================================================================
// Misc Functions
// ============================================================================

if ( ! function_exists( 'wp_generate_password' ) ) {
    /**
     * Generate random password.
     *
     * @param int  $length         Length.
     * @param bool $special_chars  Include special chars.
     * @param bool $extra_special  Include extra special chars.
     * @return string Password.
     */
    function wp_generate_password( int $length = 12, bool $special_chars = true, bool $extra_special = false ): string {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        if ( $special_chars ) {
            $chars .= '!@#$%^&*()';
        }
        $password = '';
        for ( $i = 0; $i < $length; $i++ ) {
            $password .= $chars[ random_int( 0, strlen( $chars ) - 1 ) ];
        }
        return $password;
    }
}

if ( ! function_exists( 'add_action' ) ) {
    /**
     * Add an action hook.
     *
     * @param string   $hook_name     Hook name.
     * @param callable $callback      Callback.
     * @param int      $priority      Priority.
     * @param int      $accepted_args Accepted args.
     * @return true
     */
    function add_action( string $hook_name, callable $callback, int $priority = 10, int $accepted_args = 1 ): bool {
        return add_filter( $hook_name, $callback, $priority, $accepted_args );
    }
}

if ( ! function_exists( 'get_theme_root' ) ) {
    /**
     * Get theme root.
     *
     * @return string Theme root path.
     */
    function get_theme_root(): string {
        return '/tmp/wordpress/wp-content/themes';
    }
}

// ============================================================================
// User Permission Functions
// ============================================================================

if ( ! function_exists( 'current_user_can' ) ) {
    /**
     * Check if current user has capability.
     *
     * @param string $capability Capability to check.
     * @param mixed  ...$args    Additional args.
     * @return bool True if user has capability.
     */
    function current_user_can( string $capability, ...$args ): bool {
        global $wp_granted_caps;

        if ( ! is_array( $wp_granted_caps ) ) {
            // Deny by default, so a test must opt in to every capability.
            return false;
        }

        // Object-level grants are expressed as "edit_post:123" so a test can
        // allow a capability for one target ID and deny it for another.
        if ( isset( $args[0] ) && is_scalar( $args[0] ) ) {
            if ( in_array( $capability . ':' . $args[0], $wp_granted_caps, true ) ) {
                return true;
            }
        }

        return in_array( $capability, $wp_granted_caps, true );
    }
}

if ( ! function_exists( 'is_protected_meta' ) ) {
    /**
     * Whether a meta key is protected (leading underscore).
     *
     * @param string $meta_key  Meta key.
     * @param string $meta_type Object type.
     * @return bool
     */
    function is_protected_meta( string $meta_key, string $meta_type = '' ): bool {
        return str_starts_with( $meta_key, '_' );
    }
}

if ( ! function_exists( 'is_super_admin' ) ) {
    /**
     * Whether a user is a super admin.
     *
     * @param int|false $user_id User ID, or false for the current user.
     * @return bool
     */
    function is_super_admin( $user_id = false ): bool {
        global $wp_super_admins;
        if ( ! is_array( $wp_super_admins ) ) {
            return false;
        }
        return in_array( (int) $user_id, $wp_super_admins, true );
    }
}

if ( ! function_exists( 'get_editable_roles' ) ) {
    /**
     * Roles the current user may assign.
     *
     * @return array<string, array<string, mixed>>
     */
    function get_editable_roles(): array {
        global $wp_editable_roles;
        if ( is_array( $wp_editable_roles ) ) {
            return $wp_editable_roles;
        }
        return wp_roles()->roles;
    }
}

/**
 * Grant capabilities to the simulated current user.
 *
 * Plain names ("edit_posts") grant the capability outright; "edit_post:12"
 * grants a meta capability for one target ID only.
 *
 * @param array<int, string> $caps Capabilities to grant.
 */
function grant_wp_caps( array $caps ): void {
    global $wp_granted_caps;
    $wp_granted_caps = $caps;
}

/**
 * Reset all simulated capability state between tests.
 */
function reset_wp_caps(): void {
    global $wp_granted_caps, $wp_super_admins, $wp_editable_roles;
    $wp_granted_caps  = [];
    $wp_super_admins  = [];
    $wp_editable_roles = null;
}

// ============================================================================
// Cache Functions
// ============================================================================

if ( ! function_exists( 'wp_cache_flush' ) ) {
    /**
     * Flush WordPress object cache.
     *
     * @return bool True on success.
     */
    function wp_cache_flush(): bool {
        return true;
    }
}

if ( ! function_exists( 'flush_rewrite_rules' ) ) {
    /**
     * Flush rewrite rules.
     *
     * @param bool $hard Whether to hard flush.
     */
    function flush_rewrite_rules( bool $hard = true ): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'wp_using_ext_object_cache' ) ) {
    /**
     * Check if using external object cache.
     *
     * @return bool True if using external cache.
     */
    function wp_using_ext_object_cache(): bool {
        return false;
    }
}

if ( ! function_exists( 'delete_transient' ) ) {
    /**
     * Delete transient.
     *
     * @param string $transient Transient name.
     * @return bool True on success.
     */
    function delete_transient( string $transient ): bool {
        return delete_option( '_transient_' . $transient );
    }
}

if ( ! function_exists( 'get_site_transient' ) ) {
    /**
     * Get site transient.
     *
     * @param string $transient Transient name.
     * @return mixed Transient value.
     */
    function get_site_transient( string $transient ) {
        return get_option( '_site_transient_' . $transient, false );
    }
}

if ( ! function_exists( 'delete_site_transient' ) ) {
    /**
     * Delete site transient.
     *
     * @param string $transient Transient name.
     * @return bool True on success.
     */
    function delete_site_transient( string $transient ): bool {
        return delete_option( '_site_transient_' . $transient );
    }
}

// ============================================================================
// Roles Functions
// ============================================================================

if ( ! function_exists( 'wp_roles' ) ) {
    /**
     * Get WordPress roles.
     *
     * @return object Roles object.
     */
    function wp_roles(): object {
        return (object) [
            'roles' => [
                'administrator' => [ 'name' => 'Administrator' ],
                'editor'        => [ 'name' => 'Editor' ],
                'author'        => [ 'name' => 'Author' ],
                'contributor'   => [ 'name' => 'Contributor' ],
                'subscriber'    => [ 'name' => 'Subscriber' ],
            ],
        ];
    }
}

// ============================================================================
// Locale Functions
// ============================================================================

if ( ! function_exists( 'get_locale' ) ) {
    /**
     * Get locale.
     *
     * @return string Locale string.
     */
    function get_locale(): string {
        return 'en_US';
    }
}

if ( ! function_exists( 'get_user_locale' ) ) {
    /**
     * Get the current user's locale (override via $GLOBALS['lw_test_user_locale']).
     *
     * @return string Locale string.
     */
    function get_user_locale(): string {
        return $GLOBALS['lw_test_user_locale'] ?? 'en_US';
    }
}

// ============================================================================
// Post Functions
// ============================================================================

if ( ! function_exists( 'get_post' ) ) {
    /**
     * Get post object.
     *
     * @param int|null $post_id Post ID.
     * @return object|null Post object.
     */
    function get_post( ?int $post_id = null ): ?object {
        global $wp_missing_posts;
        if ( $post_id === null ) {
            return null;
        }
        if ( is_array( $wp_missing_posts ) && in_array( $post_id, $wp_missing_posts, true ) ) {
            return null;
        }
        return new WP_Post(
            [
                'ID'        => $post_id,
                'post_type' => $GLOBALS['wp_stub_post_type'] ?? 'post',
            ] + ( $GLOBALS['wp_stub_post_props'] ?? [] )
        );
    }
}

if ( ! function_exists( 'get_post_meta' ) ) {
    /**
     * Get post meta (in-memory store for unit tests).
     *
     * @param int    $post_id Post ID.
     * @param string $key     Meta key.
     * @param bool   $single  Whether to return a single value.
     * @return mixed
     */
    function get_post_meta( int $post_id, string $key = '', bool $single = false ) {
        global $wp_post_meta;

        // An empty key means "all meta", returned as key => array of values,
        // which is how WordPress behaves.
        if ( '' === $key ) {
            $all = $wp_post_meta[ $post_id ] ?? [];
            $out = [];
            foreach ( $all as $meta_key => $meta_value ) {
                $out[ $meta_key ] = is_array( $meta_value ) ? $meta_value : [ $meta_value ];
            }
            return $out;
        }

        $value = $wp_post_meta[ $post_id ][ $key ] ?? null;

        if ( null === $value ) {
            return $single ? '' : [];
        }

        if ( is_array( $value ) ) {
            return $single ? ( $value[0] ?? '' ) : $value;
        }

        return $single ? $value : [ $value ];
    }
}

if ( ! function_exists( 'update_post_meta' ) ) {
    /**
     * Update post meta (in-memory store for unit tests).
     *
     * @param int    $post_id Post ID.
     * @param string $key     Meta key.
     * @param mixed  $value   Meta value.
     * @return int|bool
     */
    function update_post_meta( int $post_id, string $key, $value ) {
        return lwsm_stub_update_meta( 'post', $post_id, $key, $value );
    }
}

if ( ! function_exists( 'delete_post_meta' ) ) {
    /**
     * Delete post meta (in-memory store for unit tests).
     *
     * @param int    $post_id Post ID.
     * @param string $key     Meta key.
     * @return bool
     */
    function delete_post_meta( int $post_id, string $key ): bool {
        return lwsm_stub_delete_meta( 'post', $post_id, $key );
    }
}

// ============================================================================
// URL Functions
// ============================================================================

if ( ! function_exists( 'home_url' ) ) {
    /**
     * Get home URL.
     *
     * @param string $path Path to append.
     * @return string URL.
     */
    function home_url( string $path = '' ): string {
        return 'http://example.com' . ( $path ? '/' . ltrim( $path, '/' ) : '' );
    }
}

if ( ! function_exists( 'is_ssl' ) ) {
    /**
     * Check if SSL.
     *
     * @return bool True if using SSL.
     */
    function is_ssl(): bool {
        return false;
    }
}

if ( ! function_exists( 'wp_parse_url' ) ) {
	/**
	 * Parse a URL and return its components.
	 *
	 * Thin wrapper over PHP parse_url() that mirrors the WordPress signature.
	 *
	 * @param string   $url       The URL to parse.
	 * @param int      $component Optional. Component constant (e.g. PHP_URL_HOST). Default -1 (all).
	 * @return string|int|array|null|false Component value, full array, or false on parse failure.
	 */
	function wp_parse_url( string $url, int $component = -1 ) {
		return parse_url( $url, $component );
	}
}

// ============================================================================
// Memory Functions
// ============================================================================

if ( ! function_exists( 'wp_convert_hr_to_bytes' ) ) {
    /**
     * Convert human readable size to bytes.
     *
     * @param string $value Human readable size.
     * @return int Bytes.
     */
    function wp_convert_hr_to_bytes( string $value ): int {
        $value = strtolower( trim( $value ) );
        $bytes = (int) $value;

        if ( str_contains( $value, 'g' ) ) {
            $bytes *= 1024 * 1024 * 1024;
        } elseif ( str_contains( $value, 'm' ) ) {
            $bytes *= 1024 * 1024;
        } elseif ( str_contains( $value, 'k' ) ) {
            $bytes *= 1024;
        }

        return $bytes;
    }
}

// ============================================================================
// Update Functions
// ============================================================================

if ( ! function_exists( 'get_core_updates' ) ) {
    /**
     * Get core updates.
     *
     * @return array Core updates.
     */
    function get_core_updates(): array {
        return [
            (object) [
                'response' => 'latest',
                'version'  => get_bloginfo( 'version' ),
            ],
        ];
    }
}

if ( ! function_exists( 'wp_update_plugins' ) ) {
    /**
     * Update plugins transient.
     */
    function wp_update_plugins(): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'wp_update_themes' ) ) {
    /**
     * Update themes transient.
     */
    function wp_update_themes(): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'wp_version_check' ) ) {
    /**
     * Check WordPress version.
     */
    function wp_version_check(): void {
        // No-op in tests.
    }
}

// ============================================================================
// Plugin Functions
// ============================================================================

if ( ! function_exists( 'get_plugins' ) ) {
    /**
     * Get installed plugins.
     *
     * @return array Plugins.
     */
    function get_plugins(): array {
        return [];
    }
}

if ( ! function_exists( 'is_plugin_active' ) ) {
    /**
     * Check if plugin is active.
     *
     * @param string $plugin Plugin file.
     * @return bool True if active.
     */
    function is_plugin_active( string $plugin ): bool {
        return in_array( $plugin, get_option( 'active_plugins', [] ), true );
    }
}

if ( ! function_exists( 'activate_plugin' ) ) {
    /**
     * Activate a plugin.
     *
     * @param string $plugin Plugin file.
     * @return null|WP_Error Null on success, WP_Error on failure.
     */
    function activate_plugin( string $plugin ) {
        // Tests set this to a WP_Error to exercise the activation-failure path.
        return $GLOBALS['wp_activate_plugin_result'] ?? null;
    }
}

if ( ! function_exists( 'deactivate_plugins' ) ) {
    /**
     * Deactivate plugins.
     *
     * @param string|array $plugins Plugins to deactivate.
     */
    function deactivate_plugins( $plugins ): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'delete_plugins' ) ) {
    /**
     * Delete plugins.
     *
     * @param array $plugins Plugins to delete.
     * @return bool|WP_Error True on success.
     */
    function delete_plugins( array $plugins ) {
        return true;
    }
}

if ( ! function_exists( 'get_plugin_data' ) ) {
    /**
     * Get plugin data.
     *
     * @param string $plugin_file Plugin file.
     * @param bool   $markup      Apply markup.
     * @param bool   $translate   Translate.
     * @return array Plugin data.
     */
    function get_plugin_data( string $plugin_file, bool $markup = true, bool $translate = true ): array {
        return [
            'Name'    => 'Test Plugin',
            'Version' => '1.0.0',
        ];
    }
}

if ( ! function_exists( 'wp_clean_plugins_cache' ) ) {
    /**
     * Clean plugins cache.
     */
    function wp_clean_plugins_cache(): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'plugins_api' ) ) {
    /**
     * Get plugin API info.
     *
     * @param string $action Action.
     * @param array  $args   Args.
     * @return object|WP_Error Plugin info.
     */
    function plugins_api( string $action, array $args = [] ) {
        return (object) [
            'name'          => 'Test Plugin',
            'version'       => '1.0.0',
            'download_link' => 'http://example.com/plugin.zip',
        ];
    }
}

// ============================================================================
// Theme Functions
// ============================================================================

if ( ! function_exists( 'wp_get_themes' ) ) {
    /**
     * Get installed themes.
     *
     * @return array Themes.
     */
    function wp_get_themes(): array {
        return [];
    }
}

if ( ! function_exists( 'wp_get_theme' ) ) {
    /**
     * Get theme.
     *
     * @param string|null $stylesheet Theme stylesheet.
     * @return object Theme object.
     */
    function wp_get_theme( ?string $stylesheet = null ): object {
        return new class( $stylesheet ) {
            private ?string $stylesheet;

            public function __construct( ?string $stylesheet ) {
                $this->stylesheet = $stylesheet;
            }

            public function exists(): bool {
                return $this->stylesheet === 'twentytwentyfour';
            }

            public function get( string $header ): string {
                return match ( $header ) {
                    'Name'    => 'Test Theme',
                    'Version' => '1.0.0',
                    default   => '',
                };
            }

            public function parent(): ?object {
                return null;
            }

            public function get_stylesheet(): string {
                return $this->stylesheet ?? 'twentytwentyfour';
            }
        };
    }
}

if ( ! function_exists( 'get_stylesheet' ) ) {
    /**
     * Get current stylesheet.
     *
     * @return string Stylesheet name.
     */
    function get_stylesheet(): string {
        return 'twentytwentyfour';
    }
}

if ( ! function_exists( 'get_template' ) ) {
    /**
     * Get current template.
     *
     * @return string Template name.
     */
    function get_template(): string {
        return 'twentytwentyfour';
    }
}

if ( ! function_exists( 'switch_theme' ) ) {
    /**
     * Switch theme.
     *
     * @param string $stylesheet Theme stylesheet.
     */
    function switch_theme( string $stylesheet ): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'delete_theme' ) ) {
    /**
     * Delete theme.
     *
     * @param string $stylesheet Theme stylesheet.
     * @return bool|WP_Error True on success.
     */
    function delete_theme( string $stylesheet ) {
        return true;
    }
}

if ( ! function_exists( 'wp_clean_themes_cache' ) ) {
    /**
     * Clean themes cache.
     */
    function wp_clean_themes_cache(): void {
        // No-op in tests.
    }
}

if ( ! function_exists( 'themes_api' ) ) {
    /**
     * Get theme API info.
     *
     * @param string $action Action.
     * @param array  $args   Args.
     * @return object|WP_Error Theme info.
     */
    function themes_api( string $action, array $args = [] ) {
        return (object) [
            'name'          => 'Test Theme',
            'version'       => '1.0.0',
            'download_link' => 'http://example.com/theme.zip',
        ];
    }
}

// ============================================================================
// Sanitization Functions
// ============================================================================

if ( ! function_exists( 'sanitize_text_field' ) ) {
    /**
     * Sanitize text field.
     *
     * @param string $str String to sanitize.
     * @return string Sanitized string.
     */
    function sanitize_text_field( string $str ): string {
        return trim( strip_tags( $str ) );
    }
}

if ( ! function_exists( 'sanitize_title' ) ) {
    /**
     * Sanitize a title, or return a fallback title.
     *
     * @param string $title     The string to be sanitized.
     * @param string $fallback  Optional. A title to use if $title is empty.
     * @param string $context   Optional. The operation for which the string is sanitized.
     * @return string The sanitized string.
     */
    function sanitize_title( string $title, string $fallback = '', string $context = 'save' ): string {
        $title = strip_tags( $title );
        $title = strtolower( $title );
        $title = preg_replace( '/[^a-z0-9\-]/', '-', $title );
        $title = preg_replace( '/-+/', '-', $title );
        $title = trim( $title, '-' );
        return $title !== '' ? $title : $fallback;
    }
}

// ============================================================================
// WordPress Abilities API Functions
// ============================================================================

if ( ! function_exists( 'register_site_ability' ) ) {
    /**
     * Register a site ability.
     *
     * @param string   $name     Ability name.
     * @param callable $callback Ability callback.
     * @param array    $args     Additional args.
     */
    function register_site_ability( string $name, callable $callback, array $args = [] ): void {
        // No-op in tests - store for verification if needed.
    }
}

if ( ! function_exists( 'wp_register_ability' ) ) {
    /**
     * Register a site ability (alternative name).
     *
     * @param string $name     Ability name.
     * @param array  $args     Args including callback.
     */
    function wp_register_ability( string $name, array $args = [] ): void {
        global $wp_registered_abilities;
        if ( ! is_array( $wp_registered_abilities ) ) {
            $wp_registered_abilities = [];
        }
        $wp_registered_abilities[ $name ] = $args;
    }
}

if ( ! class_exists( 'WP_Post' ) ) {
    /**
     * WP_Post stub.
     */
    class WP_Post {
        public int $ID = 0;
        public string $post_title = 'Test Post';
        public string $post_type = 'post';
        public string $post_status = 'publish';
        public string $post_content = '';
        public string $post_excerpt = '';
        public string $post_name = 'test-post';
        public int $post_author = 1;
        public int $post_parent = 0;
        public string $post_date = '2026-01-01 00:00:00';
        public string $post_modified = '2026-01-01 00:00:00';
        public int $menu_order = 0;
        public string $guid = '';
        public string $comment_status = 'open';
        public int $comment_count = 0;
        public string $ping_status = 'open';
        public string $post_password = '';
        public string $post_mime_type = '';
        public string $filter = 'raw';

        /**
         * @param array<string, mixed> $props Property overrides.
         */
        public function __construct( array $props = [] ) {
            foreach ( $props as $key => $value ) {
                if ( property_exists( $this, $key ) ) {
                    $this->{$key} = $value;
                }
            }
        }
    }
}

if ( ! class_exists( 'WP_User' ) ) {
    /**
     * WP_User stub.
     */
    class WP_User {
        public int $ID = 0;
        public string $user_login = 'testuser';
        public string $user_email = 'test@example.com';
        public string $display_name = 'Test User';
        public string $user_nicename = 'testuser';
        public string $user_url = '';
        public string $user_registered = '2026-01-01 00:00:00';
        /** @var array<int, string> */
        public array $roles = [ 'subscriber' ];
        /** @var array<string, bool> */
        public array $allcaps = [];

        public function __construct( int $id = 0 ) {
            $this->ID = $id;
        }

        /**
         * Assign a role (records the call for assertions).
         */
        public function set_role( string $role ): void {
            $this->roles                       = [ $role ];
            $GLOBALS['wp_last_set_role']       = $role;
        }

        /**
         * @param string $cap Capability.
         */
        public function has_cap( string $cap ): bool {
            return ! empty( $this->allcaps[ $cap ] );
        }
    }
}

if ( ! function_exists( 'get_user_by' ) ) {
    /**
     * Get a user by field.
     *
     * @param string     $field Field name.
     * @param int|string $value Field value.
     * @return WP_User|false
     */
    function get_user_by( string $field, $value ) {
        global $wp_missing_users;
        $id = 'id' === strtolower( $field ) ? (int) $value : 5;

        if ( is_array( $wp_missing_users ) && in_array( $id, $wp_missing_users, true ) ) {
            return false;
        }

        return new WP_User( $id );
    }
}

if ( ! class_exists( 'WP_Query' ) ) {
    /**
     * Minimal WP_Query stub that records the args it was constructed with.
     */
    class WP_Query {
        /** @var array<int, object> */
        public array $posts = [];

        public int $found_posts = 0;

        public int $max_num_pages = 0;

        /**
         * @param array<string, mixed> $args Query args.
         */
        public function __construct( array $args = [] ) {
            $GLOBALS['wp_query_last_args'] = $args;
            $this->posts                   = $GLOBALS['wp_query_stub_posts'] ?? [];
            $this->found_posts             = count( $this->posts );
        }
    }
}

/**
 * Registered abilities recorded by the wp_register_ability stub.
 *
 * @return array<string, array<string, mixed>>
 */
function get_registered_abilities(): array {
    global $wp_registered_abilities;
    return is_array( $wp_registered_abilities ) ? $wp_registered_abilities : [];
}

/**
 * Reset recorded ability registrations between tests.
 */
function reset_registered_abilities(): void {
    global $wp_registered_abilities;
    $wp_registered_abilities = [];
}

if ( ! function_exists( 'wp_register_ability_category' ) ) {
    /**
     * Register an ability category.
     *
     * @param string $slug Ability category slug.
     * @param array  $args Category args.
     * @return bool True on success.
     */
    function wp_register_ability_category( string $slug, array $args = [] ): bool {
        // Records the slug, so tests can see what was registered.
        $GLOBALS['lw_test_ability_categories'][ $slug ] = $args;
        return true;
    }
}

if ( ! function_exists( 'wp_has_ability_category' ) ) {
    /**
     * Whether an ability category is registered.
     *
     * @param string $slug Ability category slug.
     * @return bool
     */
    function wp_has_ability_category( string $slug ): bool {
        return isset( $GLOBALS['lw_test_ability_categories'][ $slug ] );
    }
}

if ( ! function_exists( 'get_comment' ) ) {
    /**
     * Get comment.
     *
     * @param int|null $comment_id Comment ID.
     * @return object|null Comment object.
     */
    function get_comment( ?int $comment_id = null ): ?object {
        if ( $comment_id === null || $comment_id < 1 ) {
            return null;
        }
        return new WP_Comment(
            [
                'comment_ID'      => $comment_id,
                'comment_post_ID' => $GLOBALS['wp_stub_comment_post_id'] ?? 1,
            ]
        );
    }
}

if ( ! function_exists( 'wp_update_comment' ) ) {
    /**
     * Update comment.
     *
     * @param array $commentarr Comment data.
     * @return int|false Comment ID on success.
     */
    function wp_update_comment( array $commentarr ) {
        $GLOBALS['wp_updated_comments'][] = wp_unslash( $commentarr );
        return $commentarr['comment_ID'] ?? false;
    }
}

if ( ! function_exists( 'wp_set_comment_status' ) ) {
    /**
     * Set comment status.
     *
     * @param int    $comment_id Comment ID.
     * @param string $status     Status.
     * @return bool True on success.
     */
    function wp_set_comment_status( int $comment_id, string $status ): bool {
        return true;
    }
}

if ( ! function_exists( 'wp_trash_comment' ) ) {
    /**
     * Trash comment.
     *
     * @param int $comment_id Comment ID.
     * @return bool True on success.
     */
    function wp_trash_comment( int $comment_id ): bool {
        return true;
    }
}

if ( ! function_exists( 'wp_delete_comment' ) ) {
    /**
     * Delete comment.
     *
     * @param int  $comment_id   Comment ID.
     * @param bool $force_delete Force delete.
     * @return bool True on success.
     */
    function wp_delete_comment( int $comment_id, bool $force_delete = false ): bool {
        return true;
    }
}

if ( ! function_exists( 'wp_spam_comment' ) ) {
    /**
     * Mark comment as spam.
     *
     * @param int $comment_id Comment ID.
     * @return bool True on success.
     */
    function wp_spam_comment( int $comment_id ): bool {
        return true;
    }
}

// ============================================================================
// Post Functions (CRUD)
// ============================================================================

if ( ! function_exists( 'wp_update_post' ) ) {
    /**
     * Update a post.
     *
     * @param array $postarr Post data.
     * @return int|WP_Error Post ID on success.
     */
    function wp_update_post( array $postarr ) {
        $GLOBALS['wp_saved_posts'][] = wp_unslash( $postarr );
        return $postarr['ID'] ?? 0;
    }
}

if ( ! function_exists( 'wp_insert_post' ) ) {
    /**
     * Insert a post.
     *
     * @param array $postarr Post data.
     * @return int|WP_Error Post ID on success.
     */
    function wp_insert_post( array $postarr ) {
        // Core unslashes the post data before saving it.
        $GLOBALS['wp_saved_posts'][] = wp_unslash( $postarr );
        return 1;
    }
}

if ( ! function_exists( 'wp_trash_post' ) ) {
    /**
     * Trash a post.
     *
     * @param int $post_id Post ID.
     * @return object|false Post data on success.
     */
    function wp_trash_post( int $post_id ) {
        return (object) [ 'ID' => $post_id ];
    }
}

if ( ! function_exists( 'wp_delete_post' ) ) {
    /**
     * Delete a post.
     *
     * @param int  $post_id      Post ID.
     * @param bool $force_delete Force delete.
     * @return object|false Post data on success.
     */
    function wp_delete_post( int $post_id, bool $force_delete = false ) {
        return (object) [ 'ID' => $post_id ];
    }
}

if ( ! function_exists( 'wp_untrash_post' ) ) {
    /**
     * Restore a post from trash.
     *
     * @param int $post_id Post ID.
     * @return object|false Post data on success.
     */
    function wp_untrash_post( int $post_id ) {
        return (object) [ 'ID' => $post_id ];
    }
}

if ( ! function_exists( 'get_post_thumbnail_id' ) ) {
    /**
     * Get post thumbnail (featured image) ID.
     *
     * @param int|WP_Post|null $post Post ID or post object.
     * @return int|false Thumbnail ID or false if none.
     */
    function get_post_thumbnail_id( $post = null ) {
        // In tests, return false (no featured image) by default.
        return false;
    }
}

// ============================================================================
// Constants
// ============================================================================

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', '/tmp/wordpress/' );
}

if ( ! defined( 'WP_CONTENT_DIR' ) ) {
    define( 'WP_CONTENT_DIR', ABSPATH . 'wp-content' );
}

if ( ! defined( 'WP_PLUGIN_DIR' ) ) {
    define( 'WP_PLUGIN_DIR', WP_CONTENT_DIR . '/plugins' );
}

// wpdb result types
if ( ! defined( 'OBJECT' ) ) {
    define( 'OBJECT', 'OBJECT' );
}

if ( ! defined( 'ARRAY_A' ) ) {
    define( 'ARRAY_A', 'ARRAY_A' );
}

if ( ! defined( 'ARRAY_N' ) ) {
    define( 'ARRAY_N', 'ARRAY_N' );
}

// ============================================================================
// Database Stub
// ============================================================================

if ( ! isset( $GLOBALS['wpdb'] ) ) {
    $GLOBALS['wpdb'] = new class() {
        public string $prefix = 'wp_';
        public string $posts = 'wp_posts';
        public string $postmeta = 'wp_postmeta';
        public string $comments = 'wp_comments';
        public string $commentmeta = 'wp_commentmeta';
        public string $options = 'wp_options';
        public string $term_relationships = 'wp_term_relationships';

        public function get_results( string $query, $output = OBJECT ) {
            return [];
        }

        public function get_var( string $query ) {
            return 0;
        }

        public function get_col( string $query ): array {
            return [];
        }

        public function query( string $query ) {
            return 0;
        }

        public function prepare( string $query, ...$args ): string {
            return $query;
        }
    };
}

// ============================================================================
// Reset Filters Helper (for testing)
// ============================================================================

/**
 * Reset all WordPress filters.
 * Useful for cleaning up between tests.
 */
function reset_wp_filters(): void {
    global $wp_filter;
    $wp_filter = [];
}

/**
 * Reset all WordPress options.
 * Useful for cleaning up between tests.
 */
function reset_wp_options(): void {
    global $wp_options;
    $wp_options = [];
}

/**
 * Reset the in-memory post-meta store between tests.
 */
function reset_wp_post_meta(): void {
    global $wp_post_meta;
    $wp_post_meta = [];
}

// ============================================================================
// WooCommerce test doubles
// ============================================================================

if ( ! class_exists( 'WooCommerce' ) ) {
    /**
     * Minimal WooCommerce stand-in so the `class_exists( 'WooCommerce' )` guards
     * in the services pass under unit tests (no real WooCommerce is loaded).
     */
    class WooCommerce {}
}

if ( ! function_exists( 'wc_get_orders' ) ) {
    /**
     * Test double for wc_get_orders(): records the query args it was called with
     * in $GLOBALS['wc_get_orders_last_args'] and returns a paginated-shape result
     * ($GLOBALS['wc_get_orders_result'] when set, otherwise an empty result).
     *
     * @param array<string, mixed> $args Query args from the code under test.
     * @return object
     */
    function wc_get_orders( array $args = [] ): object {
        $GLOBALS['wc_get_orders_last_args'] = $args;
        return $GLOBALS['wc_get_orders_result'] ?? (object) [
            'orders'        => [],
            'total'         => 0,
            'max_num_pages' => 0,
        ];
    }
}

if ( ! function_exists( 'wp_set_password' ) ) {
    /**
     * Set a user's password.
     *
     * @param string $password New password.
     * @param int    $user_id  User ID.
     */
    function wp_set_password( string $password, int $user_id ): void {
        $GLOBALS['wp_last_set_password'] = [ 'user_id' => $user_id, 'password' => $password ];
    }
}

if ( ! function_exists( 'wp_update_user' ) ) {
    /**
     * Update a user.
     *
     * @param array<string, mixed> $userdata User data.
     * @return int|WP_Error User ID on success.
     */
    function wp_update_user( array $userdata ) {
        // Core hashes user_pass as given and unslashes the other fields.
        $GLOBALS['wp_last_updated_user'] = array_merge( wp_unslash( $userdata ), array_intersect_key( $userdata, [ 'user_pass' => 1 ] ) );
        return (int) ( $userdata['ID'] ?? 0 );
    }
}

if ( ! function_exists( 'wp_generate_password' ) ) {
    /**
     * Generate a password.
     *
     * @param int  $length              Length.
     * @param bool $special_chars       Include special characters.
     * @param bool $extra_special_chars Include extra special characters.
     */
    function wp_generate_password( int $length = 12, bool $special_chars = true, bool $extra_special_chars = false ): string {
        return str_repeat( 'a', $length );
    }
}

if ( ! function_exists( 'wp_delete_attachment' ) ) {
    /**
     * Delete an attachment.
     *
     * @param int  $post_id Attachment ID.
     * @param bool $force   Force delete.
     * @return object|false
     */
    function wp_delete_attachment( int $post_id, bool $force = false ) {
        $GLOBALS['wp_last_deleted_attachment'] = [ 'id' => $post_id, 'force' => $force ];
        return new WP_Post( [ 'ID' => $post_id, 'post_type' => 'attachment' ] );
    }
}

if ( ! function_exists( 'get_password_reset_key' ) ) {
    /**
     * Generate a password reset key.
     *
     * @param object $user User object.
     * @return string
     */
    function get_password_reset_key( object $user ): string {
        return 'reset-key-' . ( $user->ID ?? 0 );
    }
}

if ( ! function_exists( 'wp_login_url' ) ) {
    /**
     * Login URL.
     *
     * @param string $redirect Redirect URL.
     */
    function wp_login_url( string $redirect = '' ): string {
        return 'http://example.com/wp-login.php';
    }
}

if ( ! function_exists( 'get_permalink' ) ) {
    /**
     * Stub for get_permalink().
     */
    function get_permalink( $post = 0, bool $leavename = false ): string {
        return 'http://example.com/?p=' . ( is_object( $post ) ? $post->ID : (int) $post );
    }
}

if ( ! function_exists( 'get_the_post_thumbnail_url' ) ) {
    /**
     * Stub for get_the_post_thumbnail_url().
     */
    function get_the_post_thumbnail_url( $post = null, string $size = 'post-thumbnail' ) {
        return false;
    }
}

if ( ! function_exists( 'get_the_author_meta' ) ) {
    /**
     * Stub for get_the_author_meta().
     */
    function get_the_author_meta( string $field = '', $user_id = false ): string {
        return 'Test Author';
    }
}

if ( ! function_exists( 'get_object_taxonomies' ) ) {
    /**
     * Stub for get_object_taxonomies().
     */
    function get_object_taxonomies( $object_type, string $output = 'names' ): array {
        return 'names' === $output ? ( $GLOBALS['wp_stub_object_taxonomies'] ?? [] ) : [];
    }
}

if ( ! function_exists( 'wp_get_object_terms' ) ) {
    /**
     * Stub for wp_get_object_terms().
     */
    function wp_get_object_terms( $object_ids, $taxonomies, array $args = [] ): array {
        return [];
    }
}

if ( ! function_exists( 'wp_get_attachment_url' ) ) {
    /**
     * Stub for wp_get_attachment_url().
     */
    function wp_get_attachment_url( int $attachment_id = 0 ) {
        return false;
    }
}

if ( ! function_exists( 'maybe_unserialize' ) ) {
    /**
     * Unserialize a value only if it was serialized.
     *
     * @param mixed $data Value.
     * @return mixed
     */
    function maybe_unserialize( $data ) {
        if ( is_string( $data ) && preg_match( '/^[aOs]:\d+:/', $data ) ) {
            $result = @unserialize( trim( $data ) );
            return false === $result && 'b:0;' !== $data ? $data : $result;
        }
        return $data;
    }
}

// ============================================================================
// Comment stubs
// ============================================================================

if ( ! class_exists( 'WP_Comment' ) ) {
    /**
     * WP_Comment stub.
     */
    class WP_Comment {
        public string $comment_ID = '0';
        public string $comment_post_ID = '0';
        public string $comment_author = 'Test Author';
        public string $comment_author_email = 'author@example.com';
        public string $comment_author_url = '';
        public string $comment_author_IP = '127.0.0.1';
        public string $comment_content = 'Test comment';
        public string $comment_date = '2026-01-01 00:00:00';
        public string $comment_date_gmt = '2026-01-01 00:00:00';
        public string $comment_approved = '1';
        public string $comment_parent = '0';
        public string $comment_type = 'comment';
        public string $comment_agent = '';
        public string $user_id = '0';

        /**
         * @param array<string, mixed> $props Property overrides.
         */
        public function __construct( array $props = [] ) {
            foreach ( $props as $key => $value ) {
                if ( property_exists( $this, $key ) ) {
                    $this->{$key} = (string) $value;
                }
            }
        }
    }
}

if ( ! function_exists( 'get_comments' ) ) {
    /**
     * Test double for get_comments(): records every args array it was called
     * with, and returns $GLOBALS['wp_comments_stub'] (or a count when asked).
     *
     * @param array<string, mixed> $args Query args.
     * @return array<int, WP_Comment>|int
     */
    function get_comments( array $args = [] ) {
        $GLOBALS['wp_get_comments_calls'][] = $args;
        $GLOBALS['wp_get_comments_last_args'] = $args;

        if ( ! empty( $args['count'] ) ) {
            $key = ( $args['type'] ?? 'any' ) . ':' . ( $args['status'] ?? 'all' );
            return (int) ( $GLOBALS['wp_comment_counts_stub'][ $key ] ?? 0 );
        }

        return $GLOBALS['wp_comments_stub'] ?? [];
    }
}

if ( ! function_exists( 'get_comment_meta' ) ) {
    /**
     * Get comment meta.
     *
     * @param int    $comment_id Comment ID.
     * @param string $key        Meta key.
     * @param bool   $single     Return single value.
     * @return mixed
     */
    function get_comment_meta( int $comment_id, string $key = '', bool $single = false ) {
        global $wp_comment_meta;
        $value = $wp_comment_meta[ $comment_id ][ $key ] ?? null;
        if ( null === $value ) {
            return $single ? '' : [];
        }
        return $single ? $value : [ $value ];
    }
}

if ( ! function_exists( 'wp_get_comment_status' ) ) {
    /**
     * Comment status.
     *
     * @param mixed $comment Comment.
     */
    function wp_get_comment_status( $comment ): string {
        return 'approved';
    }
}

if ( ! function_exists( 'get_avatar_url' ) ) {
    /**
     * Avatar URL.
     *
     * @param mixed                $id_or_email Identifier.
     * @param array<string, mixed> $args        Args.
     */
    function get_avatar_url( $id_or_email, array $args = [] ): string {
        return 'http://example.com/avatar.png';
    }
}

if ( ! function_exists( 'get_the_title' ) ) {
    /**
     * Post title.
     *
     * @param int $post_id Post ID.
     */
    function get_the_title( int $post_id = 0 ): string {
        return 'Test Post';
    }
}

/**
 * Reset recorded comment-query state between tests.
 */
function reset_wp_comments(): void {
    global $wp_comment_meta;
    $wp_comment_meta = [];
    unset(
        $GLOBALS['wp_get_comments_calls'],
        $GLOBALS['wp_get_comments_last_args'],
        $GLOBALS['wp_comments_stub'],
        $GLOBALS['wp_comment_counts_stub']
    );
}

// ============================================================================
// Term Stubs (in-memory store for unit tests)
// ============================================================================

if ( ! class_exists( 'WP_Term' ) ) {
    /**
     * Minimal WP_Term stand-in.
     */
    class WP_Term {
        public int $term_id = 0;
        public string $name = '';
        public string $slug = '';
        public string $taxonomy = 'category';
        public string $description = '';
        public int $parent = 0;
        public int $count = 0;

        /**
         * @param array<string, mixed> $props Property values.
         */
        public function __construct( array $props = [] ) {
            foreach ( $props as $name => $value ) {
                $this->$name = $value;
            }
        }
    }
}

if ( ! function_exists( 'taxonomy_exists' ) ) {
    /**
     * Only the two core taxonomies exist under unit tests.
     */
    function taxonomy_exists( string $taxonomy ): bool {
        return in_array( $taxonomy, [ 'category', 'post_tag' ], true );
    }
}

if ( ! function_exists( 'is_taxonomy_hierarchical' ) ) {
    function is_taxonomy_hierarchical( string $taxonomy ): bool {
        return 'category' === $taxonomy;
    }
}

if ( ! function_exists( 'get_term' ) ) {
    /**
     * Term from the in-memory store ($wp_terms), or null.
     *
     * @param int|object $term     Term ID or object.
     * @param string     $taxonomy Taxonomy (ignored).
     */
    function get_term( $term, $taxonomy = '' ) {
        global $wp_terms;
        $id = is_object( $term ) ? (int) $term->term_id : (int) $term;
        return $wp_terms[ $id ] ?? null;
    }
}

if ( ! function_exists( 'get_term_link' ) ) {
    function get_term_link( $term, string $taxonomy = '' ): string {
        return 'http://example.com/term/' . ( is_object( $term ) ? $term->slug : (string) $term );
    }
}

if ( ! function_exists( 'wp_insert_term' ) ) {
    /**
     * Create a term in the in-memory store.
     *
     * @param array<string, mixed> $args Term args.
     * @return array{term_id: int, term_taxonomy_id: int}
     */
    function wp_insert_term( string $name, string $taxonomy, array $args = [] ): array {
        global $wp_terms;
        $id               = 100 + count( (array) $wp_terms );
        $name             = wp_unslash( $name );
        $wp_terms[ $id ]  = new WP_Term( [ 'term_id' => $id, 'name' => $name, 'slug' => strtolower( $name ), 'taxonomy' => $taxonomy, 'description' => wp_unslash( $args['description'] ?? '' ) ] );
        return [ 'term_id' => $id, 'term_taxonomy_id' => $id ];
    }
}

if ( ! function_exists( 'wp_update_term' ) ) {
    /**
     * Update a term in the in-memory store.
     *
     * @param array<string, mixed> $args Term args.
     * @return array{term_id: int, term_taxonomy_id: int}
     */
    function wp_update_term( int $term_id, string $taxonomy, array $args = [] ): array {
        global $wp_terms;
        foreach ( wp_unslash( $args ) as $name => $value ) {
            $wp_terms[ $term_id ]->$name = $value;
        }
        return [ 'term_id' => $term_id, 'term_taxonomy_id' => $term_id ];
    }
}

if ( ! function_exists( 'update_term_meta' ) ) {
    /**
     * Update term meta (in-memory store).
     *
     * @param mixed $value Meta value.
     */
    function update_term_meta( int $term_id, string $key, $value ) {
        // Core returns WP_Error for a term shared between taxonomies.
        $shared = apply_filters( 'lwsm_stub_term_meta_result', null );
        if ( null !== $shared ) {
            return $shared;
        }
        return lwsm_stub_update_meta( 'term', $term_id, $key, $value );
    }
}

if ( ! function_exists( 'wp_unslash' ) ) {
    /**
     * Remove slashes from a string or array of strings.
     *
     * @param mixed $value Value.
     * @return mixed
     */
    function wp_unslash( $value ) {
        if ( is_array( $value ) ) {
            return array_map( 'wp_unslash', $value );
        }
        return is_string( $value ) ? stripslashes( $value ) : $value;
    }
}

if ( ! function_exists( 'sanitize_key' ) ) {
    function sanitize_key( string $key ): string {
        return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) );
    }
}

if ( ! function_exists( '_get_meta_table' ) ) {
    /**
     * Meta table name for an object type.
     *
     * @return string|false
     */
    function _get_meta_table( string $type ) {
        return in_array( $type, [ 'post', 'term', 'user', 'comment' ], true ) ? 'wp_' . $type . 'meta' : false;
    }
}

/**
 * Reset the in-memory term and term-meta stores between tests.
 *
 * @param array<int, WP_Term> $terms Terms to seed, keyed by ID.
 */
function reset_wp_terms( array $terms = [] ): void {
    global $wp_terms, $wp_term_meta;
    $wp_terms     = $terms;
    $wp_term_meta = [];
}

if ( ! function_exists( 'wp_slash' ) ) {
    /**
     * Add slashes to a string or array of strings.
     *
     * @param mixed $value Value.
     * @return mixed
     */
    function wp_slash( $value ) {
        if ( is_array( $value ) ) {
            return array_map( 'wp_slash', $value );
        }
        return is_string( $value ) ? addslashes( $value ) : $value;
    }
}

if ( ! function_exists( 'add_post_meta' ) ) {
    /**
     * Add post meta (in-memory store). Unslashes key and value like core's
     * add_metadata(), so a caller that forgets wp_slash() loses backslashes.
     *
     * @param mixed $value Meta value.
     */
    function add_post_meta( int $post_id, string $key, $value, bool $unique = false ): int {
        global $wp_post_meta;
        $wp_post_meta[ $post_id ][ wp_unslash( $key ) ][] = wp_unslash( $value );
        return 1;
    }
}

if ( ! function_exists( 'wp_set_object_terms' ) ) {
    /**
     * @param mixed $terms Terms.
     */
    function wp_set_object_terms( int $object_id, $terms, string $taxonomy ): array {
        $GLOBALS['wp_set_object_terms_calls'][] = [ $object_id, $terms, $taxonomy ];
        return [];
    }
}

if ( ! function_exists( 'set_post_thumbnail' ) ) {
    function set_post_thumbnail( $post, int $thumbnail_id ): bool {
        return true;
    }
}

if ( ! function_exists( 'get_current_user_id' ) ) {
    function get_current_user_id(): int {
        return (int) ( $GLOBALS['wp_current_user_id'] ?? 1 );
    }
}

if ( ! class_exists( 'WP_REST_Request' ) ) {
    /**
     * Minimal WP_REST_Request stub.
     */
    class WP_REST_Request {
        private string $method;
        private string $route;

        public function __construct( string $method = 'GET', string $route = '' ) {
            $this->method = $method;
            $this->route  = $route;
        }

        public function get_method(): string {
            return $this->method;
        }

        public function get_route(): string {
            return $this->route;
        }

        private string $body = '';

        public function set_body( string $body ): void {
            $this->body = $body;
        }

        public function get_body(): string {
            return $this->body;
        }

        /**
         * @return array<string, mixed>|null
         */
        public function get_json_params(): ?array {
            $decoded = json_decode( $this->body, true );
            return is_array( $decoded ) ? $decoded : null;
        }

        /**
         * @return array<string, mixed>
         */
        public function get_body_params(): array {
            return [];
        }
    }
}

if ( ! function_exists( 'is_user_logged_in' ) ) {
    /**
     * Whether a user is logged in.
     */
    function is_user_logged_in(): bool {
        return (bool) ( $GLOBALS['wp_user_logged_in'] ?? false );
    }
}

// ============================================================================
// Post type / taxonomy objects and remaining write stubs
// ============================================================================

if ( ! class_exists( 'WP_Post_Type' ) ) {
    /**
     * Minimal WP_Post_Type stand-in: name plus the resolved cap object.
     */
    class WP_Post_Type {
        public string $name = '';
        public object $cap;

        /**
         * @param array<string, string> $cap Capability map.
         */
        public function __construct( string $name, array $cap ) {
            $this->name = $name;
            $this->cap  = (object) $cap;
        }
    }
}

if ( ! class_exists( 'WP_Taxonomy' ) ) {
    /**
     * Minimal WP_Taxonomy stand-in: name plus the resolved cap object.
     */
    class WP_Taxonomy {
        public string $name = '';
        public object $cap;

        /**
         * @param array<string, string> $cap Capability map.
         */
        public function __construct( string $name, array $cap ) {
            $this->name = $name;
            $this->cap  = (object) $cap;
        }
    }
}

if ( ! function_exists( 'get_post_type_object' ) ) {
    /**
     * Core-shaped cap objects for 'post' and 'page'; any other type is
     * unregistered unless a test seeds $GLOBALS['wp_stub_post_type_objects'].
     */
    function get_post_type_object( string $post_type ): ?WP_Post_Type {
        if ( isset( $GLOBALS['wp_stub_post_type_objects'][ $post_type ] ) ) {
            return $GLOBALS['wp_stub_post_type_objects'][ $post_type ];
        }
        if ( ! in_array( $post_type, [ 'post', 'page', 'attachment' ], true ) ) {
            return null;
        }
        $plural = 'page' === $post_type ? 'pages' : 'posts';
        return new WP_Post_Type(
            $post_type,
            [
                'create_posts'       => "edit_{$plural}",
                'edit_posts'         => "edit_{$plural}",
                'publish_posts'      => "publish_{$plural}",
                'edit_others_posts'  => "edit_others_{$plural}",
                'delete_posts'       => "delete_{$plural}",
            ]
        );
    }
}

if ( ! function_exists( 'get_taxonomy' ) ) {
    /**
     * Core-shaped cap objects for the two core taxonomies taxonomy_exists() knows.
     *
     * @return WP_Taxonomy|false
     */
    function get_taxonomy( string $taxonomy ) {
        if ( isset( $GLOBALS['wp_stub_taxonomy_objects'][ $taxonomy ] ) ) {
            return $GLOBALS['wp_stub_taxonomy_objects'][ $taxonomy ];
        }
        if ( ! taxonomy_exists( $taxonomy ) ) {
            return false;
        }
        return new WP_Taxonomy(
            $taxonomy,
            [
                'manage_terms' => 'manage_categories',
                'edit_terms'   => 'manage_categories',
                'delete_terms' => 'manage_categories',
                'assign_terms' => 'edit_posts',
            ]
        );
    }
}

if ( ! function_exists( 'wp_delete_term' ) ) {
    /**
     * Remove a term from the in-memory store.
     *
     * @return bool
     */
    function wp_delete_term( int $term_id, string $taxonomy ) {
        global $wp_terms;
        unset( $wp_terms[ $term_id ] );
        return true;
    }
}

if ( ! function_exists( 'wp_insert_comment' ) ) {
    /**
     * Records the comment data and returns a fixed new ID.
     *
     * @param array<string, mixed> $commentdata Comment data.
     */
    function wp_insert_comment( array $commentdata ): int {
        $GLOBALS['wp_inserted_comments'][] = wp_unslash( $commentdata );
        return 55;
    }
}

if ( ! function_exists( 'wp_set_post_tags' ) ) {
    /**
     * Records the tag assignment.
     *
     * @param mixed $tags Tags.
     */
    function wp_set_post_tags( int $post_id, $tags = '', bool $append = false ): array {
        $GLOBALS['wp_set_post_tags_calls'][] = [ $post_id, $tags ];
        return [];
    }
}

if ( ! function_exists( 'get_term_by' ) ) {
    /**
     * Look up a term in the in-memory store by slug or name.
     *
     * @param mixed $value Value.
     * @return WP_Term|false
     */
    function get_term_by( string $field, $value, string $taxonomy = '' ) {
        global $wp_terms;
        foreach ( (array) $wp_terms as $term ) {
            if ( isset( $term->$field ) && $term->$field === $value ) {
                return $term;
            }
        }
        return false;
    }
}

if ( ! function_exists( 'wp_kses_post' ) ) {
    /**
     * Pass-through: unit tests do not exercise KSES.
     */
    function wp_kses_post( string $data ): string {
        return $data;
    }
}

if ( ! function_exists( 'wp_delete_file' ) ) {
    /**
     * Records the path instead of touching the filesystem.
     */
    function wp_delete_file( string $file ): bool {
        $GLOBALS['wp_deleted_files'][] = $file;
        return true;
    }
}

// ============================================================================
// Meta write semantics (mirrors core update_metadata())
// ============================================================================

if ( ! function_exists( 'is_serialized' ) ) {
    /**
     * Whether a value is a serialized string (simplified).
     *
     * @param mixed $data Value.
     */
    function is_serialized( $data ): bool {
        if ( ! is_string( $data ) ) {
            return false;
        }
        $data = trim( $data );
        return 'N;' === $data || (bool) preg_match( '/^([adObis]):/', $data );
    }
}

if ( ! function_exists( 'maybe_serialize' ) ) {
    /**
     * Serialize arrays/objects, and double-serialize serialized strings, like core.
     *
     * @param mixed $data Value.
     * @return mixed
     */
    function maybe_serialize( $data ) {
        if ( is_array( $data ) || is_object( $data ) || is_serialized( $data ) ) {
            return serialize( $data );
        }
        return $data;
    }
}

if ( ! function_exists( 'sanitize_meta' ) ) {
    /**
     * Apply the "sanitize_{type}_meta_{key}" filter, like core.
     *
     * @param mixed $value Meta value.
     * @return mixed
     */
    function sanitize_meta( string $key, $value, string $type, string $subtype = '' ) {
        return apply_filters( "sanitize_{$type}_meta_{$key}", $value, $key, $type );
    }
}

if ( ! function_exists( 'sanitize_option' ) ) {
    /**
     * Apply the "sanitize_option_{name}" filter, like core.
     *
     * @param mixed $value Option value.
     * @return mixed
     */
    function sanitize_option( string $option, $value ) {
        return apply_filters( "sanitize_option_{$option}", $value, $option );
    }
}

if ( ! function_exists( 'get_object_subtype' ) ) {
    function get_object_subtype( string $type, int $id ): string {
        return '';
    }
}

if ( ! function_exists( 'wp_is_post_revision' ) ) {
    /**
     * @return int|false Parent post ID of a revision.
     */
    function wp_is_post_revision( $post ) {
        return $GLOBALS['wp_stub_revision_parent'][ (int) $post ] ?? false;
    }
}

if ( ! function_exists( 'get_metadata_raw' ) ) {
    /**
     * Stored values for one key (single row per key in the in-memory store).
     *
     * @return array<int, mixed>|null
     */
    function get_metadata_raw( string $type, int $id, string $key, bool $single = false ) {
        $store = $GLOBALS[ "wp_{$type}_meta" ] ?? [];
        if ( ! is_array( $store ) || ! isset( $store[ $id ] ) || ! array_key_exists( $key, $store[ $id ] ) ) {
            return null;
        }
        return $single ? $store[ $id ][ $key ] : [ $store[ $id ][ $key ] ];
    }
}

/**
 * The value as it comes back from the database: scalars as strings.
 *
 * @param mixed $value Value.
 * @return mixed
 */
function lwsm_stub_db_roundtrip( $value ) {
    $stored = maybe_serialize( $value );
    return maybe_unserialize( is_string( $stored ) ? $stored : (string) $stored );
}

/**
 * In-memory update_{type}_meta(): unslashes, sanitizes and returns false for an
 * unchanged value like core (identity check, then "0 rows affected"). Setting
 * $GLOBALS['wp_stub_meta_update_fails'] makes every write fail without storing.
 *
 * @param mixed $value Meta value.
 * @return int|bool
 */
function lwsm_stub_update_meta( string $type, int $id, string $key, $value ) {
    if ( ! empty( $GLOBALS['wp_stub_meta_update_fails'] ) ) {
        return false;
    }
    $key   = wp_unslash( $key );
    $value = sanitize_meta( $key, wp_unslash( $value ), $type );
    $old   = get_metadata_raw( $type, $id, $key );
    if ( null === $old ) {
        $GLOBALS[ "wp_{$type}_meta" ][ $id ][ $key ] = lwsm_stub_db_roundtrip( $value );
        return 1;
    }
    if ( (string) maybe_serialize( $old[0] ) === (string) maybe_serialize( $value ) ) {
        return false;
    }
    $GLOBALS[ "wp_{$type}_meta" ][ $id ][ $key ] = lwsm_stub_db_roundtrip( $value );
    return true;
}

if ( ! function_exists( 'update_user_meta' ) ) {
    /**
     * @param mixed $value Meta value.
     * @return int|bool
     */
    function update_user_meta( int $user_id, string $key, $value ) {
        return lwsm_stub_update_meta( 'user', $user_id, $key, $value );
    }
}

if ( ! function_exists( 'update_comment_meta' ) ) {
    /**
     * @param mixed $value Meta value.
     * @return int|bool
     */
    function update_comment_meta( int $comment_id, string $key, $value ) {
        return lwsm_stub_update_meta( 'comment', $comment_id, $key, $value );
    }
}

if ( ! function_exists( 'wp_insert_user' ) ) {
    /**
     * Records the user as core would store it: user_pass as given, the rest unslashed.
     *
     * @param array<string, mixed> $userdata User data.
     */
    function wp_insert_user( array $userdata ): int {
        $GLOBALS['wp_inserted_users'][] = array_merge( wp_unslash( $userdata ), array_intersect_key( $userdata, [ 'user_pass' => 1 ] ) );
        return 77;
    }
}

if ( ! function_exists( 'username_exists' ) ) {
    /**
     * @return int|false
     */
    function username_exists( string $username ) {
        return false;
    }
}

if ( ! function_exists( 'email_exists' ) ) {
    /**
     * @return int|false
     */
    function email_exists( string $email ) {
        return false;
    }
}

if ( ! function_exists( 'sanitize_user' ) ) {
    function sanitize_user( string $username, bool $strict = false ): string {
        return preg_replace( '/[^a-z0-9 _.\-@]/i', '', $username );
    }
}

if ( ! function_exists( 'sanitize_email' ) ) {
    function sanitize_email( string $email ): string {
        return trim( $email );
    }
}

/**
 * In-memory delete_{type}_meta(): unslashes the key like core's delete_metadata().
 */
function lwsm_stub_delete_meta( string $type, int $id, string $key ): bool {
    $key = wp_unslash( $key );
    if ( ! isset( $GLOBALS[ "wp_{$type}_meta" ][ $id ] ) || ! array_key_exists( $key, $GLOBALS[ "wp_{$type}_meta" ][ $id ] ) ) {
        return false;
    }
    unset( $GLOBALS[ "wp_{$type}_meta" ][ $id ][ $key ] );
    return true;
}

if ( ! function_exists( 'delete_user_meta' ) ) {
    function delete_user_meta( int $id, string $key ): bool {
        return lwsm_stub_delete_meta( 'user', $id, $key );
    }
}

if ( ! function_exists( 'delete_term_meta' ) ) {
    function delete_term_meta( int $id, string $key ): bool {
        return lwsm_stub_delete_meta( 'term', $id, $key );
    }
}

if ( ! function_exists( 'delete_comment_meta' ) ) {
    function delete_comment_meta( int $id, string $key ): bool {
        return lwsm_stub_delete_meta( 'comment', $id, $key );
    }
}
