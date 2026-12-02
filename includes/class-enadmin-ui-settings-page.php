<?php
/**
 * EnAdmin UI settings panel (its own item in the admin menu).
 */

if (!defined('ABSPATH')) {
    exit;
}

class EnAdmin_UI_Settings_Page {

    const SLUG = 'enadmin-ui-theme';
    const PRO_URL = 'https://dev.xcodevs.com/products/enwebs-pro';

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'menu'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue'));
        add_filter('plugin_action_links_' . plugin_basename(ENADMIN_UI_FILE), array(__CLASS__, 'action_links'));
        add_action('admin_post_enadmin_ui_export', array(__CLASS__, 'export'));
        add_action('admin_post_enadmin_ui_import', array(__CLASS__, 'import'));
        add_action('admin_post_enadmin_ui_reset', array(__CLASS__, 'reset'));
        add_filter('submenu_file', array(__CLASS__, 'submenu_file'), 10, 2);
    }

    /**
     * Highlights the current tab in the menu panel.
     */
    public static function submenu_file($submenu_file, $parent_file) {
        if ($parent_file === self::SLUG) {
            $tab = self::current_tab();
            return $tab === 'appearance' ? self::SLUG : self::SLUG . '&tab=' . $tab;
        }
        return $submenu_file;
    }

    public static function url($tab = '') {
        $args = array('page' => self::SLUG);
        if ($tab) {
            $args['tab'] = $tab;
        }
        return add_query_arg($args, admin_url('admin.php'));
    }

    public static function menu() {
        // No position: WordPress places it at the end of the menu.
        add_menu_page(
            __('EnAdmin UI Theme', 'enadmin-ui-theme'),
            __('EnAdmin UI', 'enadmin-ui-theme'),
            'manage_options',
            self::SLUG,
            array(__CLASS__, 'render'),
            'dashicons-art'
        );
        foreach (self::tabs() as $key => $tab) {
            add_submenu_page(
                self::SLUG,
                $tab['label'],
                $tab['label'] . (isset($tab['badge']) && $tab['badge'] === 'pro' ? ' <svg viewBox="0 0 24 24" width="12" height="12" aria-hidden="true" style="vertical-align:-1px;color:#f5b301"><path fill="currentColor" d="M2.5 7.5l5 4.2L12 4l4.5 7.7 5-4.2-2 11H4.5z M4.6 20h14.8v1.8H4.6z"/></svg>' : ''),
                'manage_options',
                $key === 'appearance' ? self::SLUG : self::SLUG . '&tab=' . $key,
                $key === 'appearance' ? array(__CLASS__, 'render') : '__return_null'
            );
        }
    }

    public static function core_tabs() {
        return array('appearance', 'branding', 'toolbar', 'menu', 'dashboard', 'advanced', 'help', 'pro');
    }

    /**
     * Settings tabs. Add-ons can add their own with the `enadmin_ui_settings_tabs` filter
     * (array key => array('label' => ..., 'icon' => 'bi-...')) and print the content
     * on the `enadmin_ui_render_tab_{key}` action. Their tabs are placed before Help.
     */
    public static function tabs() {
        $core = self::core_tab_list();
        $extra = apply_filters('enadmin_ui_settings_tabs', array());
        $tabs = array();
        foreach ($core as $key => $tab) {
            if ($key === 'help') {
                foreach (self::pro_teasers() as $teaser_key => $teaser) {
                    $tabs[$teaser_key] = $teaser;
                }
            }
            if ($key === 'help' && is_array($extra)) {
                foreach ($extra as $extra_key => $extra_tab) {
                    $extra_key = sanitize_key($extra_key);
                    if ($extra_key !== '' && !isset($core[$extra_key]) && is_array($extra_tab)) {
                        $tabs[$extra_key] = wp_parse_args($extra_tab, array('label' => $extra_key, 'icon' => 'bi-puzzle'));
                    }
                }
            }
            $tabs[$key] = $tab;
        }
        /**
         * Filters whether the "Pro" information tab is shown (an add-on can hide it once installed).
         *
         * @param bool $show Whether to show the tab.
         */
        if (!apply_filters('enadmin_ui_show_pro_tab', true)) {
            unset($tabs['pro']);
        }
        return $tabs;
    }

    private static function core_tab_list() {
        return array(
            'appearance' => array('label' => __('Appearance', 'enadmin-ui-theme'), 'icon' => 'bi-palette'),
            'branding' => array('label' => __('Branding', 'enadmin-ui-theme'), 'icon' => 'bi-badge-tm'),
            'toolbar' => array('label' => __('Toolbar', 'enadmin-ui-theme'), 'icon' => 'bi-window-desktop'),
            'menu' => array('label' => __('Menu', 'enadmin-ui-theme'), 'icon' => 'bi-list-ul'),
            'dashboard' => array('label' => __('Dashboard', 'enadmin-ui-theme'), 'icon' => 'bi-grid-1x2'),
            'advanced' => array('label' => __('Advanced', 'enadmin-ui-theme'), 'icon' => 'bi-sliders'),
            'help' => array('label' => __('Help', 'enadmin-ui-theme'), 'icon' => 'bi-question-circle'),
            'pro' => array('label' => 'Enwebs Suite Pro', 'icon' => 'bi-gem', 'badge' => 'pro'),
        );
    }

    /**
     * Screens of the Enwebs Suite Pro add-on, shown as a preview while it is not installed
     * (the add-on adds the real ones). No Pro feature is included in this plugin.
     */
    public static function pro_teasers() {
        if (defined('ENWEBS_PRO_VERSION')) {
            return array();
        }
        return array(
            'roles' => array('label' => __('Roles', 'enadmin-ui-theme'), 'icon' => 'bi-person-badge', 'badge' => 'pro',
                'title' => __('A different admin for each role', 'enadmin-ui-theme'),
                'points' => array(__('Template, menu and dashboard per role', 'enadmin-ui-theme'), __('Hide menus and notices for clients', 'enadmin-ui-theme'), __('Login redirect per role', 'enadmin-ui-theme'))),
            'tools' => array('label' => __('Tools', 'enadmin-ui-theme'), 'icon' => 'bi-tools', 'badge' => 'pro',
                'title' => __('Admin tools that save you hours', 'enadmin-ui-theme'),
                'points' => array(__('Maintenance and coming soon mode', 'enadmin-ui-theme'), __('Announcement banner and notification center', 'enadmin-ui-theme'), __('Duplicate posts, list columns and idle sign-out', 'enadmin-ui-theme'))),
            'activity' => array('label' => __('Activity', 'enadmin-ui-theme'), 'icon' => 'bi-clock-history', 'badge' => 'pro',
                'title' => __('Know who changed what', 'enadmin-ui-theme'),
                'points' => array(__('Log of logins, posts, plugins and settings', 'enadmin-ui-theme'), __('Filters by user and action', 'enadmin-ui-theme'), __('Automatic cleanup', 'enadmin-ui-theme'))),
        );
    }

    public static function current_tab() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only selects which tab to display.
        $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'appearance';
        return array_key_exists($tab, self::tabs()) ? $tab : 'appearance';
    }

    public static function action_links($links) {
        array_unshift($links, '<a href="' . esc_url(self::url()) . '">' . esc_html__('Settings', 'enadmin-ui-theme') . '</a>');
        $links[] = '<a href="https://docs.xcodevs.com/enadmin-ui-theme" target="_blank" rel="noopener noreferrer">' . esc_html__('Docs', 'enadmin-ui-theme') . '</a>';
        return $links;
    }

    public static function enqueue($hook) {
        if ($hook !== 'toplevel_page_' . self::SLUG) {
            return;
        }
        wp_enqueue_media();
        wp_enqueue_style('enadmin-ui-icons', ENADMIN_UI_URL . 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css', array(), '1.11.3');
        wp_enqueue_style('enadmin-ui-settings', ENADMIN_UI_URL . 'assets/css/settings.css', array('enadmin-ui-icons'), enadmin_ui_asset_ver('assets/css/settings.css'));
        wp_enqueue_script('enadmin-ui-settings', ENADMIN_UI_URL . 'assets/js/settings.js', array('jquery'), enadmin_ui_asset_ver('assets/js/settings.js'), true);
        wp_localize_script('enadmin-ui-settings', 'enadmin_ui_settings_vars', array(
            'chooseImage' => __('Choose image', 'enadmin-ui-theme'),
            'useImage' => __('Use this image', 'enadmin-ui-theme'),
            'confirmReset' => __('Reset every EnAdmin UI setting to its default value?', 'enadmin-ui-theme'),
        ));
        /**
         * Fires after the settings screen assets are enqueued (for add-on tabs).
         *
         * @param string $tab Current tab.
         */
        do_action('enadmin_ui_settings_enqueue', self::current_tab());
    }

    public static function name($key) {
        return EnAdmin_UI_Settings::OPTION . '[' . $key . ']';
    }

    public static function presets() {
        return array('#17c653', '#1b84ff', '#7239ea', '#f6c000', '#f8285a', '#0ea5e9', '#14b8a6', '#111827');
    }

    /* ------------------------------------------------------------------ Tools */

    private static function check_tool($action) {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You are not allowed to do this.', 'enadmin-ui-theme'), 403);
        }
        check_admin_referer($action);
    }

    private static function back($notice) {
        wp_safe_redirect(add_query_arg('ea-notice', $notice, self::url('advanced')));
        exit;
    }

    public static function export() {
        self::check_tool('enadmin_ui_export');
        nocache_headers();
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename=enadmin-ui-settings.json');
        // <, >, & and % are written as \u escapes (still valid JSON), so the file goes through
        // sanitize_textarea_field() on import without losing HTML or percent signs.
        $json = (string) wp_json_encode(array('plugin' => 'enadmin-ui-theme', 'version' => ENADMIN_UI_VERSION, 'settings' => EnAdmin_UI_Settings::raw()), JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP);
        $out = fopen('php://output', 'wb'); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- streams a download, not a file on disk.
        fwrite($out, str_replace('%', '\u0025', $json)); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- streams a download.
        fclose($out); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- streams a download.
        exit;
    }

    public static function import() {
        self::check_tool('enadmin_ui_import');
        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'enadmin_ui_import')) {
            self::back('import-error');
        }
        $raw = isset($_POST['enadmin_ui_import']) ? trim(sanitize_textarea_field(wp_unslash($_POST['enadmin_ui_import']))) : '';
        $data = json_decode($raw, true);
        if (!is_array($data) || !isset($data['settings']) || !is_array($data['settings'])) {
            self::back('import-error');
        }
        $clean = EnAdmin_UI_Settings::sanitize($data['settings']);
        update_option(EnAdmin_UI_Settings::OPTION, $clean);
        self::back('imported');
    }

    public static function reset() {
        self::check_tool('enadmin_ui_reset');
        delete_option(EnAdmin_UI_Settings::OPTION);
        self::back('reset');
    }

    /* ------------------------------------------------------------------ Page */

    public static function render() {
        if (!current_user_can('manage_options')) {
            return;
        }
        $s = EnAdmin_UI_Settings::raw();
        $tab = self::current_tab();
        $tabs = self::tabs();
        ?>
        <div class="wrap ea-settings ea-tab-<?php echo esc_attr($tab); ?>">
            <div class="ea-page-head">
                <div>
                    <h1><?php esc_html_e('EnAdmin UI Theme', 'enadmin-ui-theme'); ?></h1>
                    <p class="ea-subtitle"><?php esc_html_e('Customize the look of the WordPress admin. Appearance changes preview instantly on this screen.', 'enadmin-ui-theme'); ?></p>
                </div>
            </div>

            <nav class="ea-tabs" aria-label="<?php esc_attr_e('Settings sections', 'enadmin-ui-theme'); ?>">
                <?php foreach ($tabs as $key => $t) : ?>
                    <a href="<?php echo esc_url(self::url($key === 'appearance' ? '' : $key)); ?>" class="ea-tab<?php echo $key === $tab ? ' is-active' : ''; ?><?php echo !empty($t['badge']) ? ' has-badge-' . esc_attr(sanitize_html_class($t['badge'])) : ''; ?>"<?php echo $key === $tab ? ' aria-current="page"' : ''; ?>>
                        <i class="bi <?php echo esc_attr($t['icon']); ?>" aria-hidden="true"></i><?php echo esc_html($t['label']); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <?php
            settings_errors();
            self::tool_notice();
            ?>

            <?php if (isset(self::pro_teasers()[$tab])) : ?>
                <?php self::tab_pro_teaser(self::pro_teasers()[$tab]); ?>
            <?php elseif (!in_array($tab, self::core_tabs(), true)) : ?>
                <?php do_action('enadmin_ui_render_tab_' . $tab); ?>
            <?php elseif ($tab === 'help') : ?>
                <?php self::tab_help(); ?>
            <?php elseif ($tab === 'pro') : ?>
                <?php self::tab_pro(); ?>
            <?php elseif ($tab !== 'advanced' || has_action('enadmin_ui_tab_fields_advanced')) : ?>
                <form method="post" action="options.php" id="ea-settings-form">
                    <?php settings_fields('enadmin_ui'); ?>
                    <input type="hidden" name="<?php echo esc_attr(self::name('_tab')); ?>" value="<?php echo esc_attr($tab); ?>">
                    <?php call_user_func(array(__CLASS__, 'tab_' . $tab), $s); ?>
                    <?php
                    /**
                     * Prints extra fields at the end of a settings tab (inside the form).
                     * Fields must be registered with the `enadmin_ui_settings_schema` filter.
                     *
                     * @param array $s Saved settings.
                     */
                    do_action('enadmin_ui_tab_fields_' . $tab, $s);
                    ?>
                    <div class="ea-savebar">
                        <?php submit_button(__('Save changes', 'enadmin-ui-theme'), 'primary', 'submit', false); ?>
                    </div>
                </form>
            <?php endif; ?>

            <?php if ($tab === 'advanced') : ?>
                <?php self::tools(); ?>
            <?php endif; ?>
        </div>
        <?php
    }

    private static function tool_notice() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
        $notice = isset($_GET['ea-notice']) ? sanitize_key(wp_unslash($_GET['ea-notice'])) : '';
        $messages = array(
            'imported' => array('success', __('Settings imported.', 'enadmin-ui-theme')),
            'import-error' => array('error', __('The file is not a valid EnAdmin UI export.', 'enadmin-ui-theme')),
            'reset' => array('success', __('All settings were reset to their default values.', 'enadmin-ui-theme')),
        );
        if (isset($messages[$notice])) {
            printf('<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>', esc_attr($messages[$notice][0]), esc_html($messages[$notice][1]));
        }
    }

    /* ------------------------------------------------------------------ Field helpers */

    public static function box_open($title, $icon, $class = '', $badge = '') {
        echo '<section class="ea-box ' . esc_attr($class) . '"><div class="ea-box-head"><h2><i class="bi ' . esc_attr($icon) . '" aria-hidden="true"></i> ' . esc_html($title);
        if ($badge !== '') {
            echo ' <span class="ea-badge ea-badge-' . esc_attr(sanitize_html_class($badge)) . '">' . esc_html(ucfirst($badge)) . '</span>';
        }
        echo '</h2></div><div class="ea-box-body">';
    }

    public static function box_close() {
        echo '</div></section>';
    }

    public static function description($text) {
        echo '<p class="description">' . esc_html($text) . '</p>';
    }

    public static function image_field($key, $label, $help, $value) {
        ?>
        <div class="ea-field">
            <label for="ea-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <div class="ea-media">
                <span class="ea-media-thumb" style="<?php echo $value ? 'background-image:url(' . esc_url($value) . ')' : ''; ?>"></span>
                <input type="url" id="ea-<?php echo esc_attr($key); ?>" name="<?php echo esc_attr(self::name($key)); ?>" value="<?php echo esc_attr($value); ?>" placeholder="https://">
                <button type="button" class="button ea-media-pick"><?php esc_html_e('Choose', 'enadmin-ui-theme'); ?></button>
                <button type="button" class="button ea-media-clear"><?php esc_html_e('Remove', 'enadmin-ui-theme'); ?></button>
            </div>
            <?php self::description($help); ?>
        </div>
        <?php
    }

    public static function checks($key, $options, $selected) {
        echo '<div class="ea-checks">';
        foreach ($options as $value => $label) {
            printf(
                '<label class="ea-check"><input type="checkbox" name="%1$s[]" value="%2$s" %3$s><span>%4$s</span></label>',
                esc_attr(self::name($key)),
                esc_attr($value),
                checked(in_array((string) $value, (array) $selected, true), true, false),
                esc_html($label)
            );
        }
        echo '</div>';
    }

    /* ------------------------------------------------------------------ Tabs */

    private static function tab_appearance($s) {
        ?>
        <section class="ea-box ea-status<?php echo $s['enabled'] ? ' is-on' : ''; ?>">
            <div class="ea-box-body ea-status-row">
                <div>
                    <h2><?php esc_html_e('Admin theme', 'enadmin-ui-theme'); ?></h2>
                    <p><?php esc_html_e('Applies the theme and every customization to the admin for all users. Each user can choose light, dark or automatic mode from the toolbar or their profile.', 'enadmin-ui-theme'); ?></p>
                </div>
                <label class="ea-switch">
                    <input type="checkbox" id="ea-enabled" name="<?php echo esc_attr(self::name('enabled')); ?>" value="1" <?php checked($s['enabled']); ?>>
                    <span class="ea-switch-ui" aria-hidden="true"></span>
                    <span class="screen-reader-text"><?php esc_html_e('Enable the admin theme', 'enadmin-ui-theme'); ?></span>
                </label>
            </div>
        </section>

        <?php self::template_picker($s); ?>

        <div class="ea-grid">
            <?php self::box_open(__('Accent color', 'enadmin-ui-theme'), 'bi-palette'); ?>
                <div class="ea-swatches" role="radiogroup" aria-label="<?php esc_attr_e('Preset colors', 'enadmin-ui-theme'); ?>">
                    <?php foreach (self::presets() as $color) : ?>
                        <button type="button" class="ea-swatch<?php echo strtolower($s['primary_color']) === $color ? ' is-active' : ''; ?>" data-color="<?php echo esc_attr($color); ?>" style="--c:<?php echo esc_attr($color); ?>" aria-label="<?php echo esc_attr($color); ?>"></button>
                    <?php endforeach; ?>
                    <label class="ea-swatch-custom" title="<?php esc_attr_e('Custom color', 'enadmin-ui-theme'); ?>">
                        <input type="color" id="ea-primary" name="<?php echo esc_attr(self::name('primary_color')); ?>" value="<?php echo esc_attr($s['primary_color']); ?>">
                    </label>
                </div>
                <?php self::description(__('Used for buttons, links, the active menu item and highlights.', 'enadmin-ui-theme')); ?>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Icon sidebar', 'enadmin-ui-theme'), 'bi-layout-sidebar'); ?>
                <div class="ea-choices">
                    <?php
                    $rails = array(
                        'dark' => __('Dark', 'enadmin-ui-theme'),
                        'light' => __('Light', 'enadmin-ui-theme'),
                        'brand' => __('Accent color', 'enadmin-ui-theme'),
                    );
                    foreach ($rails as $key => $label) :
                        ?>
                        <label class="ea-choice">
                            <input type="radio" name="<?php echo esc_attr(self::name('rail')); ?>" value="<?php echo esc_attr($key); ?>" <?php checked($s['rail'], $key); ?>>
                            <span class="ea-choice-ui"><span class="ea-mini ea-mini-<?php echo esc_attr($key); ?>" aria-hidden="true"><i></i><b></b></span><?php echo esc_html($label); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Typography and shape', 'enadmin-ui-theme'), 'bi-fonts'); ?>
                <div class="ea-field">
                    <label for="ea-font"><?php esc_html_e('Font', 'enadmin-ui-theme'); ?></label>
                    <select id="ea-font" name="<?php echo esc_attr(self::name('font')); ?>">
                        <?php
                        $fonts = apply_filters('enadmin_ui_font_labels', array(
                            'inter' => __('Inter (included with the plugin)', 'enadmin-ui-theme'),
                            'system' => __('System font', 'enadmin-ui-theme'),
                        ));
                        foreach ($fonts as $font_key => $font_label) :
                            if (!in_array($font_key, EnAdmin_UI_Settings::font_keys(), true)) {
                                continue;
                            }
                            ?>
                            <option value="<?php echo esc_attr($font_key); ?>" <?php selected($s['font'], $font_key); ?>><?php echo esc_html($font_label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ea-field">
                    <label for="ea-radius"><?php esc_html_e('Rounded corners', 'enadmin-ui-theme'); ?> <output id="ea-radius-out"><?php echo esc_html($s['radius']); ?> px</output></label>
                    <input type="range" id="ea-radius" min="0" max="24" name="<?php echo esc_attr(self::name('radius')); ?>" value="<?php echo esc_attr($s['radius']); ?>">
                </div>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Default color mode', 'enadmin-ui-theme'), 'bi-circle-half'); ?>
                <div class="ea-choices">
                    <?php foreach (EnAdmin_UI_Modes::labels() as $mode => $label) : ?>
                        <label class="ea-choice">
                            <input type="radio" name="<?php echo esc_attr(self::name('default_mode')); ?>" value="<?php echo esc_attr($mode); ?>" <?php checked($s['default_mode'], $mode); ?>>
                            <span class="ea-choice-ui"><i class="bi <?php echo esc_attr(EnAdmin_UI_Modes::icons()[$mode]); ?>"></i><?php echo esc_html($label); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php self::description(__('For users who have not chosen a mode yet. Your own mode is in the toolbar (top right) and in your profile.', 'enadmin-ui-theme')); ?>
            <?php self::box_close(); ?>
        </div>
        <?php
    }

    /**
     * Templates available in Enwebs Suite Pro (shown as previews only; their code ships with the Pro add-on).
     * Once the add-on registers a template with the same key, it becomes selectable here.
     */
    public static function pro_url() {
        /**
         * Filters where the Pro buttons and locked templates link to.
         *
         * @param string $url Store URL.
         */
        return (string) apply_filters('enadmin_ui_pro_url', self::PRO_URL);
    }

    public static function pro_templates() {
        /**
         * Filters the Pro template previews. An add-on can set 'soon' => true on templates it
         * has not shipped yet, or remove entries.
         *
         * @param array $templates key => array('label', 'description', 'soon').
         */
        return (array) apply_filters('enadmin_ui_pro_templates', self::pro_template_list());
    }

    private static function pro_template_list() {
        return array(
            'horizon' => array('label' => 'Horizon', 'description' => __('Horizontal top menu, full-width content.', 'enadmin-ui-theme')),
            'glass' => array('label' => 'Glass', 'description' => __('Floating frosted-glass sidebar over a soft gradient.', 'enadmin-ui-theme')),
            'minimal' => array('label' => 'Minimal', 'description' => __('Clean monochrome look with thin lines.', 'enadmin-ui-theme')),
            'corporate' => array('label' => 'Corporate', 'description' => __('Wide sidebar with labels, ideal for teams and clients.', 'enadmin-ui-theme')),
            'neon' => array('label' => 'Neon', 'description' => __('Deep dark interface with vivid glowing accents.', 'enadmin-ui-theme')),
            'compact' => array('label' => 'Compact', 'description' => __('Dense layout that shows more data on screen.', 'enadmin-ui-theme')),
            'soft' => array('label' => 'Soft', 'description' => __('Pastel colors and extra rounded shapes.', 'enadmin-ui-theme')),
            'studio' => array('label' => 'Studio', 'description' => __('Split sidebar with big icons, made for creators.', 'enadmin-ui-theme')),
        );
    }

    /**
     * HTML allowed in a template thumbnail.
     */
    public static function shot_html() {
        $attrs = array('class' => true, 'style' => true, 'aria-hidden' => true);
        return array('span' => $attrs, 'i' => $attrs, 'b' => $attrs);
    }

    public static function template_shot($key, $preview = '') {
        if ($preview) {
            return '<span class="ea-tpl-shot ea-tpl-image" style="background-image:url(' . esc_url($preview) . ')"></span>';
        }
        return '<span class="ea-tpl-shot ea-tpl-' . esc_attr($key) . '" aria-hidden="true"><i class="r"></i><i class="p"></i><span class="m"><b class="t"></b><span class="c"></span><span class="c"></span><span class="c w"></span></span></span>';
    }

    private static function template_picker($s) {
        $themes = EnAdmin_UI_Themes::all();
        $locked = array_diff_key(self::pro_templates(), $themes);
        self::box_open(__('Template', 'enadmin-ui-theme'), 'bi-grid-1x2');
        ?>
        <div class="ea-templates" role="radiogroup" aria-label="<?php esc_attr_e('Template', 'enadmin-ui-theme'); ?>">
            <?php foreach ($themes as $key => $theme) : ?>
                <label class="ea-template<?php echo !empty($theme['badge']) ? ' has-badge-' . esc_attr(sanitize_html_class($theme['badge'])) : ''; ?>">
                    <input type="radio" name="<?php echo esc_attr(self::name('theme')); ?>" value="<?php echo esc_attr($key); ?>" <?php checked($s['theme'], $key); ?>>
                    <span class="ea-template-ui">
                        <?php echo wp_kses(self::template_shot($key, $theme['preview']), self::shot_html()); ?>
                        <span class="ea-template-name"><?php echo esc_html($theme['label']); ?><i class="bi bi-check-circle-fill" aria-hidden="true"></i></span>
                        <?php if ($theme['description'] !== '' || $key === 'modern') : ?>
                            <span class="ea-template-desc"><?php echo esc_html($key === 'modern' && $theme['description'] === '' ? __('Icon sidebar with section panel. Included for free.', 'enadmin-ui-theme') : $theme['description']); ?></span>
                        <?php endif; ?>
                    </span>
                </label>
            <?php endforeach; ?>
            <?php foreach ($locked as $key => $tpl) : ?>
                <?php if (!empty($tpl['soon'])) : ?>
                <span class="ea-template is-locked is-soon">
                    <span class="ea-template-ui">
                        <?php echo wp_kses(self::template_shot($key), self::shot_html()); ?>
                        <span class="ea-pro-badge ea-soon-badge"><i class="bi bi-hourglass-split" aria-hidden="true"></i> <?php esc_html_e('Coming soon', 'enadmin-ui-theme'); ?></span>
                        <span class="ea-template-name"><?php echo esc_html($tpl['label']); ?></span>
                        <span class="ea-template-desc"><?php echo esc_html($tpl['description']); ?></span>
                    </span>
                </span>
                    <?php continue; ?>
                <?php endif; ?>
                <a class="ea-template is-locked" href="<?php echo esc_url(self::pro_url()); ?>"<?php echo strpos(self::pro_url(), admin_url()) === 0 ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>>
                    <span class="ea-template-ui">
                        <?php echo wp_kses(self::template_shot($key), self::shot_html()); ?>
                        <span class="ea-pro-badge"><i class="bi bi-gem" aria-hidden="true"></i> Pro</span>
                        <span class="ea-template-name"><?php echo esc_html($tpl['label']); ?></span>
                        <span class="ea-template-desc"><?php echo esc_html($tpl['description']); ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if (array_filter($locked, function ($tpl) { return empty($tpl['soon']); })) : ?>
            <p class="description"><?php esc_html_e('Templates marked Pro are included in Enwebs Suite Pro.', 'enadmin-ui-theme'); ?> <a href="<?php echo esc_url(self::url('pro')); ?>"><?php esc_html_e('See what Pro includes', 'enadmin-ui-theme'); ?></a></p>
        <?php endif; ?>
        <?php
        self::box_close();
    }

    private static function tab_branding($s) {
        ?>
        <div class="ea-grid">
            <?php self::box_open(__('Logo', 'enadmin-ui-theme'), 'bi-image', 'ea-span-2'); ?>
                <div class="ea-grid-inner">
                    <?php
                    self::image_field('logo_url', __('Logo', 'enadmin-ui-theme'), __('Shown at the top of the icon sidebar. Square image, at least 96 × 96 px. Without a logo the Site Icon is used, or the first letter of the site name.', 'enadmin-ui-theme'), $s['logo_url']);
                    self::image_field('logo_dark_url', __('Logo for dark mode (optional)', 'enadmin-ui-theme'), __('Used instead of the logo while dark mode is on.', 'enadmin-ui-theme'), $s['logo_dark_url']);
                    ?>
                </div>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Browser tab icon', 'enadmin-ui-theme'), 'bi-window'); ?>
                <?php self::image_field('favicon_url', __('Admin favicon', 'enadmin-ui-theme'), __('Icon shown in the browser tab on admin screens. Leave empty to use the Site Icon.', 'enadmin-ui-theme'), $s['favicon_url']); ?>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Footer', 'enadmin-ui-theme'), 'bi-layout-text-window-reverse'); ?>
                <div class="ea-field">
                    <label for="ea-footer"><?php esc_html_e('Footer text', 'enadmin-ui-theme'); ?></label>
                    <input type="text" id="ea-footer" name="<?php echo esc_attr(self::name('footer_text')); ?>" value="<?php echo esc_attr($s['footer_text']); ?>" placeholder="<?php esc_attr_e('e.g. Managed by My Agency', 'enadmin-ui-theme'); ?>">
                    <?php self::description(__('Replaces "Thank you for creating with WordPress" at the bottom of every admin screen.', 'enadmin-ui-theme')); ?>
                </div>
                <label class="ea-check">
                    <input type="checkbox" name="<?php echo esc_attr(self::name('hide_version')); ?>" value="1" <?php checked($s['hide_version']); ?>>
                    <span><?php esc_html_e('Hide the WordPress version number', 'enadmin-ui-theme'); ?></span>
                </label>
            <?php self::box_close(); ?>
        </div>
        <?php
    }

    private static function tab_toolbar($s) {
        ?>
        <div class="ea-grid">
            <?php self::box_open(__('Hide toolbar items', 'enadmin-ui-theme'), 'bi-eye-slash'); ?>
                <?php self::checks('bar_hide', EnAdmin_UI_Customize::bar_items(), $s['bar_hide']); ?>
                <?php self::description(__('Applies to every user on admin screens.', 'enadmin-ui-theme')); ?>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Greeting', 'enadmin-ui-theme'), 'bi-chat-left-text'); ?>
                <div class="ea-field">
                    <label for="ea-greeting"><?php esc_html_e('Greeting before the user name', 'enadmin-ui-theme'); ?></label>
                    <input type="text" id="ea-greeting" name="<?php echo esc_attr(self::name('greeting')); ?>" value="<?php echo esc_attr($s['greeting']); ?>" placeholder="<?php esc_attr_e('e.g. Welcome back,', 'enadmin-ui-theme'); ?>">
                    <?php self::description(__('Replaces "Howdy," at the top right. Leave empty to keep the default.', 'enadmin-ui-theme')); ?>
                </div>
            <?php self::box_close(); ?>
        </div>
        <?php
    }

    private static function tab_menu($s) {
        global $menu;
        $items = array();
        foreach ((array) $menu as $item) {
            if (empty($item[0]) || empty($item[2]) || $item[2] === self::SLUG || strpos((string) $item[4], 'wp-menu-separator') !== false) {
                continue;
            }
            $label = trim(wp_strip_all_tags(preg_replace('#<span.*$#s', '', $item[0])));
            if ($label !== '') {
                $items[$item[2]] = $label;
            }
        }
        // Keep hidden items listed even if another plugin removed them from the menu.
        foreach ((array) $s['menu_hide'] as $slug) {
            if (!isset($items[$slug])) {
                $items[$slug] = $slug;
            }
        }
        self::box_open(__('Hide menu items for non-administrators', 'enadmin-ui-theme'), 'bi-list-check');
        self::description(__('Checked items are hidden from the menu for users who cannot manage options (editors, authors, shop managers…). Administrators always see the full menu. This only tidies the menu: it does not change what a user is allowed to do.', 'enadmin-ui-theme'));
        echo '<div class="ea-checks ea-checks-cols">';
        foreach ($items as $slug => $label) {
            printf(
                '<label class="ea-check"><input type="checkbox" name="%1$s[]" value="%2$s" %3$s><span>%4$s</span></label>',
                esc_attr(self::name('menu_hide')),
                esc_attr($slug),
                checked(in_array((string) $slug, (array) $s['menu_hide'], true), true, false),
                esc_html($label)
            );
        }
        echo '</div>';
        self::box_close();
    }

    private static function tab_dashboard($s) {
        ?>
        <div class="ea-grid">
            <?php self::box_open(__('Hide dashboard widgets', 'enadmin-ui-theme'), 'bi-eye-slash'); ?>
                <?php self::checks('dash_hide', EnAdmin_UI_Customize::dashboard_widgets(), $s['dash_hide']); ?>
                <?php self::description(__('Hidden for every user.', 'enadmin-ui-theme')); ?>
            <?php self::box_close(); ?>

            <?php self::box_open(__('Custom welcome widget', 'enadmin-ui-theme'), 'bi-megaphone'); ?>
                <div class="ea-field">
                    <label for="ea-welcome-title"><?php esc_html_e('Title', 'enadmin-ui-theme'); ?></label>
                    <input type="text" id="ea-welcome-title" name="<?php echo esc_attr(self::name('welcome_title')); ?>" value="<?php echo esc_attr($s['welcome_title']); ?>" placeholder="<?php esc_attr_e('e.g. Welcome to your site', 'enadmin-ui-theme'); ?>">
                </div>
                <div class="ea-field">
                    <label for="ea-welcome-text"><?php esc_html_e('Content', 'enadmin-ui-theme'); ?></label>
                    <textarea id="ea-welcome-text" rows="6" name="<?php echo esc_attr(self::name('welcome_text')); ?>"><?php echo esc_textarea($s['welcome_text']); ?></textarea>
                    <?php self::description(__('Shown first on the dashboard for every user. Basic HTML (links, bold, lists) is allowed. Leave both fields empty to turn it off.', 'enadmin-ui-theme')); ?>
                </div>
            <?php self::box_close(); ?>
        </div>
        <?php
    }

    /**
     * The Advanced tab only has tools (export, import, reset); add-ons can add fields with
     * the enadmin_ui_tab_fields_advanced action.
     */
    private static function tab_advanced($s) {
    }

    private static function tab_help() {
        $links = array(
            'developer' => 'https://enwebs.net',
            'plugin' => 'https://enwebs.net/free-tools/enadmin-ui-theme',
            'support' => 'https://dev.xcodevs.com',
        );
        ?>
        <div class="ea-help">
            <div class="ea-help-main">
                <?php self::box_open(__('Getting started', 'enadmin-ui-theme'), 'bi-rocket-takeoff'); ?>
                    <ol>
                        <li><?php esc_html_e('Appearance: choose your accent color, the style of the icon sidebar, the font and the rounded corners. Changes preview instantly; click Save changes.', 'enadmin-ui-theme'); ?></li>
                        <li><?php esc_html_e('Branding: upload your logo (and an optional version for dark mode), the browser tab icon and the footer text.', 'enadmin-ui-theme'); ?></li>
                        <li><?php esc_html_e('Toolbar, Menu and Dashboard: hide what your team or clients do not need and add your own welcome message.', 'enadmin-ui-theme'); ?></li>
                        <li><?php esc_html_e('Each user picks light, dark or automatic mode with the icon at the top right of the toolbar, or in their profile.', 'enadmin-ui-theme'); ?></li>
                    </ol>
                <?php self::box_close(); ?>

                <?php self::box_open(__('Navigation', 'enadmin-ui-theme'), 'bi-layout-sidebar'); ?>
                    <p><?php esc_html_e('The icon sidebar shows every menu item. The section you are working in opens its submenu in the panel next to the icons; for other sections, move the mouse over the icon to see their submenu. On small screens the panel opens on hover too, and on phones WordPress\' own menu button is used.', 'enadmin-ui-theme'); ?></p>
                <?php self::box_close(); ?>

                <?php self::box_open(__('Color modes', 'enadmin-ui-theme'), 'bi-circle-half'); ?>
                    <ul>
                        <li><strong><?php esc_html_e('Light', 'enadmin-ui-theme'); ?>:</strong> <?php esc_html_e('always light.', 'enadmin-ui-theme'); ?></li>
                        <li><strong><?php esc_html_e('Dark', 'enadmin-ui-theme'); ?>:</strong> <?php esc_html_e('always dark.', 'enadmin-ui-theme'); ?></li>
                        <li><strong><?php esc_html_e('Automatic', 'enadmin-ui-theme'); ?>:</strong> <?php esc_html_e('follows the light or dark setting of the device, and changes by itself when the device changes.', 'enadmin-ui-theme'); ?></li>
                    </ul>
                    <p><?php esc_html_e('Some screens are built as apps without a dark mode of their own (block editor, site editor, WooCommerce Home and Analytics, Elementor\'s panel). They always stay light so nothing becomes unreadable; the toolbar and menu keep working as usual.', 'enadmin-ui-theme'); ?></p>
                <?php self::box_close(); ?>

                <?php self::box_open(__('Compatibility', 'enadmin-ui-theme'), 'bi-puzzle'); ?>
                    <p><?php esc_html_e('EnAdmin UI Theme only changes how the admin looks: it does not replace WordPress screens, so every plugin keeps working. It has been tested with WooCommerce and Elementor. If a screen of another plugin does not look right, you can fix it from Advanced › Custom CSS or contact support.', 'enadmin-ui-theme'); ?></p>
                <?php self::box_close(); ?>

                <?php self::box_open(__('Troubleshooting', 'enadmin-ui-theme'), 'bi-life-preserver'); ?>
                    <h3><?php esc_html_e('I want to go back to the default WordPress look', 'enadmin-ui-theme'); ?></h3>
                    <p><?php esc_html_e('Turn off the switch in Appearance and save, or deactivate the plugin. Your settings are kept.', 'enadmin-ui-theme'); ?></p>
                    <h3><?php esc_html_e('Something looks broken and I cannot reach the settings', 'enadmin-ui-theme'); ?></h3>
                    <p><?php esc_html_e('Add this line to wp-config.php, above "That\'s all, stop editing!". It switches the theme off without deleting anything:', 'enadmin-ui-theme'); ?> <code>define( 'ENADMIN_UI_DISABLE', true );</code></p>
                    <h3><?php esc_html_e('A menu item disappeared', 'enadmin-ui-theme'); ?></h3>
                    <p><?php esc_html_e('Check Menu: the items you checked there are hidden for users who are not administrators. Administrators always see the full menu.', 'enadmin-ui-theme'); ?></p>
                    <h3><?php esc_html_e('I changed something and nothing happened', 'enadmin-ui-theme'); ?></h3>
                    <p><?php esc_html_e('Reload the page with Ctrl+F5 (Cmd+Shift+R on Mac). If you use a cache or optimization plugin, clear its cache.', 'enadmin-ui-theme'); ?></p>
                <?php self::box_close(); ?>
            </div>

            <aside class="ea-help-side">
                <section class="ea-box ea-about">
                    <div class="ea-box-body">
                        <div class="ea-about-head">
                            <span class="ea-about-logo" aria-hidden="true"><i class="bi bi-palette"></i></span>
                            <div>
                                <h2><?php esc_html_e('EnAdmin UI Theme', 'enadmin-ui-theme'); ?></h2>
                                <p>
                                    <?php
                                    /* translators: %s: plugin version number. */
                                    echo esc_html(sprintf(__('Version %s', 'enadmin-ui-theme'), ENADMIN_UI_VERSION));
                                    ?>
                                </p>
                            </div>
                        </div>
                        <ul class="ea-about-list">
                            <li><i class="bi bi-code-slash" aria-hidden="true"></i><span><?php esc_html_e('Developed by', 'enadmin-ui-theme'); ?> <a href="<?php echo esc_url($links['developer']); ?>" target="_blank" rel="noopener noreferrer">Enwebs Estudios</a></span></li>
                            <li><i class="bi bi-globe" aria-hidden="true"></i><a href="<?php echo esc_url($links['developer']); ?>" target="_blank" rel="noopener noreferrer">enwebs.net</a></li>
                            <li><i class="bi bi-box-seam" aria-hidden="true"></i><a href="<?php echo esc_url($links['plugin']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Plugin page', 'enadmin-ui-theme'); ?></a></li>
                        </ul>
                    </div>
                </section>

                <section class="ea-box ea-support">
                    <div class="ea-box-body">
                        <h2><i class="bi bi-book" aria-hidden="true"></i> <?php esc_html_e('Full documentation', 'enadmin-ui-theme'); ?></h2>
                        <p><?php esc_html_e('Step-by-step guides for every feature, with examples, on our documentation site.', 'enadmin-ui-theme'); ?></p>
                        <a class="button button-primary" href="https://docs.xcodevs.com/enadmin-ui-theme" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Open the documentation', 'enadmin-ui-theme'); ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </section>

                <section class="ea-box ea-support">
                    <div class="ea-box-body">
                        <h2><i class="bi bi-headset" aria-hidden="true"></i> <?php esc_html_e('Need help?', 'enadmin-ui-theme'); ?></h2>
                        <p><?php esc_html_e('Questions, problems or ideas for new features: our support team is here to help.', 'enadmin-ui-theme'); ?></p>
                        <a class="button button-primary" href="<?php echo esc_url($links['support']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get support', 'enadmin-ui-theme'); ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                        <p class="description">dev.xcodevs.com</p>
                    </div>
                </section>

                <section class="ea-box ea-rate">
                    <div class="ea-box-body">
                        <h2><i class="bi bi-star" aria-hidden="true"></i> <?php esc_html_e('Enjoying the plugin?', 'enadmin-ui-theme'); ?></h2>
                        <p><?php esc_html_e('A review on WordPress.org helps other people find it.', 'enadmin-ui-theme'); ?></p>
                        <a class="button" href="<?php echo esc_url('https://wordpress.org/support/plugin/enadmin-ui-theme/reviews/#new-post'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Leave a review', 'enadmin-ui-theme'); ?></a>
                    </div>
                </section>
            </aside>
        </div>
        <?php
    }

    /**
     * What Enwebs Suite Pro adds to this plugin. Information only: none of these features ship with this plugin.
     */
    public static function pro_features() {
        return array(
            array('bi-grid-1x2', __('8+ premium templates', 'enadmin-ui-theme'), __('Complete layouts, not just colors: top menu, glass, corporate, neon, compact and more. New templates with every update.', 'enadmin-ui-theme')),
            array('bi-bell', __('Notification center', 'enadmin-ui-theme'), __('Plugin notices and nag banners move into a bell in the toolbar. A clean dashboard, and nothing important gets lost.', 'enadmin-ui-theme')),
            array('bi-list-nested', __('Menu editor', 'enadmin-ui-theme'), __('Drag and drop to reorder, rename items, change icons and create your own links. Different menus per user role.', 'enadmin-ui-theme')),
            array('bi-person-badge', __('Role profiles', 'enadmin-ui-theme'), __('A simple admin for clients and a full one for you: template, menu, toolbar and dashboard per role.', 'enadmin-ui-theme')),
            array('bi-speedometer2', __('Dashboard builder', 'enadmin-ui-theme'), __('Widgets with KPIs, WooCommerce sales charts, quick links, notes, videos and contact cards for your clients.', 'enadmin-ui-theme')),
            array('bi-incognito', __('Full white label', 'enadmin-ui-theme'), __('Hide every WordPress and EnAdmin reference, rename the plugin, custom admin page titles and help tabs.', 'enadmin-ui-theme')),
            array('bi-box-arrow-in-right', __('Matching login page', 'enadmin-ui-theme'), __('The login screen uses your template, logo and colors automatically.', 'enadmin-ui-theme')),
            array('bi-moon-stars', __('Smart dark mode', 'enadmin-ui-theme'), __('Schedule dark mode by time of day, extra fonts and gradients, and dark mode for more plugin screens.', 'enadmin-ui-theme')),
            array('bi-diagram-3', __('Multisite and presets', 'enadmin-ui-theme'), __('One configuration for the whole network, and ready-made presets you can apply to any site in one click.', 'enadmin-ui-theme')),
        );
    }

    private static function tab_pro_teaser($teaser) {
        ?>
        <div class="ea-teaser">
            <div class="ea-teaser-preview" aria-hidden="true">
                <?php for ($i = 0; $i < 6; $i++) : ?>
                    <section class="ea-box"><div class="ea-box-body"><span class="ea-teaser-dot"></span><i></i><i></i><b></b></div></section>
                <?php endfor; ?>
            </div>
            <div class="ea-teaser-card">
                <span class="ea-teaser-crown" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M2.5 7.5l5 4.2L12 4l4.5 7.7 5-4.2-2 11H4.5z M4.6 20h14.8v1.8H4.6z"/></svg></span>
                <span class="ea-teaser-kicker"><?php esc_html_e('Enwebs Suite Pro add-on', 'enadmin-ui-theme'); ?></span>
                <h2><?php echo esc_html($teaser['title']); ?></h2>
                <ul>
                    <?php foreach ($teaser['points'] as $point) : ?>
                        <li><?php echo esc_html($point); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="ea-teaser-buy" href="<?php echo esc_url(self::pro_url()); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get Enwebs Suite Pro', 'enadmin-ui-theme'); ?></a>
                <p class="ea-teaser-note">
                    <?php esc_html_e('Enwebs Suite Pro is a separate plugin. Already bought it? Download it from your account and upload it in Plugins › Add New.', 'enadmin-ui-theme'); ?>
                    <a href="<?php echo esc_url(admin_url('plugin-install.php?tab=upload')); ?>"><?php esc_html_e('Upload plugin', 'enadmin-ui-theme'); ?></a>
                </p>
            </div>
        </div>
        <?php
    }

    private static function tab_pro() {
        ?>
        <section class="ea-pro-hero">
            <div>
                <span class="ea-pro-badge"><i class="bi bi-gem" aria-hidden="true"></i> Enwebs Suite Pro</span>
                <h2><?php esc_html_e('Turn the WordPress admin into your own product', 'enadmin-ui-theme'); ?></h2>
                <p><?php esc_html_e('Premium templates, a menu editor, a notification center, role profiles and full white label. The same license also unlocks the Pro features of every other Enwebs plugin you install.', 'enadmin-ui-theme'); ?></p>
                <a class="button button-primary button-large" href="<?php echo esc_url(self::pro_url()); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get Enwebs Suite Pro', 'enadmin-ui-theme'); ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                <p class="ea-pro-note"><?php esc_html_e('Install it next to this plugin and activate your license key on the Enwebs Suite Pro page. Your current settings are kept. Includes automatic updates and priority support.', 'enadmin-ui-theme'); ?></p>
            </div>
            <div class="ea-pro-hero-shots" aria-hidden="true">
                <?php
                foreach (array('glass', 'horizon', 'neon') as $enadmin_ui_shot) {
                    echo wp_kses(self::template_shot($enadmin_ui_shot), self::shot_html());
                }
                ?>
            </div>
        </section>

        <div class="ea-pro-grid">
            <?php foreach (self::pro_features() as $feature) : ?>
                <section class="ea-box ea-pro-feature">
                    <div class="ea-box-body">
                        <span class="ea-pro-icon"><i class="bi <?php echo esc_attr($feature[0]); ?>" aria-hidden="true"></i></span>
                        <h3><?php echo esc_html($feature[1]); ?></h3>
                        <p><?php echo esc_html($feature[2]); ?></p>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>

        <section class="ea-box ea-pro-compare">
            <div class="ea-box-head"><h2><i class="bi bi-check2-square" aria-hidden="true"></i> <?php esc_html_e('Free and Pro', 'enadmin-ui-theme'); ?></h2></div>
            <div class="ea-box-body">
                <table class="ea-compare">
                    <thead><tr><th></th><th><?php esc_html_e('Free', 'enadmin-ui-theme'); ?></th><th><?php esc_html_e('Pro', 'enadmin-ui-theme'); ?></th></tr></thead>
                    <tbody>
                        <?php
                        $rows = array(
                            array(__('Modern template, light, dark and automatic mode', 'enadmin-ui-theme'), true),
                            array(__('Accent color, sidebar style, font and corners', 'enadmin-ui-theme'), true),
                            array(__('Logo, favicon, footer and greeting', 'enadmin-ui-theme'), true),
                            array(__('Hide toolbar items, menu items and dashboard widgets', 'enadmin-ui-theme'), true),
                            array(__('Export, import and reset settings', 'enadmin-ui-theme'), true),
                            array(__('Premium templates', 'enadmin-ui-theme'), false),
                            array(__('Notification center', 'enadmin-ui-theme'), false),
                            array(__('Menu editor and role profiles', 'enadmin-ui-theme'), false),
                            array(__('Dashboard builder and WooCommerce widgets', 'enadmin-ui-theme'), false),
                            array(__('Full white label and matching login page', 'enadmin-ui-theme'), false),
                            array(__('Multisite, presets and priority support', 'enadmin-ui-theme'), false),
                        );
                        foreach ($rows as $row) :
                            ?>
                            <tr>
                                <td><?php echo esc_html($row[0]); ?></td>
                                <td><?php echo $row[1] ? '<i class="bi bi-check-lg ea-yes" aria-label="' . esc_attr__('Included', 'enadmin-ui-theme') . '"></i>' : '<i class="bi bi-dash ea-no" aria-label="' . esc_attr__('Not included', 'enadmin-ui-theme') . '"></i>'; ?></td>
                                <td><i class="bi bi-check-lg ea-yes" aria-label="<?php esc_attr_e('Included', 'enadmin-ui-theme'); ?>"></i></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <?php include ENADMIN_UI_DIR . 'views/suite.php'; ?>
        <?php
    }

    private static function tools() {
        ?>
        <div class="ea-grid ea-tools">
            <section class="ea-box">
                <div class="ea-box-head"><h2><i class="bi bi-box-arrow-up" aria-hidden="true"></i> <?php esc_html_e('Export', 'enadmin-ui-theme'); ?></h2></div>
                <div class="ea-box-body">
                    <p class="description"><?php esc_html_e('Download your settings to use them on another site.', 'enadmin-ui-theme'); ?></p>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="enadmin_ui_export">
                        <?php wp_nonce_field('enadmin_ui_export'); ?>
                        <button type="submit" class="button"><i class="bi bi-download" aria-hidden="true"></i> <?php esc_html_e('Download settings', 'enadmin-ui-theme'); ?></button>
                    </form>
                </div>
            </section>
            <section class="ea-box">
                <div class="ea-box-head"><h2><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i> <?php esc_html_e('Import', 'enadmin-ui-theme'); ?></h2></div>
                <div class="ea-box-body">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="enadmin_ui_import">
                        <?php wp_nonce_field('enadmin_ui_import'); ?>
                        <div class="ea-field">
                            <label for="ea-import"><?php esc_html_e('Paste the content of an export file', 'enadmin-ui-theme'); ?></label>
                            <textarea id="ea-import" name="enadmin_ui_import" rows="4" class="ea-code"></textarea>
                        </div>
                        <button type="submit" class="button"><?php esc_html_e('Import settings', 'enadmin-ui-theme'); ?></button>
                    </form>
                </div>
            </section>
            <section class="ea-box ea-span-2 ea-danger-zone">
                <div class="ea-box-body ea-status-row">
                    <div>
                        <h2><?php esc_html_e('Reset settings', 'enadmin-ui-theme'); ?></h2>
                        <p><?php esc_html_e('Puts every option back to its default value. Each user keeps their own color mode.', 'enadmin-ui-theme'); ?></p>
                    </div>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="ea-reset-form">
                        <input type="hidden" name="action" value="enadmin_ui_reset">
                        <?php wp_nonce_field('enadmin_ui_reset'); ?>
                        <button type="submit" class="button button-link-delete ea-reset"><?php esc_html_e('Reset', 'enadmin-ui-theme'); ?></button>
                    </form>
                </div>
            </section>
        </div>
        <?php
    }
}
