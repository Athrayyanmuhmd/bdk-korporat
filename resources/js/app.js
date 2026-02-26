import './bootstrap';

/**
 * Auto-dismiss flash notifications
 */
document.addEventListener('DOMContentLoaded', function () {
    // Auto dismiss setelah 5 detik
    const alerts = document.querySelectorAll('.flash-notification, .alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(30px)';
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });

    // Klik untuk close manual
    alerts.forEach(function (alert) {
        alert.style.cursor = 'pointer';
        alert.addEventListener('click', function () {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 300);
        });
    });
});
