<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- TYPED -->
    <script defer src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>

    <!-- LENIS -->
    <script defer src="https://unpkg.com/lenis@1.3.13/dist/lenis.min.js"></script>

    <!-- JQUERY -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- SLICK -->
    <script defer src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">


    <!-- FRAMER MOTION -->
    <script src="https://cdn.jsdelivr.net/npm/motion@latest/dist/motion.js"></script>


    <!-- FONTAWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- SLICK -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

    <link rel="stylesheet" href="./css/index.css">
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/slider.css">
    <link rel="stylesheet" href="./css/features.css">
    <link rel="stylesheet" href="./css/profile.css">
    <link rel="stylesheet" href="./css/services.css">
    <link rel="stylesheet" href="./css/portfolio.css">
    <link rel="stylesheet" href="./css/projects.css">
    <link rel="stylesheet" href="./css/brands.css">
    <link rel="stylesheet" href="./css/tools.css">
    <link rel="stylesheet" href="./css/review.css">
    <link rel="stylesheet" href="./css/cta.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/cta-btn.css">
    <link rel="stylesheet" href="./manual-css/language.css">


</head>

<body>
    <?php include "sections/header.php" ?>
    <?php include "sections/slider.php" ?>
    <?php include "sections/features.php" ?>
    <?php include "sections/profile.php" ?>
    <?php include "sections/services.php" ?>
    <?php include "sections/portfolio.php" ?>
    <?php include "sections/projects.php" ?>
    <?php include "sections/brands.php" ?>
    <?php include "sections/tools.php" ?>
    <?php include "sections/review.php" ?>
    <?php include "sections/cta.php" ?>
    <?php include "sections/footer.php" ?>




    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const lenis = new Lenis({
                autoRaf: true,
            });
        })
    </script>

</body>

</html>