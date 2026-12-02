<?php
/**
 * Applies the admin theme. This plugin's purpose is to restyle the WordPress admin,
 * so its stylesheet loads on every admin screen while the theme is switched on;
 * every rule is scoped to body.enadmin-ui.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnAdmin_UI_Skin {

    public static function init() {
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue'), 5);
        add_filter('admin_body_class', array(__CLASS__, 'body_class'), 99);
        add_action('adminmenu', array(__CLASS__, 'render_brand'));
        add_action('admin_head-profile.php', array(__CLASS__, 'remove_color_scheme_picker'));
        add_action('admin_head-user-edit.php', array(__CLASS__, 'remove_color_scheme_picker'));
    }

    public static function is_active() {
        // Emergency switch: define( 'ENADMIN_UI_DISABLE', true ); in wp-config.php.
        if (defined('ENADMIN_UI_DISABLE') && ENADMIN_UI_DISABLE) {
            return false;
        }
        return is_admin() && (bool) EnAdmin_UI_Settings::get('enabled');
    }

    public static function enqueue() {
        if (!self::is_active()) {
            return;
        }
        $theme = EnAdmin_UI_Themes::current();

        wp_enqueue_style('enadmin-ui-icons', ENADMIN_UI_URL . 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css', array(), '1.11.3');
        wp_enqueue_style('enadmin-ui', ENADMIN_UI_URL . 'assets/css/admin.css', array('enadmin-ui-icons'), enadmin_ui_asset_ver('assets/css/admin.css'));
        // Accent color and corner radius as CSS variables. Each value is validated and escaped right here.
        $s = EnAdmin_UI_Settings::all();
        $color = sanitize_hex_color((string) $s['primary_color']);
        $color = $color ? $color : '#2271b1';
        $rgb = sscanf(strlen($color) === 4 ? '#' . $color[1] . $color[1] . $color[2] . $color[2] . $color[3] . $color[3] : $color, '#%02x%02x%02x');
        wp_add_inline_style('enadmin-ui', sprintf(
            'body.enadmin-ui{--ea-primary:%1$s;--ea-radius:%2$dpx;--ea-primary-rgb:%3$d,%4$d,%5$d;}',
            esc_attr($color),
            absint($s['radius']),
            absint($rgb[0]),
            absint($rgb[1]),
            absint($rgb[2])
        ));
        if (!empty($theme['stylesheet'])) {
            wp_enqueue_style('enadmin-ui-theme-' . sanitize_key(EnAdmin_UI_Settings::get('theme')), esc_url_raw($theme['stylesheet']), array('enadmin-ui'), ENADMIN_UI_VERSION);
        }

        wp_enqueue_script('enadmin-ui', ENADMIN_UI_URL . 'assets/js/admin.js', array(), enadmin_ui_asset_ver('assets/js/admin.js'), array('in_footer' => true, 'strategy' => 'defer'));
        wp_localize_script('enadmin-ui', 'enadmin_ui_vars', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('enadmin_ui_mode'),
            'mode' => EnAdmin_UI_Modes::for_user(),
            'icons' => EnAdmin_UI_Modes::icons(),
        ));
    }

    public static function body_class($classes) {
        if (!self::is_active()) {
            return $classes;
        }
        $s = EnAdmin_UI_Settings::all();
        $light_only = self::is_light_only_screen($classes);
        $extra = array(
            'enadmin-ui',
            'ea-mode-' . ($light_only ? 'light' : EnAdmin_UI_Modes::for_user()),
            'ea-theme-' . sanitize_html_class($s['theme']),
            'ea-rail-' . sanitize_html_class($s['rail']),
            'ea-font-' . sanitize_html_class($s['font']),
        );
        if ($light_only) {
            $extra[] = 'ea-light-only';
        }
        return trim($classes . ' ' . implode(' ', $extra));
    }

    /**
     * Screens built as React apps that have no dark mode of their own (site editor,
     * WooCommerce Home/Analytics, Elementor's panel) always use light mode,
     * otherwise parts of them would become unreadable.
     */
    public static function is_light_only_screen($classes = '') {
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        $light = false;
        if ($screen) {
            $id = (string) $screen->id;
            // The post and page editor follows the color mode (see the "Block editor" styles).
            $light = $id === 'site-editor'
                || $id === 'woocommerce_page_wc-admin'
                || strpos($id, 'elementor') !== false;
        }
        /**
         * Filters whether the current admin screen always uses light mode.
         *
         * @param bool           $light   Whether the screen is light only.
         * @param WP_Screen|null $screen  Current screen.
         */
        return (bool) apply_filters('enadmin_ui_light_only_screen', $light, $screen);
    }

    /**
     * Logo at the top of the icon sidebar: custom logo, Site Icon, or the site initial.
     */
    public static function render_brand() {
        if (!self::is_active()) {
            return;
        }
        $logo = EnAdmin_UI_Settings::get('logo_url');
        if (!$logo) {
            $logo = get_site_icon_url(96);
        }
        $logo_dark = EnAdmin_UI_Settings::get('logo_dark_url');
        $name = get_bloginfo('name', 'display');
        $initial = function_exists('mb_substr') ? mb_substr($name, 0, 1) : substr($name, 0, 1);
        ?>
        <a class="ea-brand" href="<?php echo esc_url(admin_url()); ?>" title="<?php echo esc_attr($name); ?>">
            <?php if ($logo) : ?>
                <img class="ea-brand-logo<?php echo $logo_dark ? ' ea-has-dark' : ''; ?>" src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($name); ?>">
                <?php if ($logo_dark) : ?>
                    <img class="ea-brand-logo-dark" src="<?php echo esc_url($logo_dark); ?>" alt="">
                <?php endif; ?>
            <?php else : ?>
                <span class="ea-brand-initial" aria-hidden="true"><?php echo esc_html(strtoupper($initial)); ?></span>
                <span class="screen-reader-text"><?php echo esc_html($name); ?></span>
            <?php endif; ?>
        </a>
        <?php
    }

    /**
     * WordPress' own admin color schemes would fight with this theme.
     */
    public static function remove_color_scheme_picker() {
        if (self::is_active()) {
            remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');
        }
    }
}
