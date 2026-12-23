(function () {
    'use strict';
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Header turns solid once the page moves
    var header = document.querySelector('.site-header');
    var onScroll = function () { header.classList.toggle('at-top', window.scrollY < 24); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Full-screen menu
    var toggle = document.querySelector('.nav-toggle'), nav = document.getElementById('site-nav');
    var setNav = function (open) {
        nav.classList.toggle('open', open);
        document.body.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', open);
    };
    toggle.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && nav.classList.contains('open')) { setNav(false); toggle.focus(); }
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

    // Services list changes the picture beside it
    var served = $$('.served-list a'), stage = $$('.served-stage img');
    served.forEach(function (a, i) {
        var show = function () {
            served.forEach(function (o) { o.classList.toggle('on', o === a); });
            stage.forEach(function (o, j) { o.classList.toggle('show', i === j); });
        };
        a.addEventListener('pointerenter', show);
        a.addEventListener('focus', show);
        if (!i) show();
    });

    // Reviews: faces pick the quote, swiping works too
    var track = document.querySelector('.voice-track');
    if (track) {
        var faces = $$('.faces button');
        faces.forEach(function (b, i) {
            b.addEventListener('click', function () {
                track.scrollTo({ left: i * track.clientWidth, behavior: still ? 'auto' : 'smooth' });
            });
        });
        track.addEventListener('scroll', function () {
            var now = Math.round(track.scrollLeft / track.clientWidth);
            faces.forEach(function (b, i) {
                if (i === now) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current');
            });
        }, { passive: true });
    }

    // Services page: mark the service being read
    var index = $$('.service-index a');
    if (index.length) {
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                index.forEach(function (a) {
                    if (a.hash === '#' + e.target.id) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
                });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        $$('.service').forEach(function (s) { spy.observe(s); });
    }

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
