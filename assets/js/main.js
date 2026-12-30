(function () {
    'use strict';
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Hero floor display counts up while the doors are still closed.
    var floor = document.querySelector('[data-floor-display]');
    if (floor && !reduce) {
        var floors = ['G', '1', '2', '3'], n = 0;
        floor.textContent = floors[0];
        var timer = setInterval(function () {
            floor.textContent = floors[++n];
            if (n === floors.length - 1) { clearInterval(timer); }
        }, 420);
    }

    // Home page: show the matching photo for the hovered or focused lift type.
    var previews = document.querySelectorAll('[data-preview]');
    var links = document.querySelectorAll('[data-lift]');
    links.forEach(function (link) {
        ['mouseenter', 'focus'].forEach(function (type) {
            link.addEventListener(type, function () {
                links.forEach(function (l) { l.classList.toggle('on', l === link); });
                previews.forEach(function (p) { p.classList.toggle('on', p.dataset.preview === link.dataset.lift); });
            });
        });
    });

    // Floor panel highlights the section in view.
    var stops = document.querySelectorAll('.floor-panel a');
    if (stops.length && 'IntersectionObserver' in window) {
        var watcher = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) { return; }
                stops.forEach(function (s) { s.classList.toggle('active', s.hash === '#' + entry.target.id); });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        stops.forEach(function (s) {
            var target = document.querySelector(s.hash);
            if (target) { watcher.observe(target); }
        });
    }

    // Lift planner.
    var planner = document.querySelector('[data-planner]');
    if (planner) {
        var building = planner.querySelector('#p-building');
        var range = planner.querySelector('#p-floors');
        var update = function () {
            var opt = building.selectedOptions[0];
            planner.querySelector('[data-floors]').textContent = 'G+' + range.value;
            range.setAttribute('aria-valuetext', 'Ground plus ' + range.value);
            planner.querySelector('[data-result-name]').textContent = opt.dataset.name;
            planner.querySelector('[data-result-why]').textContent = opt.dataset.why;
            planner.querySelector('[data-quote]').href = 'contact.php?lift=' + opt.value + '&floors=' + range.value;
        };
        planner.addEventListener('input', update);
        update();
    }
})();
