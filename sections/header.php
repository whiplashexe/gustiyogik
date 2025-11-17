<header id="header">
    <div class="container-global header-container">
        <div class="content">

            <a href="#" class="logo">
                <img src="https://jwc.gotra-resources.my.id/web-upload/1761298193-24-10-2025-6cUnLCJNpS9s30DByhFtxlOaGRizH5A1.webp"
                    alt="logo">
            </a>

            <div class="navs">
                <a href="" class="nav-link">Lorem</a>
                <a href="" class="nav-link">Lorem</a>
                <a href="" class="nav-link">Lorem</a>
                <a href="" class="nav-link">Lorem</a>
                <a href="" class="nav-link">Lorem</a>

                <a class="cta-btn" href="">Contact Me</a>
            </div>

            <button class="hamburger">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>
    </div>
</header>

<div id="hamburger-content">
    <header class="header">
        <a href="#" class="logo">
            <img src="https://jwc.gotra-resources.my.id/web-upload/1761298193-24-10-2025-6cUnLCJNpS9s30DByhFtxlOaGRizH5A1.webp"
                alt="logo">
        </a>

        <button class="hamburger-close">
            <i class="fa-solid fa-x"></i>
        </button>
    </header>

    <main class="content">
        <a href="" class="nav-link">Menu 1</a>
        <a href="" class="nav-link">Menu 1</a>
        <a href="" class="nav-link">Menu 1</a>
        <a href="" class="nav-link">Menu 1</a>
        <a href="" class="nav-link">Menu 1</a>
        <a href="" class="nav-link">Menu 1</a>
        <a href="" class="nav-link">Menu 1</a>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hamburgerBtn = document.querySelector('#header .hamburger')
        const hamburgerBtnClose = document.querySelector('#hamburger-content .hamburger-close')
        const hamburgerContent = document.querySelector('#hamburger-content')

        hamburgerBtn.addEventListener('click', () => {
            hamburgerContent.style.display = 'flex'
        })
        hamburgerBtnClose.addEventListener('click', () => {
            hamburgerContent.style.display = 'none'
        })
    })
</script>