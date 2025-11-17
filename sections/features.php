<?php
$features = json_decode(json_encode([
    [
        'title' => 'Real-time visual performance with Resolume',
        'icon' => 'fa-solid fa-video'
    ],
    [
        'title' => 'Hybrid event streaming & multicam switching',
        'icon' => 'fa-solid fa-tower-broadcast'
    ],
    [
        'title' => 'Custom motion graphics & projection mapping',
        'icon' => 'fa-solid fa-bezier-curve'
    ],
    [
        'title' => 'AV & lighting vendor coordination and cueing',
        'icon' => 'fa-solid fa-lightbulb'
    ],
]));

?>

<section id="features">
    <div class="features-container container-global">
        <div class="content">
            <?php foreach ($features as $feat): ?>
            <article class="feature-card">
                <i class="<?= $feat->icon ?> icon"></i>
                <h4 class="title"><?= $feat->title ?></h4>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#features .content').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: false,
        dots: false,
        autoplay: true,
        autoplaySpeed: 2000,
        responsive: [{
            breakpoint: 768,
            settings: {
                slidesToShow: 1
            }
        }]
    })
})
</script>