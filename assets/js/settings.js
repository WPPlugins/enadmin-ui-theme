/* EnAdmin UI Theme - settings screen: live preview and media picker. */
(function ($) {
    'use strict';

    var $body = $(document.body);
    var cfg = window.enadmin_ui_settings_vars || {};

    function setVar(name, value) {
        // Inline style on body wins over the stylesheet's body.enadmin-ui rule.
        document.body.style.setProperty(name, value);
    }

    function swapClass(prefix, value) {
        var classes = (document.body.className || '').split(/\s+/).filter(function (c) {
            return c.indexOf(prefix) !== 0;
        });
        classes.push(prefix + value);
        document.body.className = classes.join(' ');
    }

    // Accent color
    var $color = $('#ea-primary');
    function applyColor(color) {
        setVar('--ea-primary', color);
        $('.ea-swatch').each(function () {
            $(this).toggleClass('is-active', $(this).data('color').toLowerCase() === color.toLowerCase());
        });
        $('.ea-swatch-custom').css('--c', color);
    }
    $('.ea-swatch').on('click', function () {
        var color = $(this).data('color');
        $color.val(color);
        applyColor(color);
    });
    $color.on('input change', function () {
        applyColor(this.value);
    });
    $('.ea-swatch-custom').css('--c', $color.val());

    // Sidebar, font
    $('input[name$="[rail]"]').on('change', function () {
        swapClass('ea-rail-', this.value);
    });
    $('#ea-font').on('change', function () {
        swapClass('ea-font-', this.value);
    });

    // Corners
    $('#ea-radius').on('input change', function () {
        $('#ea-radius-out').text(this.value + ' px');
        setVar('--ea-radius', this.value + 'px');
    });

    // On / off
    $('#ea-enabled').on('change', function () {
        $(this).closest('.ea-status').toggleClass('is-on', this.checked);
    });

    // Image fields (logo, dark logo, favicon)
    function applyImage($field, url) {
        $field.find('.ea-media-thumb').css('background-image', url ? 'url("' + url.replace(/"/g, '%22') + '")' : '');
    }
    $('.ea-media').each(function () {
        var $field = $(this);
        var $input = $field.find('input[type="url"]');
        var frame;
        $field.find('.ea-media-pick').on('click', function (e) {
            e.preventDefault();
            if (!window.wp || !wp.media) {
                return;
            }
            if (!frame) {
                frame = wp.media({
                    title: cfg.chooseImage,
                    button: { text: cfg.useImage },
                    library: { type: 'image' },
                    multiple: false
                });
                frame.on('select', function () {
                    var file = frame.state().get('selection').first().toJSON();
                    var url = (file.sizes && file.sizes.thumbnail) ? file.sizes.thumbnail.url : file.url;
                    $input.val(url);
                    applyImage($field, url);
                });
            }
            frame.open();
        });
        $field.find('.ea-media-clear').on('click', function (e) {
            e.preventDefault();
            $input.val('');
            applyImage($field, '');
        });
        $input.on('change', function () {
            applyImage($field, this.value);
        });
    });

    // Reset
    $('.ea-reset-form').on('submit', function (e) {
        if (!window.confirm(cfg.confirmReset)) {
            e.preventDefault();
        }
    });

    $body.addClass('ea-settings-ready');
})(jQuery);
