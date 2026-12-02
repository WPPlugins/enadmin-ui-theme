<?php
/**
 * Admin customizations: toolbar, menu, dashboard, favicon and footer.
 * They only run while the theme is switched on.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnAdmin_UI_Customize {

    public static function init() {
        add_action('admin_bar_menu', array(__CLASS__, 'toolbar'), 9999);
        add_action('admin_menu', array(__CLASS__, 'menu'), 9999);
        add_action('wp_dashboard_setup', array(__CLASS__, 'dashboard'), 999);
        add_action('admin_head', array(__CLASS__, 'favicon'));
        add_filter('admin_footer_text', array(__CLASS__, 'footer_text'), 20);
        add_filter('update_footer', array(__CLASS__, 'footer_version'), 20);
    }

    public static function bar_items() {
        $items = array(
            'wp-logo' => __('WordPress logo menu', 'enadmin-ui-theme'),
            'site-name' => __('Site name (link to the site)', 'enadmin-ui-theme'),
            'comments' => __('Comments', 'enadmin-ui-theme'),
            'new-content' => __('"New" menu', 'enadmin-ui-theme'),
            'updates' => __('Updates', 'enadmin-ui-theme'),
            'search' => __('Search (⌘K)', 'enadmin-ui-theme'),
        );
        // Items added by other plugins, offered only while the plugin is active.
        if (class_exists('EnSpeed_Settings')) {
            $items['enspeed'] = __('EnSpeed (clear cache)', 'enadmin-ui-theme');
        }
        /**
         * Filters the toolbar items that can be hidden: node ID => label.
         *
         * @param array $items Items.
         */
        return (array) apply_filters('enadmin_ui_bar_items', $items);
    }

    public static function dashboard_widgets() {
        return array(
            'welcome_panel' => __('Welcome panel', 'enadmin-ui-theme'),
            'dashboard_right_now' => __('At a Glance', 'enadmin-ui-theme'),
            'dashboard_activity' => __('Activity', 'enadmin-ui-theme'),
            'dashboard_quick_press' => __('Quick Draft', 'enadmin-ui-theme'),
            'dashboard_primary' => __('WordPress Events and News', 'enadmin-ui-theme'),
            'dashboard_site_health' => __('Site Health Status', 'enadmin-ui-theme'),
        );
    }

    public static function toolbar($bar) {
        if (!is_admin() || !EnAdmin_UI_Skin::is_active()) {
            return;
        }
        foreach ((array) EnAdmin_UI_Settings::get('bar_hide') as $id) {
            $bar->remove_node($id);
            // In the admin, WordPress 6.9+ shows the command palette (⌘K) as its search.
            if ($id === 'search') {
                $bar->remove_node('command-palette');
            }
        }

        $greeting = EnAdmin_UI_Settings::get('greeting');
        $node = $bar->get_node('my-account');
        if ($greeting !== '' && $node) {
            $user = wp_get_current_user();
            $avatar = get_avatar($user->ID, 26);
            $bar->add_node(array(
                'id' => 'my-account',
                'title' => esc_html($greeting) . ' <span class="display-name">' . esc_html($user->display_name) . '</span>' . $avatar,
            ));
        }
    }

    /**
     * Hides menu items for users who cannot manage options (administrators always see everything).
     * This only tidies the menu; it does not change what a user is allowed to do.
     */
    public static function menu() {
        if (!EnAdmin_UI_Skin::is_active() || current_user_can('manage_options')) {
            return;
        }
        foreach ((array) EnAdmin_UI_Settings::get('menu_hide') as $slug) {
            remove_menu_page($slug);
        }
    }

    public static function dashboard() {
        if (!EnAdmin_UI_Skin::is_active()) {
            return;
        }
        foreach ((array) EnAdmin_UI_Settings::get('dash_hide') as $id) {
            if ($id === 'welcome_panel') {
                remove_action('welcome_panel', 'wp_welcome_panel');
                continue;
            }
            foreach (array('normal', 'side', 'column3', 'column4') as $context) {
                remove_meta_box($id, 'dashboard', $context);
            }
        }

        $title = EnAdmin_UI_Settings::get('welcome_title');
        $text = EnAdmin_UI_Settings::get('welcome_text');
        if ($title !== '' || $text !== '') {
            wp_add_dashboard_widget(
                'enadmin_ui_welcome',
                $title !== '' ? esc_html($title) : esc_html__('Welcome', 'enadmin-ui-theme'),
                array(__CLASS__, 'welcome_widget')
            );
            // Show it first.
            global $wp_meta_boxes;
            if (isset($wp_meta_boxes['dashboard']['normal']['core']['enadmin_ui_welcome'])) {
                $widget = $wp_meta_boxes['dashboard']['normal']['core']['enadmin_ui_welcome'];
                unset($wp_meta_boxes['dashboard']['normal']['core']['enadmin_ui_welcome']);
                $wp_meta_boxes['dashboard']['normal']['high']['enadmin_ui_welcome'] = $widget;
            }
        }
    }

    public static function welcome_widget() {
        echo '<div class="ea-welcome-widget">' . wp_kses_post(wpautop(EnAdmin_UI_Settings::get('welcome_text'))) . '</div>';
    }

    public static function favicon() {
        $url = EnAdmin_UI_Settings::get('favicon_url');
        if (EnAdmin_UI_Skin::is_active() && $url) {
            echo '<link rel="icon" href="' . esc_url($url) . '">' . "\n";
        }
    }

    public static function footer_text($text) {
        if (!EnAdmin_UI_Skin::is_active()) {
            return $text;
        }
        $custom = EnAdmin_UI_Settings::get('footer_text');
        return $custom !== '' ? esc_html($custom) : $text;
    }

    public static function footer_version($text) {
        return EnAdmin_UI_Skin::is_active() && EnAdmin_UI_Settings::get('hide_version') ? '' : $text;
    }
}
