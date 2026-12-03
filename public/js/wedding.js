(function () {
    // ---------- Top bar: transparent on hero, solid after scrolling ----------
    var bar = document.getElementById('topbar');
    if (bar) {
        var onScroll = function () { bar.classList.toggle('scrolled', window.scrollY > 40); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // ---------- Scroll reveal ----------
    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    // ---------- Countdown ----------
    var box = document.getElementById('countdown');
    if (box) {
        var target = new Date(box.dataset.target).getTime();
        var els = {};
        box.querySelectorAll('[data-u]').forEach(function (e) { els[e.dataset.u] = e; });
        var pad = function (n) { return String(n).padStart(2, '0'); };
        var tick = function () {
            var diff = target - Date.now();
            if (diff <= 0) { box.innerHTML = '<p class="today">Today we say “I do”.</p>'; return false; }
            var s = Math.floor(diff / 1000);
            els.days.textContent = Math.floor(s / 86400);
            els.hours.textContent = pad(Math.floor(s % 86400 / 3600));
            els.minutes.textContent = pad(Math.floor(s % 3600 / 60));
            els.seconds.textContent = pad(s % 60);
            return true;
        };
        if (tick()) { var t = setInterval(function () { if (!tick()) clearInterval(t); }, 1000); }
    }

    // ---------- RSVP ----------
    var form = document.getElementById('rsvpForm');
    if (form) {
        var yesOnly = document.getElementById('yesOnly');
        var sync = function () {
            var v = form.querySelector('input[name="attending"]:checked');
            yesOnly.hidden = !(v && v.value === 'yes');
        };
        form.querySelectorAll('input[name="attending"]').forEach(function (r) { r.addEventListener('change', sync); });
        sync();
        form.addEventListener('submit', function (e) {
            if (!form.reportValidity()) { e.preventDefault(); return; }
            var b = form.querySelector('button[type="submit"]');
            b.disabled = true; b.textContent = 'Sending…';
        });
    }

    // ---------- Background music (first tap/click if the browser blocks autoplay) ----------
    var audio = document.getElementById('bgm');
    var btn = document.getElementById('musicBtn');
    if (audio && btn) {
        var userPaused = false;
        var events = ['click', 'touchend', 'keydown'];
        audio.volume = 0.6;

        var setUI = function (on) {
            btn.classList.toggle('playing', on);
            btn.setAttribute('aria-label', on ? 'Pause music' : 'Play music');
        };
        var removeGestures = function () {
            events.forEach(function (ev) { document.removeEventListener(ev, onGesture, true); });
        };
        var start = function () {
            var p = audio.play();
            if (p && p.then) {
                p.then(function () { setUI(true); removeGestures(); })
                 .catch(function () { setUI(false); });
            }
        };
        var onGesture = function (e) {
            if (e.target.closest && e.target.closest('#musicBtn')) return;
            if (!userPaused) start();
        };

        events.forEach(function (ev) { document.addEventListener(ev, onGesture, true); });
        btn.addEventListener('click', function () {
            if (audio.paused) { userPaused = false; start(); }
            else { userPaused = true; audio.pause(); setUI(false); }
        });
        audio.addEventListener('play', function () { setUI(true); });
        audio.addEventListener('pause', function () { setUI(false); });
        start(); // try autoplay right away
    }

    // ---------- Copy account number ----------
    document.querySelectorAll('.copy-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            var text = b.dataset.copy;
            var done = function () {
                var old = b.textContent; b.textContent = 'Copied!';
                setTimeout(function () { b.textContent = old; }, 1600);
            };
            if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done); }
            else {
                var t = document.createElement('textarea'); t.value = text; document.body.appendChild(t);
                t.select(); document.execCommand('copy'); document.body.removeChild(t); done();
            }
        });
    });
})();