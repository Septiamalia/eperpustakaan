window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.nav-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-target');
            const target = document.getElementById(targetId);
            if (target) {
                target.classList.toggle('open');
            }
        });
    });

    document.querySelectorAll('[data-dropdown-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const menu = btn.nextElementSibling;
            document.querySelectorAll('.dropdown-menu.open').forEach(function (other) {
                if (other !== menu) {
                    other.classList.remove('open');
                }
            });
            if (menu) {
                menu.classList.toggle('open');
            }
        });
    });

    document.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-menu.open').forEach(function (menu) {
            menu.classList.remove('open');
        });
    });

    document.querySelectorAll('[data-modal-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modal = document.getElementById(btn.getAttribute('data-modal-target'));
            if (modal) {
                modal.classList.add('open');
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modal = btn.closest('.modal-backdrop');
            if (modal) {
                modal.classList.remove('open');
            }
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                backdrop.classList.remove('open');
            }
        });
    });
});
