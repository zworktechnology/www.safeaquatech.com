(function () {
    'use strict';
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    // Mobile menu
    var toggle = document.querySelector('.nav-toggle'), nav = document.getElementById('site-nav');
    if (toggle && nav) {
        var setNav = function (open) {
            nav.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open);
        };
        toggle.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('open')) { setNav(false); toggle.focus(); }
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.site-header')) setNav(false);
        });
    }

    // Rails with previous / next buttons
    $$('[data-rail]').forEach(function (box) {
        var rail = box.querySelector('.rail'), btns = $$('.rail-nav button', box);
        var update = function () {
            btns[0].disabled = rail.scrollLeft < 8;
            btns[1].disabled = rail.scrollLeft > rail.scrollWidth - rail.clientWidth - 8;
        };
        btns.forEach(function (b, i) {
            b.addEventListener('click', function () {
                rail.scrollBy({ left: (i ? 1 : -1) * rail.clientWidth * .8, behavior: 'smooth' });
            });
        });
        rail.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    });

    // Video loads only when asked for
    $$('.video[data-youtube]').forEach(function (b) {
        b.addEventListener('click', function () {
            var box = document.createElement('div'), f = document.createElement('iframe');
            box.className = 'video';
            f.src = 'https://www.youtube-nocookie.com/embed/' + b.dataset.youtube + '?autoplay=1';
            f.title = b.getAttribute('aria-label');
            f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            box.appendChild(f);
            b.replaceWith(box);
            f.focus();
        });
    });

    // Category chips (products, blog)
    $$('.chips').forEach(function (chips) {
        var items = $$('[data-cat]', document.getElementById(chips.dataset.for));
        var pick = function (cat) {
            $$('button', chips).forEach(function (b) { b.setAttribute('aria-pressed', b.value === cat); });
            items.forEach(function (i) { i.hidden = cat !== 'all' && i.dataset.cat !== cat; });
        };
        chips.addEventListener('click', function (e) {
            var b = e.target.closest('button');
            if (b) pick(b.value);
        });
        var fromHash = function () {
            var m = location.hash.match(/^#cat-(.+)$/);
            if (m && $$('button', chips).some(function (b) { return b.value === m[1]; })) pick(m[1]);
        };
        window.addEventListener('hashchange', fromHash);
        fromHash();
    });

    // Hero: murky specks fall into the purifier, clear water runs out below
    var canvas = document.querySelector('.stage canvas');
    if (canvas && canvas.getContext) {
        var ctx = canvas.getContext('2d'), stage = canvas.parentNode, W, H, drops = [], raf = 0, visible = true;
        var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var dirt = ['#a8741f', '#c98a2b', '#8a6a3c', '#ffa922'];
        var reset = function (d, anywhere) {
            d.x0 = Math.random();
            d.x1 = Math.random() * 2 - 1;
            d.t = anywhere ? Math.random() : 0;
            d.v = .0016 + Math.random() * .0016;
            d.r = 2 + Math.random() * 5;
            d.c = dirt[Math.floor(Math.random() * dirt.length)];
            d.w = Math.random() * 6.28;
            return d;
        };
        var size = function () {
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            W = stage.clientWidth; H = stage.clientHeight;
            canvas.width = W * dpr; canvas.height = H * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            if (still) draw(0);
        };
        var wave = function (time, base, amp, len, color) {
            ctx.beginPath();
            ctx.moveTo(0, H);
            for (var x = 0; x <= W + 8; x += 8) ctx.lineTo(x, base + Math.sin(x / len + time) * amp);
            ctx.lineTo(W, H);
            ctx.fillStyle = color;
            ctx.fill();
        };
        var draw = function (now) {
            var time = now / 1100, cx = W / 2, top = H * .21, bottom = H * .74, pool = H * .86;
            ctx.clearRect(0, 0, W, H);
            wave(time * .7, pool - 10, 9, 90, 'rgba(255,255,255,.35)');
            drops.forEach(function (d) {
                if (!still) { d.t += d.v; if (d.t > 1) reset(d); }
                var x, y, k;
                if (d.t < .6) {
                    k = d.t / .6;
                    y = -10 + k * (top + 30);
                    x = d.x0 * W + (cx + d.x1 * H * .13 - d.x0 * W) * k * k * k + Math.sin(d.w + k * 9) * 5 * (1 - k);
                    ctx.globalAlpha = .85;
                    ctx.fillStyle = d.c;
                    ctx.beginPath();
                    ctx.arc(x, y, d.r, 0, 6.29);
                    ctx.fill();
                } else {
                    k = (d.t - .6) / .4;
                    y = bottom + k * k * (pool - bottom + 14);
                    x = cx + d.x1 * H * .11 * (1 + k * .5);
                    ctx.globalAlpha = 1;
                    ctx.fillStyle = '#fff';
                    ctx.beginPath();
                    ctx.moveTo(x, y - d.r * 2.4);
                    ctx.quadraticCurveTo(x + d.r * 1.5, y, x, y + d.r);
                    ctx.quadraticCurveTo(x - d.r * 1.5, y, x, y - d.r * 2.4);
                    ctx.fill();
                }
            });
            ctx.globalAlpha = 1;
            wave(time + 2, pool, 8, 70, 'rgba(11,127,216,.75)');
            wave(-time * .8, pool + 18, 7, 110, '#0768b4');
        };
        var loop = function (now) { draw(now); raf = visible ? requestAnimationFrame(loop) : 0; };
        for (var i = 0; i < 90; i++) drops.push(reset({}, true));
        size();
        window.addEventListener('resize', size);
        if (!still) {
            raf = requestAnimationFrame(loop);
            new IntersectionObserver(function (e) {
                visible = e[0].isIntersecting;
                if (visible && !raf) raf = requestAnimationFrame(loop);
            }).observe(stage);
        }
    }
})();
