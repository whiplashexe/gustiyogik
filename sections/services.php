<section id="services" class="services-desktop">
    <div class="container-global services-container">
        <div class="content">
            <header class="header">
                <span class="pill">services</span>
                <h2 class="title">multimedia services</h2>
                <p class="description">from stage visuals to broadcast operations — an end-to-end visual experience for
                    your event.</p>
            </header>
            <div class="sticky-section">
                <div class="image-column">
                    <div class="image-wrapper" id="imageWrapper"></div>
                </div>
                <div class="content-column" id="contentColumn"></div>
            </div>
        </div>
    </div>
</section>

<script>
    const {
        animate,
        scroll,
        inView
    } = Motion
</script>

<script type="module">
    const items = [{
            image: 'https://jwc.gotra-resources.my.id/web-upload/1761965307-01-11-2025-GbvK23inBQH7yVsaoxg0FjIpdMCT1EPk.webp',
            title: 'Visual Jockey (VJ)',
            description: 'Immersive real-time visuals synchronized with DJ sets, light, laser and live acts',
            cover: "https://jwc.gotra-resources.my.id/web-upload/1761986021-01-11-2025-Nu1CL8GmtEckSUODe2snKbWXA6y7r0hq.webp",
        },
        {
            icon: 'fa-solid fa-video',
            title: 'Streaming & Multicam',
            description: 'Professional hybrid event broadcast with switching, graphics, and recording.',
            cover: "https://jwc.gotra-resources.my.id/web-upload/1761986021-01-11-2025-TZO6vuNgsCdtpq2jyKLw4XGPoVhfmS1R.webp"
        },
        {
            icon: 'fa-solid fa-layer-group',
            title: 'Motion Graphic & Mapping',
            description: 'Custom motion assets and projection/video mapping for events and installations.',
            cover: "https://jwc.gotra-resources.my.id/web-upload/1761986020-01-11-2025-8ufFR7IErmCoX3xG2KOw1LbMjpzneH0c.webp"
        },
        {
            icon: 'fa-solid fa-lightbulb',
            title: 'Multimedia & Lighting Support',
            description: 'Playback operation, cueing, and tech coordination with AV & lighting vendors.',
            cover: "https://jwc.gotra-resources.my.id/web-upload/1761986020-01-11-2025-6ZFxunGPlRty2bAzIa81Mo9Yi5XOWpN3.webp"
        }
    ];

    const contentColumn = document.getElementById('contentColumn');
    items.forEach((item, index) => {
        const block = document.createElement('div');
        block.className = 'content-block';
        block.setAttribute('data-index', index);
        block.innerHTML = `
                <div class="logo-icon-wrapper">
                ${item.icon !== undefined ? (`<i class="${item.icon} icon"></i>`) : ''}
                ${item.image !== undefined ? (`<img class="image" src="${item.image}">`) : ''}
                </div>
                <h3 class="title">${item.title}</h3>
                <p class="description">${item.description}</p>
            `;
        contentColumn.appendChild(block);
    });

    const imageWrapper = document.getElementById('imageWrapper');
    items.forEach((item, index) => {
        const img = document.createElement('img');
        img.src = item.cover;
        img.alt = item.title;
        img.className = 'sticky-image';
        img.id = `image-${index}`;
        img.style.opacity = index === 0 ? '1' : '0';
        img.style.zIndex = items.length - index;
        imageWrapper.appendChild(img);
    });


    let currentIndex = 0;

    const contentBlocks = document.querySelectorAll('.content-block');

    contentBlocks.forEach((block, index) => {
        inView(block, (info) => {
            animate(block, {
                opacity: [0.6, 1],
                scale: [0.95, 1]
            }, {
                duration: 0.4,
                easing: 'ease-out'
            });

            if (currentIndex !== index) {
                const oldImage = document.getElementById(`image-${currentIndex}`);
                const newImage = document.getElementById(`image-${index}`);

                animate(oldImage, {
                    opacity: 0,
                    scale: 1.1
                }, {
                    duration: 0.6,
                    easing: 'ease-in-out'
                });

                animate(newImage, {
                    opacity: 1,
                    scale: [1.1, 1]
                }, {
                    duration: 0.6,
                    easing: 'ease-in-out'
                });

                currentIndex = index;
            }

            return () => {
                animate(block, {
                    opacity: 0.6,
                    scale: 0.95
                }, {
                    duration: 0.3
                });
            };
        }, {
            amount: 0.5
        });
    });

    const stickySection = document.querySelector('.sticky-section');
    items.forEach((item, index) => {
        const img = document.getElementById(`image-${index}`);
        scroll(animate(img, {
            scale: [1, 1.05, 1]
        }), {
            target: stickySection,
            offset: ['start start', 'end end']
        });
    });

    const hero = document.querySelector('.hero');
    scroll(animate(hero, {
        opacity: [1, 0],
        y: [0, -50]
    }), {
        target: hero,
        offset: ['start start', 'end start']
    });
</script>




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


<section id="services" class="services-mobile">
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