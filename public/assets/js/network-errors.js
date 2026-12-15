(function () {
    const notice = document.getElementById('network-error');
    if (!notice) return;

    function showNetworkError() {
        notice.hidden = false;
    }

    function hideNetworkError() {
        notice.hidden = true;
    }

    if (!navigator.onLine) showNetworkError();

    window.addEventListener('offline', showNetworkError);
    window.addEventListener('online', hideNetworkError);

    document.addEventListener('submit', function (event) {
        if (navigator.onLine) return;

        event.preventDefault();
        showNetworkError();
        notice.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, true);
})();
