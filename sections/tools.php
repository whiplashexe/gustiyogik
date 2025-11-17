<?php
$tools = json_decode(json_encode([
    ['title' => 'After Effect', 'icon' => 'https://jwc.gotra-resources.my.id/web-upload/1761799849-30-10-2025-qaCZPdRxOQgKsYuBwlWSjX3tJ2LyANGU.webp'],
    ['title' => 'Resolume Arena/Avenue', 'icon' => 'https://jwc.gotra-resources.my.id/web-upload/1761799849-30-10-2025-sSbO3AWeoLwqv9EG26f5kRIgD7KMcarQ.webp'],
    ['title' => 'vMix', 'icon' => 'https://jwc.gotra-resources.my.id/web-upload/1761897948-31-10-2025-Oic1DAR79ytqkBGxgNlzTQuXoC4SaPmh.webp'],
]))
?>

<section id="tools">
    <div class="container-global tools-container">
        <div class="content">
            <header class="header">
                <span class="pill">Powered by</span>
                <h2 class="title">Industry-Standard Technology</h2>
                <p class="description">Professional software and hardware for flawless delivery on any stage.</p>
            </header>

            <main class="card-wrapper">
                <?php foreach ($tools as $tool): ?>
                    <article class="tool-card">
                        <img src="<?= $tool->icon ?>" alt="<?= $tool->title ?>" class="image">
                        <h3 class="title"><?= $tool->title ?></h3>
                    </article>
                <?php endforeach; ?>
            </main>
        </div>
    </div>
</section>