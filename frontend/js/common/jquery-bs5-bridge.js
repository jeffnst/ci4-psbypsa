// /frontend/js/common/jquery-bs5-bridge.js
// jQuery ↔ Bootstrap 5 bridge: bsModal, bsTooltip, bsPopover, bsDropdown, bsCollapse, bsOffcanvas, bsTab
// Aman di-import berulang (idempotent). Perlu jQuery & Bootstrap (ESM).

import $ from 'jquery';
import { Modal, Tooltip, Popover, Dropdown, Collapse, Offcanvas, Tab } from 'bootstrap';

// Pakai instansi jQuery yang sama di seluruh app
const $$ = window.jQuery || $;

// Satukan komponen BS ke global (jika belum ada)
const Boot = (function () {
    const B = window.Bootstrap || {};
    return Object.assign(B, { Modal, Tooltip, Popover, Dropdown, Collapse, Offcanvas, Tab });
})();
window.Bootstrap = Boot;

// Hindari register ganda
(function ($) {
    if ($.fn.bsModal) return;

    // Util: bikin plugin jQuery dari komponen BS5
    function makePlugin(Component, defaultAction = 'show') {
        return function (actionOrOpts, ...rest) {
            return this.each(function () {
                const el = this;
                const isAction = typeof actionOrOpts === 'string';
                const opts = isAction ? undefined : actionOrOpts;
                const action = isAction ? actionOrOpts : defaultAction;

                // Aman dipanggil berkali-kali
                const inst = Component.getOrCreateInstance(el, opts);

                // Panggil method jika ada
                if (typeof inst[action] === 'function') {
                    inst[action](...rest);
                }
            });
        };
    }

    // Daftarkan plugin-plugin
    $.fn.bsModal = makePlugin(Boot.Modal);
    $.fn.bsTooltip = makePlugin(Boot.Tooltip);
    $.fn.bsPopover = makePlugin(Boot.Popover);
    $.fn.bsDropdown = makePlugin(Boot.Dropdown, 'toggle');
    $.fn.bsCollapse = makePlugin(Boot.Collapse, 'toggle');
    $.fn.bsOffcanvas = makePlugin(Boot.Offcanvas, 'toggle');
    $.fn.bsTab = makePlugin(Boot.Tab, 'show');

    // Helper: ambil instance (elemen pertama)
    $.fn.bsGet = function (Component) {
        const el = this.get(0);
        return el ? Component.getOrCreateInstance(el) : null;
    };

})($$);

if (!$.fn.tooltip) {
    $.fn.tooltip = function (actionOrOpts, ...rest) {
        return $.fn.bsTooltip.call(this, actionOrOpts, ...rest);
    };
}
if (!$.fn.popover) {
    $.fn.popover = function (actionOrOpts, ...rest) {
        return $.fn.bsPopover.call(this, actionOrOpts, ...rest);
    };
}
if (!$.fn.modal) {
    $.fn.modal = function (cmdOrOpts, ...rest) {
        return this.each(function () {
            const el = this;
            let inst = Bootstrap.Modal.getInstance(el);

            if (typeof cmdOrOpts === 'string') {
                // perintah
                switch (cmdOrOpts) {
                    case 'show':
                        (inst || (inst = new Bootstrap.Modal(el))).show();
                        break;
                    case 'hide':
                        if (inst) inst.hide();
                        break;
                    case 'toggle':
                        (inst || (inst = new Bootstrap.Modal(el))).toggle();
                        break;
                    case 'dispose':
                        if (inst) inst.dispose();
                        break;
                    default:
                        // no-op
                        break;
                }
            } else {
                // init dengan options
                if (!inst) inst = new Bootstrap.Modal(el, cmdOrOpts || {});
            }
        });
    };
}