@props(['years'])
<section class="section about">
    <div class="wrap split">
        <figure class="photo about-photo">
            <img src="{{ asset('assets/frontend/images/about/1.webp') }}" alt="Filling a glass with purified water" width="2448" height="1632" loading="lazy">
        </figure>
        <div>
            <h2>Empowering Well-being through Pure Water</h2>
            <p>Welcome to Safe Aqua Tech, where we open the door to a realm where purity, safety, and excellence unite to provide you with top-notch water purifying solutions. With a legacy spanning more than {{ $years }} years, we stand as pioneers in the water purifier industry, shaping new benchmarks for quality and innovation.</p>
            <div class="points">
                <div>
                    <x-site.icon name="drop" />
                    <h3>Empower a Healthier Lifestyle</h3>
                    <p>With a sense of pride and thankfulness, we've added to your health. Our journey presses on, fueled by the belief in making clean water universally accessible. Join hands with us, share in our mission, and foster a healthier future – one purified drop at a time.</p>
                </div>
                <div>
                    <x-site.icon name="filter" />
                    <h3>Witness the Transformation</h3>
                    <p>Experience the impact of over 8 years of dedication, expertise, and passion. Embrace water purification excellence through Safe Aqua Tech and embrace a life that's healthier and happier. Welcome to a domain where water becomes extraordinary, elevating your well-being.</p>
                </div>
            </div>
        </div>
    </div>
</section>
