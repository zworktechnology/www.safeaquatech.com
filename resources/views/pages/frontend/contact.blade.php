@extends('layouts.site')

@push('head')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush

@section('content')
    <x-site.page-hero title="Contact" />

    <section class="section services">
        <div class="wrap">
            <h2 class="center">If you have any query, don't hesitate to contact us</h2>
            <ul class="tiles">
                <li><x-site.icon name="phone" /><div><a href="tel:+919344330043">+91 93443 30043</a></div></li>
                <li><x-site.icon name="mail" /><div><a href="mailto:safeaquatech@gmail.com">safeaquatech@gmail.com</a><a href="mailto:info@safeaquatech.com">info@safeaquatech.com</a></div></li>
                <li><x-site.icon name="pin" /><span>Patel Complex, R.C.B.W.School, Near Old R.T.O.Office, Mannarpuram, Tiruchirapalli.</span></li>
                <li><x-site.icon name="clock" /><span>Mon - Sat - <span class="nowrap">10.00 am - 7.00 pm</span></span></li>
            </ul>
            <div class="contact-grid">
                <form class="form contact_form panel" method="POST" action="{{ route('contact.store') }}" autocomplete="on">
                    @csrf
                    <label class="half"><x-site.icon name="user" /><span>Full Name <i>*</i></span><input name="name" placeholder=" " autocomplete="name" required value="{{ old('name') }}"></label>
                    <label class="half"><x-site.icon name="mail" /><span>Email <i>*</i></span><input name="email" placeholder=" " type="email" autocomplete="email" required value="{{ old('email') }}"></label>
                    <label class="half"><x-site.icon name="phone" /><span>Phone Number <i>*</i></span><input name="phone" placeholder=" " type="tel" autocomplete="tel" required value="{{ old('phone') }}"></label>
                    <label class="half"><x-site.icon name="pen" /><span>Subject <i>*</i></span><input name="subject" placeholder=" " required value="{{ old('subject') }}"></label>
                    <label><x-site.icon name="chat" /><span>How can we help you? <i>*</i></span><textarea name="message" placeholder=" " required>{{ old('message') }}</textarea></label>

                    @error('captcha')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                    @error('submit')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                    <p class="form-error" id="contact-error" role="alert" hidden>Security check failed. Please try again.</p>

                    <!-- Invisible Turnstile (appears only if Cloudflare needs interaction) — runs on submit -->
                    <div id="turnstile-widget" class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"
                        data-size="flexible" data-appearance="interaction-only" data-execution="execute" data-response-field="false" data-callback="onTurnstileSuccess"
                        data-error-callback="onTurnstileError" data-expired-callback="onTurnstileExpired"></div>
                    <input type="hidden" name="cf-turnstile-response" id="cf-turnstile-token">

                    <button class="btn btn-primary" type="submit" id="contact-submit-btn">Send Message</button>
                </form>
                <div class="map panel">
                    <iframe title="Safe Aqua Tech on Google Maps" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.295919319873!2d78.68609090998632!3d10.788632489316544!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3baaf53b6dbb6b8b%3A0x6c6bb258bff85bd5!2sSAFE%20AQUA%20TECH%20-%20water%20purifier%2C%20commercial%20water%20plant%2C%20water%20softener%20dealers%2Csuppliers%20in%20trichy!5e0!3m2!1sen!2sin!4v1691306296906!5m2!1sen!2sin" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Same Turnstile flow as the ads page: the widget reports back through named callbacks.
        var pendingToken = null;
        function settleToken(method, value) {
            if (pendingToken) { pendingToken[method](value); pendingToken = null; }
        }
        function onTurnstileSuccess(token) { settleToken('resolve', token); }
        function onTurnstileError() { settleToken('reject', new Error('error')); }
        function onTurnstileExpired() { settleToken('reject', new Error('expired')); }

        document.querySelector('.contact_form').addEventListener('submit', async function (event) {
            event.preventDefault();
            const form = this;
            const btn = document.getElementById('contact-submit-btn');
            const error = document.getElementById('contact-error');
            btn.disabled = true;
            btn.textContent = 'Verifying…';
            error.hidden = true;
            try {
                document.getElementById('cf-turnstile-token').value = await new Promise(function (resolve, reject) {
                    pendingToken = { resolve: resolve, reject: reject };
                    turnstile.reset('#turnstile-widget');
                    turnstile.execute('#turnstile-widget');
                });
                form.submit();
            } catch (e) {
                btn.textContent = 'Send Message';
                btn.disabled = false;
                error.hidden = false;
            }
        });
    </script>
@endpush
