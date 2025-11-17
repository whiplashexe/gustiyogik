<?php
$reviews_top = json_decode(json_encode([
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
]));

$reviews_bottom = json_decode(json_encode([
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
    ['message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad vero esse inventore'],
]))
?>


<section id="review">
    <div class="container-global review-container">
        <div class="content">
            <div class="card-wrapper">
                <div class="gradient gradient-left"></div>
                <div class="card-slick-wrapper">
                    <div class="card-slick slick-top">
                        <?php foreach ($reviews_top as $rev): ?>
                            <article class="rev-card">
                                <p class="message">
                                    <i class="fa-solid fa-quote-left"></i> <?= $rev->message ?>
                                </p>
                                <div class="user-wrapper">
                                    <div class="profile-img"></div>
                                    <div class="name-role">
                                        <h4 class="name">Test Name</h4>
                                        <p class="role">role</p>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <div class="card-slick slick-bottom">
                        <?php foreach ($reviews_bottom as $rev): ?>
                            <article class="rev-card">
                                <p class="message">
                                    <i class="fa-solid fa-quote-left"></i> <?= $rev->message ?>
                                </p>
                                <div class="user-wrapper">
                                    <div class="profile-img"></div>
                                    <div class="name-role">
                                        <h4 class="name">Test Name</h4>
                                        <p class="role">role</p>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="gradient gradient-right"></div>
            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        $('#review .card-wrapper .card-slick.slick-top').slick({
            speed: 10000,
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
            buttons: false,
            rtl: false
        })

        $('#review .card-wrapper .card-slick.slick-bottom').slick({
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
            buttons: false,
            rtl: true
        })
    })
</script>