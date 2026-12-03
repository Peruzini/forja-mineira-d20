(() => {
    'use strict';
    const initialize = () => {
        document.querySelectorAll('[data-fmwlk-root]').forEach(root => {
            if (root.dataset.fmwlkReady === 'true') return;
            root.dataset.fmwlkReady = 'true';
        });
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, { once: true });
    } else { initialize(); }
})();
