<?php
/**
 * Enwebs Suite Pro: what the add-on adds to EnAdmin UI Theme and to every other Enwebs plugin.
 * Information only: no Pro feature is included in this plugin.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('is_plugin_active')) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}
$enadmin_ui_suite_features = array();

$enadmin_ui_suite_plugins = array(
    'admin' => array('EnAdmin UI Theme', 'enadmin-ui-theme', 'enadmin-ui-theme/enadmin-ui-theme.php', 'bi-palette', __('13 premium admin templates, menu editor, role profiles, dashboard builder and full white label', 'enadmin-ui-theme')),
    'migrate' => array('EnMigrate Pro', 'enmigrate-pro', 'enmigrate-pro/enmigrate-pro.php', 'bi-cloud-arrow-up', __('Backups to Google Drive, Dropbox, OneDrive and S3, unlimited schedules, encryption and staging sites', 'enadmin-ui-theme')),
    'login' => array('EnLogin Variants', 'enlogin-variants', 'enlogin-variants/enlogin-variants.php', 'bi-person-lock', __('10 more login designs, social login, two-step verification, login modals and login security', 'enadmin-ui-theme')),
    'mail' => array('EnMail SMTP', 'enmail-smtp', 'enmail-smtp/enmail-smtp.php', 'bi-envelope-at', __('12 email APIs, a backup connection, a full email log with resend and failure alerts', 'enadmin-ui-theme')),
    'speed' => array('EnSpeed', 'enspeed', 'enspeed/enspeed.php', 'bi-lightning-charge', __('Delay JavaScript, AVIF images, local Google Fonts, video facades, CDN and Cloudflare', 'enadmin-ui-theme')),
    'cookies' => array('EnCookies', 'encookies', 'encookies/encookies.php', 'bi-cookie', __('Cookie scanner, rules by country, consent statistics and more banner designs', 'enadmin-ui-theme')),
    'shield' => array('EnShield', 'enshield', 'enshield/enshield.php', 'bi-shield-check', __('Early firewall, country blocking, IP reputation, file monitoring and instant alerts', 'enadmin-ui-theme')),
    'marketing' => array('EnMarketing Sending', 'enmarketing-sending', 'enmarketing/enmarketing.php', 'bi-megaphone', __('SMS and WhatsApp campaigns with 14 providers, replies inbox and campaigns through email APIs', 'enadmin-ui-theme')),
    'forms' => array('EnForms', 'enforms', 'enforms/enforms.php', 'bi-ui-checks-grid', __('Conditional logic, multi-step forms, file and signature fields, webhooks, Mailchimp and Brevo', 'enadmin-ui-theme')),
    'seo' => array('EnSEO', 'enseo', 'enseo/enseo.php', 'bi-search', __('Rich results schema, local business, redirects with a 404 log, content analysis and Search Console', 'enadmin-ui-theme')),
    'booking' => array('EnBooking', 'enbooking', 'enbooking/enbooking.php', 'bi-calendar-check', __('13 more payment gateways, deposits, coupons, SMS reminders, staff and calendar sync', 'enadmin-ui-theme')),
    'popups' => array('EnPopups', 'enpopups', 'enpopups/enpopups.php', 'bi-window-stack', __('10 designs, countdown timers, a spin-to-win wheel, A/B tests and advanced targeting', 'enadmin-ui-theme')),
    'stats' => array('EnStats', 'enstats', 'enstats/enstats.php', 'bi-graph-up', __('Goals and funnels, WooCommerce revenue, campaign results and email reports', 'enadmin-ui-theme')),
    'documents' => array('EnDocuments', 'endocuments', 'endocuments/endocuments.php', 'bi-file-earmark-text', __('Several signers in order, reminders, SMS code and fingerprint checks, payment on signing and recurring invoices', 'enadmin-ui-theme')),
);
$enadmin_ui_suite_url = 'https://dev.xcodevs.com/products/enwebs-pro';
?>
<div class="ea-suite">
    <?php if (false) : ?>
        <section class="ea-suite-hero">
            <div class="ea-suite-hero-text">
                <span class="ea-suite-badge"><i class="bi bi-gem" aria-hidden="true"></i> Enwebs Suite Pro</span>
                <h2><?php esc_html_e('One license, every Pro feature', 'enadmin-ui-theme'); ?></h2>
                <p><?php
                /* translators: 1: name of this plugin, 2: number of plugins */
                echo esc_html(sprintf(__('Enwebs Suite Pro unlocks the Pro features of %1$s and of every other Enwebs plugin you install: %2$d plugins, one license.', 'enadmin-ui-theme'), 'EnAdmin UI Theme', count($enadmin_ui_suite_plugins)));
                ?></p>
                <a class="ea-suite-buy" href="<?php echo esc_url($enadmin_ui_suite_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get Enwebs Suite Pro', 'enadmin-ui-theme'); ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                <p class="ea-suite-note"><?php esc_html_e('Install it next to your Enwebs plugins and activate your license key. Your settings are kept. Includes automatic updates and priority support.', 'enadmin-ui-theme'); ?> <a href="<?php echo esc_url(admin_url('plugin-install.php?tab=upload')); ?>"><?php esc_html_e('Already bought it? Upload the plugin', 'enadmin-ui-theme'); ?></a></p>
            </div>
            <div class="ea-suite-mosaic" aria-hidden="true">
                <?php foreach ($enadmin_ui_suite_plugins as $enadmin_ui_suite_p) : ?>
                    <span><i class="bi <?php echo esc_attr($enadmin_ui_suite_p[3]); ?>"></i></span>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($enadmin_ui_suite_features) : ?>
        <h2 class="ea-suite-title"><?php
        /* translators: %s: name of this plugin */
        echo esc_html(sprintf(__('What Pro adds to %s', 'enadmin-ui-theme'), 'EnAdmin UI Theme'));
        ?></h2>
        <div class="ea-suite-features">
            <?php foreach ($enadmin_ui_suite_features as $enadmin_ui_suite_f) : ?>
                <section class="ea-suite-card">
                    <span class="ea-suite-icon"><i class="bi <?php echo esc_attr($enadmin_ui_suite_f[0]); ?>" aria-hidden="true"></i></span>
                    <h3><?php echo esc_html($enadmin_ui_suite_f[1]); ?></h3>
                    <p><?php echo esc_html($enadmin_ui_suite_f[2]); ?></p>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 class="ea-suite-title"><?php esc_html_e('Every Enwebs plugin, one license', 'enadmin-ui-theme'); ?></h2>
    <p class="ea-suite-lead"><?php esc_html_e('The free plugins are complete on their own. With Enwebs Suite Pro each one you install gets its Pro features, marked with a gold crown in its menu.', 'enadmin-ui-theme'); ?></p>
    <div class="ea-suite-plugins">
        <?php foreach ($enadmin_ui_suite_plugins as $enadmin_ui_suite_key => $enadmin_ui_suite_p) : ?>
            <?php
            $enadmin_ui_suite_this = $enadmin_ui_suite_key === 'admin';
            $enadmin_ui_suite_on = $enadmin_ui_suite_this || is_plugin_active($enadmin_ui_suite_p[2]);
            ?>
            <section class="ea-suite-plugin<?php echo $enadmin_ui_suite_this ? ' is-this' : ''; ?>">
                <div class="ea-suite-plugin-head">
                    <span class="ea-suite-icon"><i class="bi <?php echo esc_attr($enadmin_ui_suite_p[3]); ?>" aria-hidden="true"></i></span>
                    <h3><?php echo esc_html($enadmin_ui_suite_p[0]); ?></h3>
                </div>
                <p><?php echo esc_html($enadmin_ui_suite_p[4]); ?></p>
                <div class="ea-suite-plugin-foot">
                    <?php if ($enadmin_ui_suite_this) : ?>
                        <span class="ea-suite-tag is-this"><i class="bi bi-star-fill" aria-hidden="true"></i> <?php esc_html_e('This plugin', 'enadmin-ui-theme'); ?></span>
                    <?php elseif ($enadmin_ui_suite_on) : ?>
                        <span class="ea-suite-tag is-on"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <?php esc_html_e('Installed', 'enadmin-ui-theme'); ?></span>
                    <?php else : ?>
                        <a class="ea-suite-get" href="<?php echo esc_url('https://enwebs.net/free-tools/' . $enadmin_ui_suite_p[1]); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get the free plugin', 'enadmin-ui-theme'); ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <section class="ea-suite-strip">
        <div>
            <strong><?php esc_html_e('One price for all of them', 'enadmin-ui-theme'); ?></strong>
            <span><?php esc_html_e('Plans for 1 site, 3 sites or unlimited sites, with updates and support.', 'enadmin-ui-theme'); ?></span>
        </div>
        <a class="ea-suite-buy" href="<?php echo esc_url($enadmin_ui_suite_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('See plans', 'enadmin-ui-theme'); ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </section>
</div>
