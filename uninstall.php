<?php
/**
 * Removes the plugin settings and every user's color mode.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('enadmin_ui_settings');
delete_metadata('user', 0, 'enadmin_ui_mode', '', true);
