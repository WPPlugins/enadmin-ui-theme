<?php
/**
 * Site-wide settings (set by administrators).
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnAdmin_UI_Settings {

    const OPTION = 'enadmin_ui_settings';

    private static $cache = null;
    private static $effective = null;
    private static $effective_user = null;

    public static function init() {
        add_action('admin_init', array(__CLASS__, 'register'));
    }

    /**
     * Every setting: key => array(type, tab, default).
     * No translated strings here: settings are read early on every admin request.
     */
    private static function core_schema() {
        return array(
            // Appearance
            'enabled' => array('bool', 'appearance', true),
            'theme' => array('theme', 'appearance', 'modern'),
            'primary_color' => array('color', 'appearance', '#17c653'),
            'rail' => array('choice:dark,light,brand', 'appearance', 'dark'),
            'font' => array('font', 'appearance', 'inter'),
            'radius' => array('int:0,24', 'appearance', 12),
            'default_mode' => array('choice:light,dark,auto', 'appearance', 'auto'),
            // Branding
            'logo_url' => array('url', 'branding', ''),
            'logo_dark_url' => array('url', 'branding', ''),
            'favicon_url' => array('url', 'branding', ''),
            'footer_text' => array('text', 'branding', ''),
            'hide_version' => array('bool', 'branding', false),
            // Toolbar
            'bar_hide' => array('slugs', 'toolbar', array('wp-logo')),
            'greeting' => array('text', 'toolbar', ''),
            // Menu
            'menu_hide' => array('slugs', 'menu', array()),
            // Dashboard
            'dash_hide' => array('list:welcome_panel,dashboard_right_now,dashboard_activity,dashboard_quick_press,dashboard_primary,dashboard_site_health', 'dashboard', array()),
            'welcome_title' => array('text', 'dashboard', ''),
            'welcome_text' => array('html', 'dashboard', ''),
            // Advanced
        );
    }

    /**
     * Full schema. Add-ons can add their own settings (stored in the same option) with the
     * `enadmin_ui_settings_schema` filter. Use the 'callback' type with a sanitize callable
     * as 4th element for structured values: array('callback', 'tab', $default, $callable).
     */
    public static function schema() {
        $schema = apply_filters('enadmin_ui_settings_schema', self::core_schema());
        return is_array($schema) ? $schema : self::core_schema();
    }

    public static function font_keys() {
        return array_values(array_unique(array_merge(array('inter', 'system'), (array) apply_filters('enadmin_ui_font_keys', array()))));
    }

    public static function defaults() {
        $out = array();
        foreach (self::schema() as $key => $field) {
            $out[$key] = $field[2];
        }
        return $out;
    }

    /**
     * Saved settings, exactly as configured by the administrator.
     */
    public static function raw() {
        if (self::$cache === null) {
            $saved = get_option(self::OPTION, array());
            self::$cache = array_merge(self::defaults(), is_array($saved) ? $saved : array());
        }
        return self::$cache;
    }

    /**
     * Settings in effect for the current user. Add-ons can adjust them (for example per user
     * role) with the `enadmin_ui_effective_settings` filter.
     */
    public static function all() {
        $user = function_exists('get_current_user_id') && did_action('set_current_user') ? get_current_user_id() : -1;
        if (self::$effective === null || self::$effective_user !== $user) {
            $settings = apply_filters('enadmin_ui_effective_settings', self::raw());
            self::$effective = is_array($settings) ? array_merge(self::raw(), $settings) : self::raw();
            self::$effective_user = $user;
        }
        return self::$effective;
    }

    public static function get($key) {
        $all = self::all();
        return isset($all[$key]) ? $all[$key] : null;
    }

    public static function flush() {
        self::$cache = null;
        self::$effective = null;
    }

    public static function register() {
        register_setting('enadmin_ui', self::OPTION, array(
            'type' => 'array',
            'sanitize_callback' => array(__CLASS__, 'sanitize'),
            'default' => self::defaults(),
        ));
    }

    /**
     * Each tab posts only its own fields (with a hidden `_tab`); the other tabs keep
     * their saved values. WordPress may call this a second time with the already-clean
     * full array (no `_tab`), so that case simply validates every value again.
     */
    public static function sanitize($input) {
        $input = is_array($input) ? $input : array();
        $tab = isset($input['_tab']) ? sanitize_key($input['_tab']) : '';
        $current = self::raw();
        $out = array();

        foreach (self::schema() as $key => $field) {
            $type = $field[0];
            $field_tab = $field[1];
            $default = $field[2];
            $callback = isset($field[3]) ? $field[3] : null;
            if ($tab !== '' && $field_tab !== $tab) {
                $value = isset($current[$key]) ? $current[$key] : $default;
            } elseif (array_key_exists($key, $input)) {
                $value = $input[$key];
            } elseif ($tab !== '' && ($type === 'bool' || strpos($type, 'list') === 0 || $type === 'slugs')) {
                // Unchecked boxes are not posted.
                $value = $type === 'bool' ? false : array();
            } else {
                $value = $default;
            }
            $out[$key] = ($type === 'callback' && is_callable($callback)) ? call_user_func($callback, $value, $default) : self::clean($type, $value, $default);
        }

        self::flush();
        return $out;
    }

    private static function clean($type, $value, $default) {
        $arg = '';
        if (strpos($type, ':') !== false) {
            list($type, $arg) = explode(':', $type, 2);
        }
        switch ($type) {
            case 'bool':
                return (bool) $value;
            case 'theme':
                $value = sanitize_key((string) $value);
                return array_key_exists($value, EnAdmin_UI_Themes::all()) ? $value : $default;
            case 'color':
                $color = sanitize_hex_color((string) $value);
                return $color ? $color : $default;
            case 'choice':
                return in_array($value, explode(',', $arg), true) ? $value : $default;
            case 'font':
                return in_array($value, self::font_keys(), true) ? $value : $default;
            case 'int':
                list($min, $max) = array_map('intval', explode(',', $arg));
                return is_numeric($value) ? max($min, min($max, (int) $value)) : $default;
            case 'url':
                return esc_url_raw(trim((string) $value));
            case 'text':
                return sanitize_text_field((string) $value);
            case 'html':
                return wp_kses_post((string) $value);
            case 'css':
                return trim(wp_strip_all_tags((string) $value));
            case 'list':
                $value = is_array($value) ? $value : array();
                return array_values(array_intersect(explode(',', $arg), array_map('strval', $value)));
            case 'slugs':
                $value = is_array($value) ? $value : array();
                $clean = array();
                foreach ($value as $slug) {
                    $slug = sanitize_text_field((string) $slug);
                    if ($slug !== '' && $slug !== 'enadmin-ui-theme') {
                        $clean[] = $slug;
                    }
                }
                return array_values(array_unique(array_slice($clean, 0, 100)));
        }
        return $default;
    }
}
