<?php
$brands = json_decode(json_encode([
    ['name' => 'Uniliver', 'img' => 'https://jwc.gotra-resources.my.id/web-upload/1761796983-30-10-2025-PtMkExZWgN3orl2VjHKiRJ478YBmQdCq.webp'],
    ['name' => 'Pertamina', 'img' => 'https://jwc.gotra-resources.my.id/web-upload/1761796982-30-10-2025-QysSpPrfJT3WaViZCgRUthnvF9e2kN8H.webp'],
    ['name' => 'Mybank', 'img' => 'https://jwc.gotra-resources.my.id/web-upload/1761796982-30-10-2025-vwq3ZVQHaWdSLchx62tMe1mYCiXgpkFr.webp'],
    ['name' => 'Bank Indonesia', 'img' => 'https://jwc.gotra-resources.my.id/web-upload/1761796981-30-10-2025-DrWKXJYyNeT71oFMEhiSZLvCa32Rt8c5.webp'],
    ['name' => 'Bank Btn', 'img' => 'https://jwc.gotra-resources.my.id/web-upload/1761796980-30-10-2025-LgsiHTaYuXUNRt1McbdFyorIKfBlE0mz.webp'],
]))
?>

<section id="brands">
    <div class="container-global brands-container">
        <div class="content">
            <header class="header">
                <span class="pill">Event Partner of Choice</span>
                <h2 class="title">Trusted to handle events</h2>
                <p class="description">As a proud member of AVJI <strong>(Asosiasi Visual Jockey Indonesia)</strong>,
                    bring years of
                    experience and a strong commitment to flawless event execution — earning the trust of clients across
                    every industry.</p>
            </header>
            <main class="card-wrapper">
                <img src="https://jwc.gotra-resources.my.id/web-upload/1762341438-05-11-2025-D4oRsdklL0MfQmh9GK32TIX8pq1ZWznS.webp"
                    alt="avji-logo" class="avji-logo">
                <!-- <div class="gradient gradient-left"></div>
                <div class="card-slick">
                    <?php foreach ($brands as $brand): ?>
                    <div class="img-wrapper">
                        <img src="<?= $brand->img ?>" alt="<?= $brand->name ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="gradient gradient-right"></div> -->
            </main>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#brands .card-wrapper .card-slick').slick({
        speed: 5000,
        autoplay: true,
        autoplaySpeed: 0,
        centerMode: true,
        cssEase: 'linear',
        slidesToShow: 1,
        slidesToScroll: 1,
        variableWidth: true,
        infinite: true,
        initialSlide: 1,
        arrows: false,
        buttons: false
    })
})
</script>