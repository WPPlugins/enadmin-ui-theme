<?php
/**
 * Plugin Name:       EnAdmin UI Theme
 * Plugin URI:        https://enwebs.net/free-tools/enadmin-ui-theme
 * Description:       A modern, professional look for the WordPress admin: icon sidebar with section panel, clean cards and light, dark or automatic mode for every user.
 * Version:           1.0.6
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Enwebs Estudios
 * Author URI:        https://enwebs.net
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       enadmin-ui-theme
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ENADMIN_UI_VERSION', '1.0.6');
define('ENADMIN_UI_FILE', __FILE__);
define('ENADMIN_UI_DIR', plugin_dir_path(__FILE__));
define('ENADMIN_UI_URL', plugin_dir_url(__FILE__));

/**
 * Asset version: plugin version plus the file's modification time, so browsers never keep an outdated copy.
 */
function enadmin_ui_asset_ver($relative) {
    $file = ENADMIN_UI_DIR . $relative;
    return ENADMIN_UI_VERSION . (file_exists($file) ? '.' . filemtime($file) : '');
}

require_once ENADMIN_UI_DIR . 'includes/class-enadmin-ui-settings.php';
require_once ENADMIN_UI_DIR . 'includes/class-enadmin-ui-themes.php';
require_once ENADMIN_UI_DIR . 'includes/class-enadmin-ui-modes.php';
require_once ENADMIN_UI_DIR . 'includes/class-enadmin-ui-skin.php';
require_once ENADMIN_UI_DIR . 'includes/class-enadmin-ui-customize.php';
require_once ENADMIN_UI_DIR . 'includes/class-enadmin-ui-settings-page.php';

add_action('plugins_loaded', function () {
    EnAdmin_UI_Settings::init();
    EnAdmin_UI_Modes::init();
    EnAdmin_UI_Skin::init();
    EnAdmin_UI_Customize::init();
    EnAdmin_UI_Settings_Page::init();

    /**
     * Fires once EnAdmin UI Theme is loaded. Add-ons should hook in here.
     */
    do_action('enadmin_ui_loaded');
});
