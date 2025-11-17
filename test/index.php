<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sticky Scroll with Framer Motion</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/framer-motion/11.0.8/dom.min.js"></script>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #fff;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 60px 20px;
    }

    .hero {
        text-align: center;
        margin-bottom: 100px;
    }

    .hero h1 {
        font-size: 4rem;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .sticky-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: start;
    }

    .content-column {
        display: flex;
        flex-direction: column;
        gap: 100vh;
        padding-top: 20vh;
        padding-bottom: 80vh;
    }

    .content-block {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 50px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        min-height: 400px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .content-block h2 {
        font-size: 3rem;
        margin-bottom: 30px;
        font-weight: 700;
    }

    .content-block p {
        font-size: 1.3rem;
        line-height: 1.8;
        opacity: 0.9;
    }

    .image-column {
        position: sticky;
        top: 100px;
        height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-wrapper {
        width: 100%;
        height: 100%;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        position: relative;
    }

    .sticky-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
    }

    @media (max-width: 968px) {
        .sticky-section {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .image-column {
            position: relative;
            top: 0;
            height: 60vh;
            order: -1;
        }

        .content-column {
            gap: 80vh;
            padding-top: 0;
            padding-bottom: 40vh;
        }

        .hero h1 {
            font-size: 2.5rem;
        }

        .content-block {
            padding: 40px;
        }

        .content-block h2 {
            font-size: 2rem;
        }

        .content-block p {
            font-size: 1.1rem;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="hero">
            <h1>Scroll to Discover</h1>
        </div>

        <div class="sticky-section">
            <div class="content-column" id="contentColumn"></div>

            <div class="image-column">
                <div class="image-wrapper" id="imageWrapper"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js"></script>
    <script>
    const {
        animate,
        scroll,
        inView
    } = Motion
    </script>

    <script type="module">
    // Your data
    const items = [{
            title: "Mountain Adventure",
            description: "Explore breathtaking peaks and valleys where nature's grandeur unfolds. Experience the serenity of alpine landscapes and discover hidden trails that lead to spectacular vistas.",
            image: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=1000&fit=crop"
        },
        {
            title: "Ocean Serenity",
            description: "Dive into crystal clear waters and witness the vibrant marine life beneath the waves. Feel the gentle rhythm of the ocean as it washes away all your worries and stress.",
            image: "https://images.unsplash.com/photo-1505142468610-359e7d316be0?w=800&h=1000&fit=crop"
        },
        {
            title: "Urban Dreams",
            description: "Navigate through bustling city streets where architecture meets innovation. Experience the energy of metropolitan life and discover the beauty in urban landscapes.",
            image: "https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?w=800&h=1000&fit=crop"
        }
    ];

    // Generate content blocks
    const contentColumn = document.getElementById('contentColumn');
    items.forEach((item, index) => {
        const block = document.createElement('div');
        block.className = 'content-block';
        block.setAttribute('data-index', index);
        block.innerHTML = `
                <h2>${item.title}</h2>
                <p>${item.description}</p>
            `;
        contentColumn.appendChild(block);
    });

    // Generate images
    const imageWrapper = document.getElementById('imageWrapper');
    items.forEach((item, index) => {
        const img = document.createElement('img');
        img.src = item.image;
        img.alt = item.title;
        img.className = 'sticky-image';
        img.id = `image-${index}`;
        img.style.opacity = index === 0 ? '1' : '0';
        img.style.zIndex = items.length - index;
        imageWrapper.appendChild(img);
    });

    // Track current active image
    let currentIndex = 0;

    // Animate content blocks and change images
    const contentBlocks = document.querySelectorAll('.content-block');

    contentBlocks.forEach((block, index) => {
        inView(block, (info) => {
            // Animate content block entrance
            animate(block, {
                opacity: [0.6, 1],
                scale: [0.95, 1]
            }, {
                duration: 0.4,
                easing: 'ease-out'
            });

            // Change image if needed
            if (currentIndex !== index) {
                const oldImage = document.getElementById(`image-${currentIndex}`);
                const newImage = document.getElementById(`image-${index}`);

                // Fade out old image
                animate(oldImage, {
                    opacity: 0,
                    scale: 1.1
                }, {
                    duration: 0.6,
                    easing: 'ease-in-out'
                });

                // Fade in new image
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
                // Fade out when leaving view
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

    // Add scroll-based zoom effect to current image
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

    // Parallax effect on hero
    const hero = document.querySelector('.hero');
    scroll(animate(hero, {
        opacity: [1, 0],
        y: [0, -50]
    }), {
        target: hero,
        offset: ['start start', 'end start']
    });
    </script>
</body>

</html>