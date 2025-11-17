<?php
$portfolio = json_decode(json_encode([
    [
        'category' => 'Conference',
        'title' => 'G20 Summit 2022',
        'location' => 'Grand Hyatt Bali',
        'image' => 'media-placeholder.jpg'
    ],
    [
        'category' => 'Summit',
        'title' => 'World Water Forum 2023',
        'location' => 'Intercontinental Bali',
        'image' => 'media-placeholder.jpg'
    ],
    [
        'category' => 'Sport Event',
        'title' => 'Maybank Bali Marathon',
        'location' => 'Taman Bagawan',
        'image' => 'media-placeholder.jpg'
    ],
    [
        'category' => 'Festival',
        'title' => 'Burning Beach Festival',
        'location' => 'Mari Beach Club',
        'image' => 'media-placeholder.jpg'
    ],
    [
        'category' => 'Corporate',
        'title' => 'BTN Legal Conference',
        'location' => 'Westin Resort',
        'image' => 'media-placeholder.jpg'
    ],
    [
        'category' => 'Conference',
        'title' => 'MDRT Maestros Bali',
        'location' => 'Westin',
        'image' => 'media-placeholder.jpg'
    ]
]));
?>


<section id="portfolio">
    <div class="container-global portfolio-container">
        <div class="content">
            <header class="header">
                <span class="pill">portfolio</span>
                <h2 class="title">Featured Visual Projects</h2>
                <p class="description">A selection of stages and stories brought to life.</p>
            </header>

            <main class="card-wrapper">
                <?php foreach ($portfolio as $port): ?>
                    <article class="port-card">
                        <div class="image"></div>
                        <div class="description-wrapper">
                            <span class="pill"><?= $port->category ?></span>
                            <h3 class="title"><?= $port->title ?></h3>
                            <p class="description"><?= $port->location ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </main>

            <footer class="footer">
                <a href="#" class="cta-btn">View All Portofolio <i class="fa-solid fa-arrow-right"></i></a>
            </footer>
        </div>
    </div>
</section>