<?php
$slider_images = json_decode(json_encode([
    ['img' => 'https://jwc.gotra-resources.my.id/web-upload/1762695312-09-11-2025-GnZ6kfBbXxQpozmdPN0V1R25cDhygHtl.webp'],
    ['img' => 'https://jwc.gotra-resources.my.id/web-upload/1762695309-09-11-2025-CtGYRu6dOyWKowjqS32FvBJIAsrlHekT.webp'],
    ['img' => 'https://jwc.gotra-resources.my.id/web-upload/1762695308-09-11-2025-WX8jceSPlZEB3DfTnFUHxwuONmVRbA5h.webp'],
    ['img' => 'https://jwc.gotra-resources.my.id/web-upload/1762695306-09-11-2025-sViAE7lN0qCFJkZnyX2uB8UQ5hxWcIvT.webp'],
    ['img' => 'https://jwc.gotra-resources.my.id/web-upload/1762695299-09-11-2025-LrolzPU4cRmyOg3Dhw52BQTqjbItYdCF.webp'],
]))
?>

<section id="slider">
    <img src="https://jwc.gotra-resources.my.id/web-upload/1761715904-29-10-2025-rAs2mwS9IDyG3LE1lCd0Yx5pWTMtZBqu.webp"
        alt="grid" class="grid">
    <img src="https://jwc.gotra-resources.my.id/web-upload/1761715244-29-10-2025-hu4vR7c9IMbzP65GEwxWtQYmLolNjrfD.webp"
        alt="gradient" class="gradient">
    <div class="container-global slider-container">
        <div class="content-wrapper">
            <span class="pill">GustiYogik</span>
            <h1 class="title">Crafting Immersive <span>Visual Worlds</span>. Where Light Meets Imagination.</h1>
            <p class="description">Immersive VJing, streaming & multicam, motion graphics, and video mapping for
                festivals,
                conferences, and
                corporate events.</p>
            <div class="cta">
                <a href="#" class="cta-btn">View Portofolio</a>
                <a href="#" class="cta-btn contact">Contact Me</a>
            </div>
        </div>
        <div class="image-wrapper">
            <?php foreach ($slider_images as $key => $image): ?>
            <div class="image">
                <img src="<?= $image->img ?>" alt="slider image">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#slider .image-wrapper').slick({
        speed: 5000,
        autoplay: true,
        autoplaySpeed: 0,
        centerMode: true,
        cssEase: 'linear',
        slidesToShow: 2,
        slidesToScroll: 1,
        variableWidth: false,
        infinite: true,
        initialSlide: 1,
        arrows: false,
        buttons: false
    })
})
</script>