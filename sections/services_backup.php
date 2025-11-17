<?php
$services = json_decode(json_encode([
    [
        'image' => 'https://jwc.gotra-resources.my.id/web-upload/1761965307-01-11-2025-GbvK23inBQH7yVsaoxg0FjIpdMCT1EPk.webp',
        'title' => 'Visual Jockey (VJ)',
        'description' => 'Immersive real-time visuals synchronized with DJ sets, light, laser and live acts'
    ],
    [
        'icon' => 'fa-solid fa-video',
        'title' => 'Streaming & Multicam',
        'description' => 'Professional hybrid event broadcast with switching, graphics, and recording.'
    ],
    [
        'icon' => 'fa-solid fa-layer-group',
        'title' => 'Motion Graphic & Mapping',
        'description' => 'Custom motion assets and projection/video mapping for events and installations.'
    ],
    [
        'icon' => 'fa-solid fa-lightbulb',
        'title' => 'Multimedia & Lighting Support',
        'description' => 'Playback operation, cueing, and tech coordination with AV & lighting vendors.'
    ]
]));
?>


<section id="services">
    <div class="container-global services-container">
        <div class="content">
            <header class="header">
                <span class="pill">services</span>
                <h2 class="title">multimedia services</h2>
                <p class="description">from stage visuals to broadcast operations — an end-to-end visual experience for
                    your event.</p>
            </header>
            <div class="card-wrapper">
                <?php foreach ($services as $service): ?>
                    <article class="service-card">
                        <?php if (!empty($service->image)): ?>
                            <img src="<?= $service->image ?>" class="image" alt="logo">
                        <?php endif; ?>

                        <?php if (!empty($service->icon)): ?>
                            <i class="<?= $service->icon ?> icon"></i>
                        <?php endif; ?>
                        <h3 class="title"><?= $service->title ?></h3>
                        <p class="description"><?= $service->description ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>