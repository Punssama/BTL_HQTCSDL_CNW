// Progressive enhancement fallback for <dialog closedby="any">
if (!('closedBy' in HTMLDialogElement.prototype)) {
    const isOutside = (e, dialog) => {
        const r = dialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
        let pressedOutside = false;
        dialog.addEventListener('pointerdown', (e) => {
            pressedOutside = isOutside(e, dialog);
        });
        dialog.addEventListener('pointerup', (e) => {
            if (pressedOutside && isOutside(e, dialog)) dialog.close();
        });
    });
}

// Open native <dialog> via data-open-dialog="<id>"
document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-open-dialog]');
    if (opener) {
        const dialog = document.getElementById(opener.dataset.openDialog);
        if (dialog && typeof dialog.showModal === 'function') {
            dialog.showModal();
        }
        return;
    }

    const closer = e.target.closest('[data-close-dialog]');
    if (closer) {
        const dialog = closer.closest('dialog');
        if (dialog) dialog.close();
    }
});

// Mobile sidebar drawer toggle
const sidebarBtn = document.getElementById('mobile-menu-btn');
const sidebarEl = document.getElementById('app-sidebar');
const sidebarBackdrop = document.getElementById('sidebar-backdrop');
if (sidebarBtn && sidebarEl && sidebarBackdrop) {
    const toggleSidebar = (open) => {
        sidebarEl.classList.toggle('-translate-x-full', !open);
        sidebarBackdrop.classList.toggle('hidden', !open);
        sidebarBtn.setAttribute('aria-expanded', String(open));
    };
    sidebarBtn.addEventListener('click', () => {
        const isClosed = sidebarEl.classList.contains('-translate-x-full');
        toggleSidebar(isClosed);
    });
    sidebarBackdrop.addEventListener('click', () => toggleSidebar(false));
}
