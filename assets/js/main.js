document.addEventListener('DOMContentLoaded', function () {
    const ticker = document.querySelector('.ticker-content');
    if (ticker) {
        ticker.addEventListener('animationiteration', function () {});
    }

    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    const searchForm = document.querySelector('.navbar form');
    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            const input = this.querySelector('input[name="q"]');
            if (!input.value.trim()) {
                e.preventDefault();
            }
        });
    }
});
