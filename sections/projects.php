<?php
$projects = json_decode(json_encode([
    [
        'title' => 'PROJECT 01',
        'company' => 'Gusti Yogik',
        'items' => [
            ['title' => 'Hut Kutus Kutus ke-8 2021', 'location' => 'Gianyar'],
            ['title' => 'Penandatanganan SPJB Pupuk Bersubsidi Wilayah Timur tahun 2022', 'location' => 'Westin'],
            ['title' => 'Rapat Kerja Direktorat Operation 2022', 'location' => 'Mulia'],
            ['title' => 'Pelantikan Pengurus IMI Provinsi Bali 2021–2025', 'location' => 'Pelindo III Benoa'],
            ['title' => 'Bali Blockchain Conference', 'location' => 'BNDCC'],
            ['title' => 'Transformasi Struktural Perdagangan Dalam Pemulihan Ekonomi Nasional', 'location' => 'BNDCC'],
            ['title' => 'IPU 144th', 'location' => 'Westin'],
            ['title' => 'FULLMOON Launching', 'location' => 'Grand Hyatt']
        ],
        'images' => ['01.jpg', '02.jpg', '03.jpg']
    ],
    [
        'title' => 'PROJECT 02',
        'company' => 'Gusti Yogik',
        'items' => [
            ['title' => 'Rakernis Bareskrim T.A 2022', 'location' => 'Westin'],
            ['title' => 'Rakernis Peradi 2022', 'location' => 'The Stones'],
            ['title' => 'HANI BNN 2022', 'location' => 'BNDCC'],
            ['title' => 'Legal Conference Bank BTN 2022', 'location' => 'Hotel Nikko'],
            ['title' => 'Prost Fest 2022', 'location' => 'Mertasari'],
            ['title' => 'PICA Fest 2022', 'location' => 'Lap. Renon'],
            ['title' => 'Boeing Symposium', 'location' => 'Park Hyatt, Jakarta'],
            ['title' => 'MayBank Bali Marathon 2022', 'location' => 'Taman Bagawan'],
            ['title' => 'G20 ETWG & ETMM', 'location' => 'Grand Hyatt'],
            ['title' => 'G20 DIN', 'location' => 'Westin']
        ],
        'images' => ['01.jpg', '02.jpg', '03.jpg']
    ],
    [
        'title' => 'PROJECT 03',
        'company' => 'Gusti Yogik',
        'items' => [
            ['title' => 'Dealer Gathering AXIOO', 'location' => 'Merusaka'],
            ['title' => 'Konsolidasi Pasar Kerja KEMNAKER', 'location' => 'Four Point Ungasan'],
            ['title' => 'Economic Outlook Mandiri', 'location' => 'Anvaya'],
            ['title' => 'Temu Responden Bank Indonesia', 'location' => 'The Stones'],
            ['title' => 'Finer & Launching Gianyar Pay', 'location' => 'Gianyar'],
            ['title' => 'IPOC 2022', 'location' => 'Westin'],
            ['title' => 'Bali Jagadhita III', 'location' => 'Discover Mall'],
            ['title' => 'HERBALIFE NUTRITION RETREAT', 'location' => 'BNDCC'],
            ['title' => 'Gathering Hikvision', 'location' => 'Grand Hyatt'],
            ['title' => 'AIA iCAN IMTYAZ', 'location' => 'Anvaya']
        ],
        'images' => ['01.jpg', '02.jpg', '03.jpg']
    ],
    [
        'title' => 'PROJECT 04',
        'company' => 'Gusti Yogik',
        'items' => [
            ['title' => 'Gala Dinner OTO Group', 'location' => 'Kempinski'],
            ['title' => 'BALIGIVATION 2023', 'location' => 'Kantor Bank Indonesia'],
            ['title' => 'Sangfor 2023', 'location' => 'Grand Hyatt'],
            ['title' => 'Gala Dinner Tugu Insurance', 'location' => 'Hotel SereS Ubud'],
            ['title' => 'Wuling Dealer Conference 2023', 'location' => 'Hilton'],
            ['title' => 'Grand Opening Living World', 'location' => 'Living World'],
            ['title' => '18th Asia Media Summit', 'location' => 'Grand Hyatt'],
            ['title' => 'Youtube Short Gathering', 'location' => 'Café Del Mar'],
            ['title' => '10th World Water Forum 2023', 'location' => 'Intercontinental']
        ],
        'images' => ['01.jpg', '02.jpg', '03.jpg']
    ]
]));
?>

<section id="projects">
    <div class="container-global projects-container">
        <div class="content">
            <header class="header">
                <span class="pill">portfolio</span>
                <h2 class="title">Featured Visual Projects</h2>
                <p class="description">A selection of stages and stories brought to life.</p>
            </header>
            <div class="section-wrapper">
                <?php foreach ($projects as $key => $project): ?>
                    <article class="projects-card">
                        <div class="projects-header">
                            <h3 class="title">Projects #0<?= $key + 1 ?></h3>
                        </div>
                        <div class="projects-content">
                            <?php foreach ($project->items as $item): ?>
                                <div class="project-item">
                                    <h4 class="title"><?= $item->title ?></h4>
                                    <p class="location"><?= $item->location ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>