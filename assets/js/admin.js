/* EnAdmin UI Theme - color mode switcher in the toolbar. */
(function () {
    'use strict';

    var cfg = window.enadmin_ui_vars;
    if (!cfg) {
        return;
    }

    function setMode(mode) {
        var body = document.body;
        // Light-only screens (editors, some plugin apps) keep their look; the choice is still saved.
        if (!body.classList.contains('ea-light-only')) {
            ['light', 'dark', 'auto'].forEach(function (m) {
                body.classList.remove('ea-mode-' + m);
            });
            body.classList.add('ea-mode-' + mode);
        }

        var icon = document.querySelector('#wp-admin-bar-enadmin-ui-mode > .ab-item .ea-mode-icon');
        if (icon && cfg.icons[mode]) {
            Object.keys(cfg.icons).forEach(function (m) {
                icon.classList.remove(cfg.icons[m]);
            });
            icon.classList.add(cfg.icons[mode]);
        }
        document.querySelectorAll('#wp-admin-bar-enadmin-ui-mode .enadmin-ui-mode-option').forEach(function (li) {
            li.classList.toggle('is-current', li.id === 'wp-admin-bar-enadmin-ui-mode-' + mode);
        });
        cfg.mode = mode;
    }

    // Floating submenus: keep them inside the window (items near the bottom open upwards).
    function placeFlyout(li) {
        var sub = li.querySelector(':scope > .wp-submenu');
        if (!sub) {
            return;
        }
        var item = li.getBoundingClientRect();
        var height = sub.offsetHeight;
        var minTop = 8;
        var maxTop = window.innerHeight - height - 8;
        var top = Math.max(minTop, Math.min(item.top - 4, maxTop));
        li.style.setProperty('--ea-fly-top', top + 'px');
        // Used by horizontal layouts (dropdowns below the item).
        li.style.setProperty('--ea-fly-left', Math.max(8, Math.min(item.left, window.innerWidth - sub.offsetWidth - 8)) + 'px');
        li.style.setProperty('--ea-fly-mt', '0px');
    }
    var adminMenu = document.getElementById('adminmenu');
    if (adminMenu) {
        // Keep a submenu open a moment after the mouse leaves its item, so it can be reached.
        var keepTimer = null;
        adminMenu.addEventListener('mouseover', function (e) {
            var li = e.target.closest && e.target.closest('li.menu-top');
            adminMenu.querySelectorAll('li.ea-keep').forEach(function (other) {
                if (other !== li) {
                    other.classList.remove('ea-keep');
                }
            });
            clearTimeout(keepTimer);
        });
        adminMenu.addEventListener('mouseout', function (e) {
            var li = e.target.closest && e.target.closest('li.menu-top');
            if (!li || li.contains(e.relatedTarget)) {
                return;
            }
            li.classList.add('ea-keep');
            clearTimeout(keepTimer);
            keepTimer = setTimeout(function () {
                li.classList.remove('ea-keep');
            }, 450);
        });
        ['mouseover', 'focusin'].forEach(function (type) {
            adminMenu.addEventListener(type, function (e) {
                var li = e.target.closest && e.target.closest('li.menu-top');
                if (li) {
                    placeFlyout(li);
                }
            });
        });
    }

    document.addEventListener('click', function (e) {
        var link = e.target.closest && e.target.closest('#wp-admin-bar-enadmin-ui-mode a');
        if (!link) {
            return;
        }
        e.preventDefault();

        var li = link.closest('.enadmin-ui-mode-option');
        var mode;
        if (li) {
            mode = li.id.replace('wp-admin-bar-enadmin-ui-mode-', '');
        } else {
            // Clicking the main icon cycles light -> dark -> auto.
            var order = ['light', 'dark', 'auto'];
            mode = order[(order.indexOf(cfg.mode) + 1) % order.length];
        }
        if (mode === cfg.mode) {
            return;
        }
        setMode(mode);

        var data = new FormData();
        data.append('action', 'enadmin_ui_set_mode');
        data.append('nonce', cfg.nonce);
        data.append('mode', mode);
        fetch(cfg.ajaxurl, { method: 'POST', body: data, credentials: 'same-origin' });
    });
})();
