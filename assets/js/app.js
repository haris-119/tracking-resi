(function () {
    var toggle = document.querySelector('.nav-toggle');
    var navigation = document.querySelector('.primary-navigation');

    if (!toggle || !navigation) {
        return;
    }

    function closeNavigation() {
        navigation.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
    }

    toggle.addEventListener('click', function () {
        var isOpen = navigation.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    });

    navigation.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            closeNavigation();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeNavigation();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            closeNavigation();
        }
    });
})();
