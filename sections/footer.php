
<footer id="footer">
    <div class="container-global footer-container">
        <div class="content">
            <div class="logo-wrapper">
                <div class="logo">
                    <img src="https://jwc.gotra-resources.my.id/web-upload/1761298193-24-10-2025-6cUnLCJNpS9s30DByhFtxlOaGRizH5A1.webp"
                        alt="logo">
                </div>
                <p class="description">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo temporibus ad ipsam ducimus laborum
                    atque ut, illo, perferendis,
                </p>
            </div>
            <div class="info-wrapper">
                <div class="section">
                    <h3 class="title">Useful Links</h3>
                    <div class="item-wrapper links">
                        <a href="" class="item">Home</a>
                        <a href="" class="item">Lorem</a>
                        <a href="" class="item">Ipsum</a>
                        <a href="" class="item">Dolor</a>
                    </div>
                </div>
                <div class="section">
                    <h3 class="title">Contact Me</h3>
                    <div class="item-wrapper links">
                        <a href="" class="item">Home</a>
                        <a href="" class="item">Lorem</a>
                        <a href="" class="item">Ipsum</a>
                        <a href="" class="item">Dolor</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div class="container-global">
            <p class="text">
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Distinctio, similique?
            </p>
        </div>
    </div>
</footer>


<div id="google_translate_element"></div>

<div class="language-selector">
    <button class="language-btn" id="langBtn">
        <span id="currentLang">English</span>
    </button>
    <div class="language-dropdown" id="langDropdown">
        <div class="language-option active" data-lang="en" data-name="English">
            <span class="flag">🇬🇧</span>
            <span>English</span>
        </div>
        <div class="language-option" data-lang="id" data-name="Indonesian">
            <span class="flag">🇮🇩</span>
            <span>Indonesian</span>
        </div>
    </div>
</div>


<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,id',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const langBtn = document.getElementById('langBtn');
        const langDropdown = document.getElementById('langDropdown');
        const currentLangSpan = document.getElementById('currentLang');
        const languageOptions = document.querySelectorAll('.language-option');

        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown.classList.toggle('show');
        });

        document.addEventListener('click', () => {
            langDropdown.classList.remove('show');
        });

        langDropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        languageOptions.forEach(option => {
            option.addEventListener('click', () => {
                const lang = option.dataset.lang;
                const name = option.dataset.name;

                languageOptions.forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');
                currentLangSpan.textContent = name;
                langDropdown.classList.remove('show');
                changeLanguage(lang);
            });
        });

        function changeLanguage(lang) {
            const interval = setInterval(() => {
                const selectElement = document.querySelector('.goog-te-combo');
                if (selectElement) {
                    selectElement.value = lang;
                    selectElement.dispatchEvent(new Event('change'));
                    clearInterval(interval);
                }
            }, 500);
        }

    });
</script>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
                pageLanguage: 'en'
            },
            'google_translate_element'
        );
    }
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
</script>