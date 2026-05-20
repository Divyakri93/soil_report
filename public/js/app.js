// Alpine.js app data
function appData() {
    return {
        sidebarOpen: window.innerWidth > 768,
        notifCount: 0,
        init() {
            this.fetchNotifCount();
            setInterval(() => this.fetchNotifCount(), 60000);
        },
        fetchNotifCount() {
            fetch('/api/notifications/unread-count', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.ok ? r.json() : { count: 0 })
            .then(data => { this.notifCount = data.count || 0; })
            .catch(() => {});
        }
    }
}

// Auto-dismiss flash messages
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        document.querySelectorAll('.flash-toast').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

    // Confirm delete dialogs
    document.querySelectorAll('form[onsubmit]').forEach(form => {
        form.addEventListener('submit', function (e) {
            const msg = this.getAttribute('onsubmit');
            if (msg && msg.includes('confirm')) {
                const question = msg.match(/confirm\('(.+?)'\)/);
                if (question && !confirm(question[1])) {
                    e.preventDefault();
                }
            }
        });
    });
});
