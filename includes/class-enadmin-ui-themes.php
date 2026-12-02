<?php
/**
 * Theme registry.
 *
 * Every theme shares the same structure (assets/css/admin.css) and changes its look
 * through CSS variables. Other plugins (for example a future add-on) can register
 * more themes with the `enadmin_ui_themes` filter:
 *
 *     add_filter('enadmin_ui_themes', function ($themes) {
 *         $themes['ocean'] = array(
 *             'label'       => 'Ocean',
 *             'description' => 'Blue tones.',
 *             'stylesheet'  => plugins_url('ocean.css', __FILE__), // loaded after admin.css
 *             'primary'     => '#0ea5e9',                          // suggested accent color
 *             'preview'     => plugins_url('ocean.png', __FILE__), // optional, 16:10 image for the picker
 *         );
 *         return $themes;
 *     });
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnAdmin_UI_Themes {

    public static function defaults() {
        return array(
            'modern' => array(
                'label' => 'Modern',
                'description' => '',
                'stylesheet' => '',
                'primary' => '#17c653',
                'preview' => '',
            ),
        );
    }

    public static function all() {
        $themes = apply_filters('enadmin_ui_themes', self::defaults());
        if (!is_array($themes) || !isset($themes['modern'])) {
            return self::defaults();
        }
        foreach ($themes as $key => $theme) {
            $themes[$key] = wp_parse_args((array) $theme, array('label' => $key, 'description' => '', 'stylesheet' => '', 'primary' => '', 'preview' => ''));
        }
        return $themes;
    }

    public static function current() {
        $themes = self::all();
        $key = EnAdmin_UI_Settings::get('theme');
        return isset($themes[$key]) ? $themes[$key] : $themes['modern'];
    }
}
