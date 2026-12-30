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
            planner.querySelector('[data-quote]').href = 'contact.html?lift=' + opt.value + '&floors=' + range.value;
        };
        planner.addEventListener('input', update);
        update();
    }

    // Contact page enquiry form (prefills from Lift Planner query params and sends via WhatsApp).
    var enquiryForm = document.querySelector('[data-enquiry-form]');
    if (enquiryForm) {
        var params = new URLSearchParams(window.location.search);
        var liftField = enquiryForm.querySelector('#lift');
        var msgField = enquiryForm.querySelector('#message');
        var liftParam = params.get('lift');
        var floorsParam = parseInt(params.get('floors') || '', 10);
        if (liftParam && liftField && liftField.querySelector('option[value="' + liftParam + '"]')) {
            liftField.value = liftParam;
        }
        if (floorsParam > 0 && floorsParam <= 50 && msgField && !msgField.value) {
            msgField.value = 'The building is G+' + floorsParam + '.';
        }

        var alertBox = document.querySelector('[data-form-alert]');
        var successBox = document.querySelector('[data-form-success]');
        var waFallback = document.querySelector('[data-wa-fallback]');

        enquiryForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var nameEl = enquiryForm.querySelector('#name');
            var phoneEl = enquiryForm.querySelector('#phone');
            var emailEl = enquiryForm.querySelector('#email');
            var trapEl = enquiryForm.querySelector('input[name="website"]');

            var name = nameEl.value.trim();
            var phone = phoneEl.value.trim();
            var email = emailEl.value.trim();
            var liftText = liftField.selectedOptions[0] ? liftField.selectedOptions[0].textContent : 'Not sure yet';
            var message = msgField.value.trim();

            var phoneDigits = phone.replace(/\D/g, '');
            var nameOk = name.length > 0;
            var phoneOk = /^\+?[\d\s()-]+$/.test(phone) && phoneDigits.length >= 10;
            var emailOk = email === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

            nameEl.classList.toggle('is-invalid', !nameOk);
            phoneEl.classList.toggle('is-invalid', !phoneOk);
            emailEl.classList.toggle('is-invalid', !emailOk);

            if (!nameOk || !phoneOk || !emailOk) {
                if (alertBox) { alertBox.classList.remove('d-none'); }
                return;
            }
            if (alertBox) { alertBox.classList.add('d-none'); }

            if (trapEl && trapEl.value.trim() !== '') {
                enquiryForm.classList.add('d-none');
                if (successBox) { successBox.classList.remove('d-none'); }
                return;
            }

            var lines = [
                'Hello Arkas Elevators, I would like a quote:',
                'Name: ' + name,
                'Phone: ' + phone
            ];
            if (email) { lines.push('Email: ' + email); }
            lines.push('Lift type: ' + liftText);
            if (message) { lines.push('Details: ' + message); }

            var waUrl = 'https://wa.me/919111681999?text=' + encodeURIComponent(lines.join('\n'));
            if (waFallback) { waFallback.href = waUrl; }
            enquiryForm.classList.add('d-none');
            if (successBox) { successBox.classList.remove('d-none'); }
            window.open(waUrl, '_blank', 'noopener');
        });
    }
})();
