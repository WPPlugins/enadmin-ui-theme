<?php
/**
 * Light / dark / automatic mode, chosen by each user.
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnAdmin_UI_Modes {

    const META = 'enadmin_ui_mode';

    public static function init() {
        add_action('wp_ajax_enadmin_ui_set_mode', array(__CLASS__, 'ajax_set_mode'));
        add_action('admin_bar_menu', array(__CLASS__, 'admin_bar'), 999);
        add_action('personal_options', array(__CLASS__, 'profile_field'));
        add_action('personal_options_update', array(__CLASS__, 'save_profile'));
        add_action('edit_user_profile_update', array(__CLASS__, 'save_profile'));
    }

    public static function modes() {
        return array('light', 'dark', 'auto');
    }

    public static function labels() {
        return array(
            'light' => __('Light', 'enadmin-ui-theme'),
            'dark' => __('Dark', 'enadmin-ui-theme'),
            'auto' => __('Automatic', 'enadmin-ui-theme'),
        );
    }

    public static function icons() {
        return array('light' => 'bi-sun', 'dark' => 'bi-moon-stars', 'auto' => 'bi-circle-half');
    }

    /**
     * Mode of a user: their own choice, or the site default.
     */
    public static function for_user($user_id = 0) {
        $user_id = $user_id ? $user_id : get_current_user_id();
        $mode = $user_id ? get_user_meta($user_id, self::META, true) : '';
        return in_array($mode, self::modes(), true) ? $mode : EnAdmin_UI_Settings::get('default_mode');
    }

    public static function ajax_set_mode() {
        check_ajax_referer('enadmin_ui_mode', 'nonce');
        if (!is_user_logged_in() || !current_user_can('read')) {
            wp_send_json_error(null, 403);
        }
        $mode = isset($_POST['mode']) ? sanitize_key(wp_unslash($_POST['mode'])) : '';
        if (!in_array($mode, self::modes(), true)) {
            wp_send_json_error(null, 400);
        }
        update_user_meta(get_current_user_id(), self::META, $mode);
        wp_send_json_success(array('mode' => $mode));
    }

    /**
     * Mode switcher in the toolbar (admin screens only).
     */
    public static function admin_bar($bar) {
        if (!is_admin() || !EnAdmin_UI_Skin::is_active()) {
            return;
        }
        $current = self::for_user();
        $labels = self::labels();
        $icons = self::icons();

        $bar->add_node(array(
            'id' => 'enadmin-ui-mode',
            'parent' => 'top-secondary',
            'title' => '<span class="ea-mode-icon bi ' . esc_attr($icons[$current]) . '" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__('Color mode', 'enadmin-ui-theme') . '</span>',
            'href' => '#',
            'meta' => array('class' => 'enadmin-ui-mode-switch', 'title' => __('Color mode', 'enadmin-ui-theme')),
        ));
        foreach (self::modes() as $mode) {
            $bar->add_node(array(
                'id' => 'enadmin-ui-mode-' . $mode,
                'parent' => 'enadmin-ui-mode',
                'title' => '<span class="bi ' . esc_attr($icons[$mode]) . '" aria-hidden="true"></span> ' . esc_html($labels[$mode]),
                'href' => '#',
                'meta' => array('class' => 'enadmin-ui-mode-option' . ($mode === $current ? ' is-current' : ''), 'rel' => $mode),
            ));
        }
    }

    public static function profile_field($user) {
        if (!EnAdmin_UI_Skin::is_active()) {
            return;
        }
        $current = self::for_user($user->ID);
        ?>
        <tr class="enadmin-ui-mode-row">
            <th scope="row"><?php esc_html_e('Admin color mode', 'enadmin-ui-theme'); ?></th>
            <td>
                <fieldset>
                    <legend class="screen-reader-text"><span><?php esc_html_e('Admin color mode', 'enadmin-ui-theme'); ?></span></legend>
                    <?php foreach (self::labels() as $mode => $label) : ?>
                        <label class="enadmin-ui-mode-radio">
                            <input type="radio" name="enadmin_ui_mode" value="<?php echo esc_attr($mode); ?>" <?php checked($current, $mode); ?>>
                            <?php echo esc_html($label); ?>
                        </label>
                    <?php endforeach; ?>
                    <?php wp_nonce_field('enadmin_ui_profile_mode', 'enadmin_ui_profile_nonce'); ?>
                    <p class="description"><?php esc_html_e('Automatic follows the light or dark setting of your device.', 'enadmin-ui-theme'); ?></p>
                </fieldset>
            </td>
        </tr>
        <?php
    }

    public static function save_profile($user_id) {
        if (!current_user_can('edit_user', $user_id)
            || !isset($_POST['enadmin_ui_profile_nonce'], $_POST['enadmin_ui_mode'])
            || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['enadmin_ui_profile_nonce'])), 'enadmin_ui_profile_mode')) {
            return;
        }
        $mode = sanitize_key(wp_unslash($_POST['enadmin_ui_mode']));
        if (in_array($mode, self::modes(), true)) {
            update_user_meta($user_id, self::META, $mode);
        }
    }
}
