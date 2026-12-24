(function () {
    'use strict';
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Header turns solid once the page moves
    var header = document.querySelector('.site-header');
    if (header) {
        var onScroll = function () { header.classList.toggle('at-top', window.scrollY < 24); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Back to top: shows after the first screen, and its water level follows the scroll
    var up = document.querySelector('.to-top');
    if (up) {
        var fill = function () {
            var end = document.documentElement.scrollHeight - window.innerHeight;
            up.classList.toggle('show', window.scrollY > window.innerHeight * .7);
            up.style.setProperty('--level', end > 0 ? Math.min(1, window.scrollY / end).toFixed(3) : 0);
        };
        window.addEventListener('scroll', fill, { passive: true });
        window.addEventListener('resize', fill);
        fill();
        up.addEventListener('click', function (e) {
            window.scrollTo({ top: 0, behavior: still ? 'instant' : 'smooth' });
            // Keyboard users carry on from the top of the page
            if (e.detail === 0) document.querySelector('.logo').focus({ preventScroll: true });
        });
    }

    // Full-screen menu
    var toggle = document.querySelector('.nav-toggle'), nav = document.getElementById('site-nav');
    var setNav = function (open) {
        nav.classList.toggle('open', open);
        document.body.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', open);
    };
    if (toggle) {
        toggle.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('open')) { setNav(false); toggle.focus(); }
        });
    }

    // Questions: cards glide to their new places when one opens or closes
    var cards = $$('.faq details');
    cards.forEach(function (card) {
        var question = card.querySelector('summary');
        question.addEventListener('click', function (e) {
            e.preventDefault();
            var flip = function () {
                var open = !card.open;
                cards.forEach(function (c) { c.open = open && c === card; });
                if (question.getBoundingClientRect().top < header.offsetHeight) question.scrollIntoView({ behavior: 'instant' });
            };
            if (still || !document.startViewTransition) return flip();
            var name = function (on) {
                header.style.viewTransitionName = on ? 'site-header' : '';
                cards.forEach(function (c, i) { c.style.viewTransitionName = on ? 'question-' + i : ''; });
            };
            name(true);
            var move = document.startViewTransition(flip);
            move.ready.catch(function () {}); // a quick second click skips the animation
            move.finished.finally(function () { name(false); });
        });
    });

    // Solutions: one panel open at a time
    var depths = $$('.depth');
    depths.forEach(function (d) {
        var open = function () {
            depths.forEach(function (o) {
                o.classList.toggle('open', o === d);
                o.querySelector('button').setAttribute('aria-expanded', o === d);
            });
        };
        d.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') open(); });
        d.querySelector('button').addEventListener('click', open);
        d.querySelector('button').addEventListener('focus', open);
    });

    // Stats count up once, when the row scrolls into view
    if (!still && 'IntersectionObserver' in window) $$('.stats').forEach(function (row) {
        var items = $$('dd', row).map(function (el) {
            var text = el.textContent.trim(), end = parseInt(text, 10);
            if (end) el.textContent = '0' + text.replace(/^\d+/, '');
            return { el: el, text: text, end: end };
        });
        row.classList.add('waiting');
        new IntersectionObserver(function (e, watcher) {
            if (!e[0].isIntersecting) return;
            watcher.disconnect();
            row.classList.remove('waiting');
            items.forEach(function (it, i) {
                if (!it.end) return;
                // Hold the final width so the labels do not shift
                var now = it.el.textContent, t0 = performance.now() + i * 150;
                it.el.textContent = it.text;
                it.el.style.minWidth = it.el.getBoundingClientRect().width + 'px';
                it.el.textContent = now;
                requestAnimationFrame(function tick(t) {
                    var p = Math.min(1, Math.max(0, (t - t0) / 2000));
                    it.el.textContent = p < 1 ? Math.round(it.end * (1 - Math.pow(1 - p, 3))) + it.text.replace(/^\d+/, '') : it.text;
                    if (p < 1) requestAnimationFrame(tick); else it.el.style.minWidth = '';
                });
            });
        }, { threshold: .6 }).observe(row);
    });

    // Service tours: one round window changes picture as each text reaches the middle of the screen
    if ('IntersectionObserver' in window) $$('.tour').forEach(function (tour) {
        var lenses = $$('.lens', tour), texts = lenses.map(function (l) { return l.nextElementSibling; });
        var show = function (n) { lenses.forEach(function (l, i) { l.classList.toggle('on', i === n); }); };
        tour.style.setProperty('--stops', lenses.length);
        tour.classList.add('live');
        show(0);
        var watcher = new IntersectionObserver(function (seen) {
            seen.forEach(function (e) { if (e.isIntersecting) show(texts.indexOf(e.target)); });
        }, { rootMargin: '-45% 0px -45% 0px' });
        texts.forEach(function (t) { watcher.observe(t); });
    });

    // Customer reviews: a looping row with the middle card lit up
    $$('.voice-wall').forEach(function (wall) {
        var cards = $$('figure', wall), nav = wall.nextElementSibling, dots = $$('.voice-dots button', nav);
        var n = cards.length, half = Math.floor(n / 2), now = 0, timer = 0, from = null, moved = false;
        var at = cards.map(function (c, i) { return i > half ? i - n : i; });
        var paint = function () {
            cards.forEach(function (c, i) {
                c.style.setProperty('--at', at[i]);
                c.classList.toggle('on', at[i] === 0);
                c.classList.toggle('off', Math.abs(at[i]) >= half);
            });
            dots.forEach(function (d, i) { if (i === now) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
        };
        var step = function (dir) {
            // The hidden card at the end hops to the other side first
            cards.forEach(function (c, i) {
                if (at[i] !== -half * dir) return;
                at[i] = half * dir;
                c.style.transition = 'none';
                c.style.setProperty('--at', at[i]);
                c.getBoundingClientRect();
                c.style.transition = '';
            });
            at = at.map(function (a) { return a - dir; });
            now = (now + dir + n) % n;
            paint();
        };
        var go = function (by) { for (; by; by -= Math.sign(by)) step(Math.sign(by)); };
        var pause = function () { clearInterval(timer); timer = 0; };
        var play = function () { if (!still && !timer) timer = setInterval(function () { if (!document.hidden) step(1); }, 5000); };

        wall.classList.add('deck');
        wall.scrollLeft = 0;
        nav.hidden = false;
        paint();
        $$('[data-step]', nav).forEach(function (b) { b.addEventListener('click', function () { step(+b.dataset.step); }); });
        dots.forEach(function (d, i) { d.addEventListener('click', function () { go(at[i]); }); });
        cards.forEach(function (c, i) { c.addEventListener('click', function () { if (!moved) go(at[i]); }); });
        wall.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowRight') step(1); else if (e.key === 'ArrowLeft') step(-1); else return;
            e.preventDefault();
        });
        wall.addEventListener('dragstart', function (e) { e.preventDefault(); });
        wall.addEventListener('pointerdown', function (e) { from = e.clientX; moved = false; });
        window.addEventListener('pointerup', function (e) {
            if (from === null) return;
            var by = e.clientX - from;
            from = null;
            if (Math.abs(by) > 40) { moved = true; step(by < 0 ? 1 : -1); }
        });
        window.addEventListener('pointercancel', function () { from = null; });
        var section = wall.closest('section');
        section.addEventListener('pointerenter', pause);
        section.addEventListener('pointerleave', play);
        section.addEventListener('focusin', pause);
        section.addEventListener('focusout', play);
        play();
    });

    // Video loads only when asked for
    $$('.video[data-youtube]').forEach(function (b) {
        b.addEventListener('click', function () {
            var box = document.createElement('div'), f = document.createElement('iframe');
            box.className = 'video';
            box.style.background = 'url("' + b.querySelector('img').src + '") center / cover'; // cover stays until the player loads
            f.src = 'https://www.youtube-nocookie.com/embed/' + b.dataset.youtube + '?autoplay=1&rel=0&playsinline=1&loop=1&playlist=' + b.dataset.youtube;
            f.referrerPolicy = 'strict-origin-when-cross-origin';
            f.title = b.getAttribute('aria-label');
            f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            box.appendChild(f);
            b.replaceWith(box);
            f.focus();
        });
    });

    // Login: show or hide the password
    $$('.secret button').forEach(function (b) {
        var field = document.getElementById(b.getAttribute('aria-controls'));
        b.addEventListener('click', function () {
            var show = field.type === 'password';
            field.type = show ? 'text' : 'password';
            b.setAttribute('aria-pressed', show);
        });
    });

    // Category chips (products)
    $$('.chips').forEach(function (chips) {
        var items = $$('[data-cat]', document.getElementById(chips.dataset.for));
        var tabs = $$('button', chips), list = document.getElementById(chips.dataset.for);
        // Park the highlight under the chosen tab and keep that tab in view
        var mark = function () {
            var on = tabs.filter(function (b) { return b.getAttribute('aria-pressed') === 'true'; })[0];
            if (!on) return;
            chips.style.setProperty('--x', on.offsetLeft + 'px');
            chips.style.setProperty('--w', on.offsetWidth + 'px');
            chips.scrollTo({ left: on.offsetLeft - (chips.clientWidth - on.offsetWidth) / 2, behavior: still ? 'auto' : 'smooth' });
        };
        var pick = function (cat) {
            tabs.forEach(function (b) { b.setAttribute('aria-pressed', b.value === cat); });
            items.forEach(function (i) { i.hidden = cat !== 'all' && i.dataset.cat !== cat; });
            mark();
        };
        new ResizeObserver(mark).observe(chips);
        if (document.fonts) document.fonts.ready.then(mark);
        chips.addEventListener('click', function (e) {
            var b = e.target.closest('button');
            if (!b) return;
            pick(b.value);
            // Far down the page, go back to where the results start
            var under = chips.getBoundingClientRect().bottom + 20, top = list.getBoundingClientRect().top;
            if (top < under) window.scrollBy({ top: top - under, behavior: 'instant' });
        });
        var fromHash = function () {
            var m = location.hash.match(/^#cat-(.+)$/);
            if (m && $$('button', chips).some(function (b) { return b.value === m[1]; })) pick(m[1]);
        };
        window.addEventListener('hashchange', fromHash);
        fromHash();
    });

    // Blog categories: a side panel, or a dropdown on small screens
    $$('.cats').forEach(function (panel) {
        var list = document.getElementById(panel.dataset.for), items = $$('[data-cat]', list);
        var box = panel.querySelector('.cats-list'), options = $$('button', box), opener = panel.querySelector('.cats-toggle');
        var open = function (on) { opener.setAttribute('aria-expanded', on); };
        var isOpen = function () { return opener.getAttribute('aria-expanded') === 'true'; };
        var pick = function (cat) {
            var on = options.filter(function (b) { return b.value === cat; })[0];
            if (!on) return;
            options.forEach(function (b) { b.setAttribute('aria-pressed', b === on); });
            items.forEach(function (i) { i.hidden = cat !== 'all' && i.dataset.cat !== cat; });
            opener.querySelector('b').textContent = on.querySelector('span').textContent;
            // Keep the choice visible in a long list
            if (on.offsetTop < box.scrollTop || on.offsetTop + on.offsetHeight > box.scrollTop + box.clientHeight) box.scrollTop = on.offsetTop - 60;
        };
        opener.addEventListener('click', function () { open(!isOpen()); });
        box.addEventListener('click', function (e) {
            var b = e.target.closest('button');
            if (!b) return;
            pick(b.value);
            if (isOpen()) { open(false); opener.focus({ preventScroll: true }); }
            // Far down the page, go back to where the posts start
            var side = panel.getBoundingClientRect(), top = list.getBoundingClientRect().top;
            var under = list.getBoundingClientRect().left > side.left ? 112 : side.bottom + 20;
            if (top < under) window.scrollBy({ top: top - under, behavior: 'instant' });
        });
        document.addEventListener('click', function (e) { if (!panel.contains(e.target)) open(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen()) { open(false); opener.focus(); } });
        var fromHash = function () {
            var m = location.hash.match(/^#cat-(.+)$/);
            if (m) pick(m[1]);
        };
        window.addEventListener('hashchange', fromHash);
        fromHash();
    });

    // Sunlight moving on shallow water; the pointer leaves ripples
    var VERT = 'attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}';
    var FRAG = [
        'precision mediump float;uniform vec2 r;uniform float t;uniform vec3 m;',
        'float net(vec2 p,float s){',
        '  for(int i=1;i<5;i++){float f=float(i);',
        '    p.x+=.55/f*sin(f*1.7*p.y+s*.55+f*1.3);p.y+=.55/f*cos(f*1.5*p.x+s*.42+f*2.1);}',
        '  return 1.-abs(sin(p.x*1.1+p.y));}',
        'void main(){',
        '  vec2 u=gl_FragCoord.xy/r.y,q=u*4.2;',
        '  float d=distance(u,m.xy),w=m.z*sin(d*46.-t*7.)*exp(-d*7.);',
        '  q+=w*.35;',
        '  float c=pow(net(q,t),7.)*.75+pow(net(q*1.45+4.,t*1.15),9.)*.5;',
        '  float x=gl_FragCoord.x/r.x,y=gl_FragCoord.y/r.y;',
        '  vec3 a=mix(vec3(.60,.83,.96),vec3(.86,.95,.99),smoothstep(0.,1.,y*.75+x*.25));',
        '  gl_FragColor=vec4(mix(a,vec3(1.),clamp(c,0.,1.)*.8),1.);}'
    ].join('\n');
    $$('canvas.pool').forEach(function (canvas) {
        var gl = canvas.getContext('webgl', { antialias: false, alpha: false, powerPreference: 'low-power' });
        if (!gl) return;
        var make = function (type, src) { var s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s); return s; };
        var prog = gl.createProgram();
        gl.attachShader(prog, make(gl.VERTEX_SHADER, VERT));
        gl.attachShader(prog, make(gl.FRAGMENT_SHADER, FRAG));
        gl.linkProgram(prog);
        if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) { canvas.hidden = true; return; }
        gl.useProgram(prog);
        gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
        var loc = gl.getAttribLocation(prog, 'p');
        gl.enableVertexAttribArray(loc);
        gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
        var uR = gl.getUniformLocation(prog, 'r'), uT = gl.getUniformLocation(prog, 't'), uM = gl.getUniformLocation(prog, 'm');
        var box = canvas.parentNode, mx = .5, my = .5, force = 0, raf = 0, visible = false;
        var draw = function (now) {
            gl.uniform1f(uT, 12 + now / 2400);
            gl.uniform3f(uM, mx, my, force);
            force *= .965;
            gl.drawArrays(gl.TRIANGLES, 0, 3);
        };
        var loop = function (now) { draw(now); raf = visible ? requestAnimationFrame(loop) : 0; };
        var size = function () {
            var k = Math.min(1, 1100 / Math.max(box.clientWidth, 1));
            canvas.width = Math.max(1, box.clientWidth * k);
            canvas.height = Math.max(1, box.clientHeight * k);
            gl.viewport(0, 0, canvas.width, canvas.height);
            gl.uniform2f(uR, canvas.width, canvas.height);
            draw(still ? 0 : performance.now());
        };
        new ResizeObserver(size).observe(box);
        if (still) return;
        box.addEventListener('pointermove', function (e) {
            var b = canvas.getBoundingClientRect();
            mx = (e.clientX - b.left) / b.height;
            my = 1 - (e.clientY - b.top) / b.height;
            force = Math.min(1, force + .12);
        }, { passive: true });
        new IntersectionObserver(function (e) {
            visible = e[0].isIntersecting;
            if (visible && !raf) raf = requestAnimationFrame(loop);
        }).observe(canvas);
    });
})();
