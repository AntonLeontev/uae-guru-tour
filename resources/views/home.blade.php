<!doctype html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" href="/favicon.ico" type="image/x-icon" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CoralTravel Турагентство Гуру Тур - Туры в Объединенные Арабские Эмираты</title>
    @vite(['resources/js/app.js', 'resources/scss/main.scss'])

	<!-- Yandex.Metrika counter -->
	<script type="text/javascript">
		(function(m,e,t,r,i,k,a){
			m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
			m[i].l=1*new Date();
			for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
			k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
		})(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=104269349', 'ym');

		ym(104269349, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", accurateTrackBounce:true, trackLinks:true});
	</script>
	<noscript><div><img src="https://mc.yandex.ru/watch/104269349" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
	<!-- /Yandex.Metrika counter -->
</head>

<body x-data>
    <!-- Hero Section -->
    <section id="top" class="hero">
        <!-- Video Background -->
        <div class="hero__background">
            <video class="hero__background-image" src="{{ Vite::asset('resources/video/emirates.mp4') }}" autoplay muted
                loop poster="{{ Vite::asset('resources/images/hero.webp') }}"></video>
            {{-- <img src="{{ Vite::asset('resources/images/hero-video-bg.png') }}" alt="Dubai skyline"
                class="hero__background-image" /> --}}
            <div class="hero__background-overlay"></div>
        </div>

        <!-- Header -->
        <header class="header container" :class="{ 'header--menu-open': isMenuOpen }" x-data="{ isMenuOpen: false }"
            @click.outside="isMenuOpen = false">
            <!-- Logo and Company Info -->
            <a href="#top" class="header__logo">
                <div class="header__logo-image">
                    <img src="{{ Vite::asset('resources/images/logo-5f0385.png') }}" alt="CoralTravel Logo" />
                </div>
                <div class="header__logo-text">CoralTravel</div>
                <div class="header__company-info">
                    <span class="header__company-text">Турагентство</span>
                    <span class="header__company-text">Guru Tour</span>
                </div>
            </a>

            <!-- Navigation -->
            <nav class="header__nav">
                <ul class="header__nav-list">
                    <li><a href="#about" class="header__nav-link">О нас</a></li>
                    <li><a href="#tours" class="header__nav-link">Примеры туров</a></li>
                    <li><a href="#places" class="header__nav-link">Лучшие места Эмиратов</a></li>
                    <li><a href="#advantages" class="header__nav-link">Почему мы?</a></li>
                    <li><a href="#team" class="header__nav-link">Команда</a></li>
                    <li><a href="#faq" class="header__nav-link">FAQ</a></li>
                </ul>
            </nav>

            <!-- Ratings -->
            <div class="header__ratings">
                <!-- 2GIS Rating -->
                <a class="header__rating" href="https://go.2gis.com/CWSe2" target="_blank">
                    <span class="header__rating-score">5.0</span>
                    <div class="header__rating-stars">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                    </div>
                    <div class="header__rating-icon">
                        <img src="{{ Vite::asset('resources/images/icons/2gis.svg') }}" alt="2gis">
                    </div>
                </a>

                <!-- Yandex Rating -->
                <a class="header__rating" href="" target="_blank">
                    <span class="header__rating-score">5.0</span>
                    <div class="header__rating-stars">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                            class="header__rating-star">
                    </div>
                    <div class="header__rating-icon">
                        <img src="{{ Vite::asset('resources/images/icons/yandex.svg') }}" alt="yandex">
                    </div>
                </a>
            </div>

            <button class="header__menu-button" @click="isMenuOpen = !isMenuOpen">
                <img src="{{ Vite::asset('resources/images/icons/burger.svg') }}" alt="menu"
                    class="header__menu-icon" x-show="!isMenuOpen">
                <img src="{{ Vite::asset('resources/images/icons/close.svg') }}" alt="menu"
                    class="header__menu-icon" x-show="isMenuOpen">
            </button>

            <div class="header__mobile-menu accordion-animation" :class="{ 'accordion-animation_active': isMenuOpen }">
                <div class="accordion-wrapper">
                    <nav class="header__mobile-nav">
                        <ul class="header__mobile-nav-list">
                            <li><a href="#about" class="header__mobile-nav-link" @click="isMenuOpen = false">О нас</a></li>
                            <li><a href="#tours" class="header__mobile-nav-link" @click="isMenuOpen = false">Примеры туров</a></li>
                            <li><a href="#places" class="header__mobile-nav-link" @click="isMenuOpen = false">Лучшие места Эмиратов</a></li>
                            <li><a href="#advantages" class="header__mobile-nav-link" @click="isMenuOpen = false">Почему мы?</a></li>
                            <li><a href="#team" class="header__mobile-nav-link" @click="isMenuOpen = false">Команда</a></li>
                            <li><a href="#faq" class="header__mobile-nav-link" @click="isMenuOpen = false">FAQ</a></li>
                        </ul>
                    </nav>

                    <div class="header__mobile-ratings">
                        <!-- 2GIS Rating -->
                        <a class="header__rating" href="https://go.2gis.com/CWSe2" target="_blank">
                            <span class="header__rating-score">5.0</span>
                            <div class="header__rating-stars">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                            </div>
                            <div class="header__rating-icon">
                                <img src="{{ Vite::asset('resources/images/icons/2gis.svg') }}" alt="2gis">
                            </div>
                        </a>

                        <!-- Yandex Rating -->
                        <a class="header__rating" href="https://yandex.ru/maps/org/coral_travel/202586051156/reviews/?ll=37.610074%2C55.723676&utm_content=more-reviews&utm_medium=reviews&utm_source=maps-reviews-widget&z=15" target="_blank">
                            <span class="header__rating-score">5.0</span>
                            <div class="header__rating-stars">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="header__rating-star">
                            </div>
                            <div class="header__rating-icon">
                                <img src="{{ Vite::asset('resources/images/icons/yandex.svg') }}" alt="yandex">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <div class="hero__content container">
            <!-- Hero Title -->
            <h1 class="hero__title">
                Подберём и организуем тур<br>
                в Эмираты с полным сопровождением без рисков
            </h1>

            <div class="hero__main">
                <!-- Left Side - CTA Card -->
                <div class="hero__cta">
                    <!-- Info Card -->
                    <div class="hero__info-card">
                        <div>
                            <h3 class="hero__info-title">Расскажите про отдых мечты</h3>
                            <p class="hero__info-text">
                                Отправим 3 варианта туров в течении 30 минут на WhatsApp. С картинками и ценами.
                            </p>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <a href="#form" class="hero__cta-button">
                        Хочу подборку за 30 минут!
                    </a>
                </div>

                <!-- Right Side - Features -->
                <div class="hero__features">
                    <!-- Feature Card -->
                    <div class="hero__feature-card">
                        <p class="hero__feature-text">
                            Снимем всю головную боль
                            по подбору и организации тура
                        </p>
                        <div class="hero__feature-icon">
                            <img src="{{ Vite::asset('resources/images/icons/star-icon.svg') }}" alt="Star" />
                        </div>
                    </div>

                    <!-- Steps Container -->
                    <div class="hero__steps-card">
                        <!-- Step 1 -->
                        <div class="hero__step">
                            <div class="hero__step-number">01</div>
                            <p class="hero__step-text">
                                Подберём тур, который подходит<br>
                                для вас на 100%
                            </p>
                        </div>

                        <!-- Divider -->
                        <div class="hero__step-divider"></div>

                        <!-- Step 2 -->
                        <div class="hero__step">
                            <div class="hero__step-number">02</div>
                            <p class="hero__step-text">
                                Надёжно организуем перелёты, трансферы, бронирование
                            </p>
                        </div>

                        <!-- Divider -->
                        <div class="hero__step-divider"></div>

                        <!-- Step 3 -->
                        <div class="hero__step">
                            <div class="hero__step-number">03</div>
                            <p class="hero__step-text">
                                Решим все вопросы и нюансы -<br>
                                до и во время тура
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="about" class="services">
        <!-- Decorative plane icon -->
        <div class="services__decoration">
            <div class="services__decoration-inner">
                <img src="{{ Vite::asset('resources/images/icons/plane.svg') }}" alt="plane"
                    class="services__decoration-icon">
            </div>
        </div>

        <div class="container">
            <!-- Section Header -->
            <div class="services__header">
                <h2 class="h2-title services__title">
                    Снимаем головную боль.<br>
                    Находим лучшие варианты, учитываем тонкости<br class="hidden md:block">
                    и готовим всё необходимое для перелёта
                </h2>
            </div>

            <!-- Cards Container -->
            <div class="services__cards">
                <!-- Card 1: Search Tours -->
                <div class="services__card services__card--wide">
                    <div class="services__card-header">
                        <h3 class="services__card-title">
                            Ищем самые подходящие<br>
                            для вас туры
                        </h3>
                        <div class="services__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/docs-icon.svg') }}" alt="docs">
                        </div>
                    </div>
                    <div class="services__card-content">
                        <h4 class="services__card-subtitle">Внимательно относимся к вашим потребностям по туру</h4>
                        <ul class="services__card-list">
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Первые 3 варианта через 30 минут после
                                    обращения</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Не бронируем "на авось" и не советуем туры, где всё
                                    плохо. Можем отговорить клиента, если видим вариант лучше</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Card 2: Trusted Operators -->
                <div class="services__card">
                    <div class="services__card-header">
                        <h3 class="services__card-title">
                            Бронируем туры только<br>
                            у лично проверенных туроператоров
                        </h3>
                        <div class="services__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/lock-icon.svg') }}" alt="lock">
                        </div>
                    </div>
                    <div class="services__card-content">
                        <h4 class="services__card-subtitle">В нашей базе 34 туроператора, с некоторыми работаем почти
                            20 лет</h4>
                        <ul class="services__card-list">
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Ищем отели и отдых, которые соответствуют вашим
                                    ожиданиям по уровню обслуживания</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Подбираем только те туры, в которых уверены на
                                    100%</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Card 3: Full Service -->
                <div class="services__card services__card--dark services__card--wide">
                    <div class="services__card-header">
                        <h3 class="services__card-title">
                            Берём всё на себя, чтобы вы не беспокоились ни о чём
                        </h3>
                        <div class="services__card-icon services__card-icon--check">
                            <img src="{{ Vite::asset('resources/images/icons/check-icon.svg') }}" alt="check">
                        </div>
                    </div>
                    <div class="services__card-content">
                        <h4 class="services__card-subtitle">Внимательно относимся к вашим потребностям по туру</h4>
                        <ul class="services__card-list">
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Документы</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Бронирование</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Трансферы</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Перелёты</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Решение вопросов с туроператорами</span>
                            </li>
                            <li class="services__card-item">
                                <div class="services__card-bullet"></div>
                                <span class="services__card-text">Решение вопросов с сопровождающей стороной</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative element at bottom -->
        <div class="services__bottom-decoration">
            <img src="{{ Vite::asset('resources/images/icons/decorative-element.svg') }}" alt="decorative">
        </div>
    </section>

    <!-- Tours Section -->
    <section id="tours" class="tours">
        <div class="container" x-data="{ open: false }">
            <!-- Section Title -->
            <h2 class="tours__title h2-title">Какие туры подобрали клиентам</h2>

            <!-- Cards Container -->
            <div class="tours__cards">
                <!-- Card 1 -->
                <div class="tours__card">
                    <!-- Client Request -->
                    <div class="tours__card-request">
                        <h3 class="tours__card-request-title">Запрос клиента</h3>
                        <ul class="tours__card-request-list">
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-rating">
                                    <div class="tours__card-request-bullet"></div>
                                    <span class="tours__card-request-text">Отель 5</span>
                                </div>
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="tours__card-request-star">
                            </li>
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-bullet"></div>
                                <span class="tours__card-request-text">Бюджет до 300 тыс. ₽</span>
                            </li>
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-bullet"></div>
                                <span class="tours__card-request-text">Пляжный отель на Фуджейре</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Review -->
                    <div class="tours__card-review">
                        <div class="tours__review">
                            <div class="tours__review-header">
                                <h4 class="tours__review-title">Отзыв</h4>
                                <div class="tours__review-rating">
                                    <span class="tours__review-score">5.0</span>
                                    <div class="tours__review-stars">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                    </div>
                                    <img src="{{ Vite::asset('resources/images/icons/2gis.svg') }}" alt="2GIS"
                                        class="tours__review-platform">
                                </div>
                            </div>
                            <p class="tours__review-text">
                                Отдыхали в мае 2024 в ОАЭ, тур приобретали в турагентстве Coral Travel. Поездкой и
                                организацией тура очень довольны. Встретили в аэропорту в зале, отправили в отель, отель
                                превзошел наши ожидания. Отельный гид обо всем рассказала, были на экскурсиях. Отношение
                                персонала супер! К дню рождения мужа преподнесли торт. Спасибо менеджеру Евгении за
                                организацию поездки. Турагентство рекомендую.
                            </p>
                        </div>

                        <!-- CTA Button -->
                        <a href="#form" class="tours__card-button">Хочу так же!</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="tours__card">
                    <div class="tours__card-request">
                        <h3 class="tours__card-request-title">Запрос клиента</h3>
                        <ul class="tours__card-request-list">
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-rating">
                                    <div class="tours__card-request-bullet"></div>
                                    <span class="tours__card-request-text">Отель в Дубае, 4-5</span>
                                </div>
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="tours__card-request-star">
                            </li>
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-bullet"></div>
                                <span class="tours__card-request-text">Бюджет 250-300 тыс. ₽</span>
                            </li>
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-bullet"></div>
                                <span class="tours__card-request-text">Интересная прогулка по городу</span>
                            </li>
                        </ul>
                    </div>
                    <div class="tours__card-review">
                        <div class="tours__review">
                            <div class="tours__review-header">
                                <h4 class="tours__review-title">Отзыв</h4>
                                <div class="tours__review-rating">
                                    <span class="tours__review-score">5.0</span>
                                    <div class="tours__review-stars">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                    </div>
                                    <img src="{{ Vite::asset('resources/images/icons/yandex.svg') }}" alt="Yandex"
                                        class="tours__review-platform">
                                </div>
                            </div>
                            <p class="tours__review-text">
                                Оформляли тур в этом агентстве у менеджера Дарьи. Летали в ОАЭ. Дарья — профессионал
                                своего дела, подсказывала некоторые моменты на своём опыте, была всё время на связи,
                                отвечала на наши вопросы. Мы остались довольны. Если ещё куда-то соберёмся, обратимся
                                точно к ней.
                            </p>
                        </div>
                        <a href="#form" class="tours__card-button">Хочу так же!</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="tours__card">
                    <div class="tours__card-request">
                        <h3 class="tours__card-request-title">Запрос клиента</h3>
                        <ul class="tours__card-request-list">
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-rating">
                                    <div class="tours__card-request-bullet"></div>
                                    <span class="tours__card-request-text">Отель на берегу</span>
                                </div>
                                <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                    class="tours__card-request-star">
                            </li>
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-bullet"></div>
                                <span class="tours__card-request-text">Бюджет 500-600 тыс. ₽</span>
                            </li>
                            <li class="tours__card-request-item">
                                <div class="tours__card-request-bullet"></div>
                                <span class="tours__card-request-text">Все включено, хороший пляжный отель для отдыха с
                                    детьми</span>
                            </li>
                        </ul>
                    </div>
                    <div class="tours__card-review">
                        <div class="tours__review">
                            <div class="tours__review-header">
                                <h4 class="tours__review-title">Отзыв</h4>
                                <div class="tours__review-rating">
                                    <span class="tours__review-score">5.0</span>
                                    <div class="tours__review-stars">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                        <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}"
                                            alt="star" class="tours__review-star">
                                    </div>
                                    <img src="{{ Vite::asset('resources/images/icons/2gis.svg') }}" alt="2GIS"
                                        class="tours__review-platform">
                                </div>
                            </div>
                            <p class="tours__review-text">
                                Хочется выразить благодарность Дарье Волковой за наш первый семейный отпуск. Недавно
                                вернулись из ОАЭ и остались очень довольны поездкой. Дарья подобрала нам отличный тур и
                                избавила от решения всех рутинных задач, в том числе от самостоятельной регистрации на
                                рейс. Большое спасибо за добросовестность и внимательное отношение к клиентам!
                            </p>
                        </div>
                        <a href="#form" class="tours__card-button">Хочу так же!</a>
                    </div>
                </div>
            </div>

            <!-- Ratings Section -->
            <button class="tours__ratings-button" @click="open = !open">
                <div class="tours__ratings-container">
                    <!-- 2GIS Rating -->
                    <div class="tours__rating-group">
                        <span class="tours__rating-score">5.0</span>
                        <div class="tours__rating-stars">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                        </div>
                        <img src="{{ Vite::asset('resources/images/icons/2gis.svg') }}" alt="2GIS"
                            class="tours__rating-icon">
                    </div>

                    <!-- Yandex Rating -->
                    <div class="tours__rating-group">
                        <span class="tours__rating-score">5.0</span>
                        <div class="tours__rating-stars">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                            <img src="{{ Vite::asset('resources/images/icons/rate-star.svg') }}" alt="star"
                                class="tours__rating-star">
                        </div>
                        <img src="{{ Vite::asset('resources/images/icons/yandex.svg') }}" alt="Yandex"
                            class="tours__rating-icon">
                    </div>
                </div>

                <span class="tours__more-reviews">
                    Смотреть больше отзывов
                    <svg class="tours__more-reviews-icon" :class="{ 'tours__more-reviews-icon--rotated': open }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </button>

            <div class="tours__reviews-dropdown">
                <div class="accordion-animation" :class="{ 'accordion-animation_active': open }">
                    <div class="accordion-wrapper">
                        <div class="tours__reviews-content">
                            <div style="width: 100%;">
                                <div style="width:100%;height:500px;overflow:hidden;position:relative;">
                                    <iframe
                                        style="width:100%;height:100%;border:1px solid #e6e6e6;border-radius:8px;box-sizing:border-box"
                                        src="https://yandex.ru/maps-reviews-widget/202586051156?comments"></iframe>
                                </div>
                            </div>

                            <div class="" style="width: 100%;">
                                <div style="width:100%;height:500px;overflow:hidden;position:relative;">
                                    <iframe id="big_light_70000001080158393" frameborder="0" width="100%" height="100%" sandbox="allow-modals allow-forms allow-scripts allow-same-origin allow-popups allow-top-navigation-by-user-activation"></iframe><script type="text/javascript">((r,u)=>{const l=document.getElementById(r);l.contentWindow.document.open(),l.contentWindow.document.write(decodeURIComponent(escape(atob(u)))),l.contentWindow.document.close()})("big_light_70000001080158393", "PGhlYWQ+PHNjcmlwdCB0eXBlPSJ0ZXh0L2phdmFzY3JpcHQiPgogICAgd2luZG93Ll9fc2l6ZV9fPSdiaWcnOwogICAgd2luZG93Ll9fdGhlbWVfXz0nbGlnaHQnOwogICAgd2luZG93Ll9fYnJhbmNoSWRfXz0nJwogICAgd2luZG93Ll9fb3JnSWRfXz0nNzAwMDAwMDEwODAxNTgzOTMnCiAgIDwvc2NyaXB0PjxzY3JpcHQgY3Jvc3NvcmlnaW49ImFub255bW91cyIgdHlwZT0ibW9kdWxlIiBzcmM9Imh0dHBzOi8vZGlzay4yZ2lzLmNvbS93aWRnZXQtY29uc3RydWN0b3IvYXNzZXRzL2lmcmFtZS5qcyI+PC9zY3JpcHQ+PGxpbmsgcmVsPSJtb2R1bGVwcmVsb2FkIiBjcm9zc29yaWdpbj0iYW5vbnltb3VzIiBocmVmPSJodHRwczovL2Rpc2suMmdpcy5jb20vd2lkZ2V0LWNvbnN0cnVjdG9yL2Fzc2V0cy9kZWZhdWx0cy5qcyI+PGxpbmsgcmVsPSJzdHlsZXNoZWV0IiBjcm9zc29yaWdpbj0iYW5vbnltb3VzIiBocmVmPSJodHRwczovL2Rpc2suMmdpcy5jb20vd2lkZ2V0LWNvbnN0cnVjdG9yL2Fzc2V0cy9kZWZhdWx0cy5jc3MiPjwvaGVhZD48Ym9keT48ZGl2IGlkPSJpZnJhbWUiPjwvZGl2PjwvYm9keT4=")</script>
                                </div>
                            </div>
                        </div>
						{{-- <div>
							<iframe
									style="width:100%;height:100%;border:1px solid #e6e6e6;border-radius:8px;box-sizing:border-box"
									src="https://yandex.ru/maps-reviews-widget/103756781090?comments"></iframe>
						</div> --}}
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative Wave Element -->
        <div class="decorative-wave--top">
            <img src="{{ Vite::asset('resources/images/icons/waves-top.svg') }}" alt="wave">
        </div>
    </section>

    <!-- Rest Experience Section -->
    <section class="rest">
        <div class="container">
            <!-- Section Header -->
            <div class="rest__header">
                <h2 class="rest__title h2-title">Организуем отдых, который вы представляете</h2>
                <p class="rest__subtitle">Поэтому точно знаем, что вам предложить</p>
            </div>

            <!-- Content Rows -->
            <div class="rest__content">
                <!-- Row 1: SPA -->
                <div class="rest__row">
                    <h3 class="rest__row-title">Лучшие SPA, после которых наши клиенты чувствуют себя новыми людьми
                    </h3>
                    <ul class="rest__row-list">
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Эксклюзивные спа мировых брендов (Guerlain, Dior) доступны
                                только в ОАЭ</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Уникальные ритуалы: массаж полудрагоценными камнями, капельная
                                терапия, LED-маски Dior</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Панорамные виды и концептуальные практики, которых нет в
                                стандартных отелях</span>
                        </li>
                    </ul>
                    <div class="rest__row-image">
                        <img src="{{ Vite::asset('resources/images/rest/spa-image.webp') }}" alt="SPA">
                    </div>
                </div>

                <!-- Row 2: Hotels -->
                <div class="rest__row">
                    <h3 class="rest__row-title">Отели, проверенные нами лично и с надлежащим уровнем обслуживания</h3>
                    <ul class="rest__row-list">
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Подбираем под стиль жизни: от семейных резиденций до
                                тусовочных luxury-отелей</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Проверены экспертами: всё соответствует фото, описанию и
                                ожиданиям</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Организуем отдых даже в закрытых и престижных отелях, в
                                которые сложно попасть</span>
                        </li>
                    </ul>
                    <div class="rest__row-image">
                        <img src="{{ Vite::asset('resources/images/rest/hotels-image.webp') }}" alt="Hotels">
                    </div>
                </div>

                <!-- Row 3: Places -->
                <div class="rest__row">
                    <h3 class="rest__row-title">Интересные места и события, которые оставят яркие впечатления</h3>
                    <ul class="rest__row-list">
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Иконы ОАЭ: Бурдж-Халифа, Пальма Джумейра, мечеть шейха
                                Зайда</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Крупнейшие парки развлечений: Ferrari World, Warner Bros,
                                Legoland</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Шопинг и культура в мировых масштабах: Дубай Молл и восточные
                                рынки</span>
                        </li>
                    </ul>
                    <div class="rest__row-image">
                        <img src="{{ Vite::asset('resources/images/rest/places-image.webp') }}" alt="Places">
                    </div>
                </div>

                <!-- Row 4: Beaches -->
                <div class="rest__row">
                    <h3 class="rest__row-title">Самые чистые и безопасные пляжи</h3>
                    <ul class="rest__row-list">
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Белый песок и вода уровня Мальдив на пляже Саадият
                                (Абу-Даби)</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Популярные городские пляжи Джумейры с полным сервисом</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Уютные курорты Аджмана с атмосферой уединённого отдыха</span>
                        </li>
                    </ul>
                    <div class="rest__row-image">
                        <img src="{{ Vite::asset('resources/images/rest/beaches-image.webp') }}" alt="Beaches">
                    </div>
                </div>

                <!-- Row 5: Family -->
                <div class="rest__row">
                    <h3 class="rest__row-title">Незабываемые места для отдыха с детьми</h3>
                    <ul class="rest__row-list">
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Аквапарки мирового уровня: Wild Wadi с 28 аттракционами</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Dubai Aquarium — 200 видов животных и рекордный подводный
                                зоопарк</span>
                        </li>
                        <li class="rest__row-item">
                            <div class="rest__row-bullet"></div>
                            <span class="rest__row-text">Сафари на острове Сир-Бани-Яс с редкими животными и
                                заповедником</span>
                        </li>
                    </ul>
                    <div class="rest__row-image">
                        <img src="{{ Vite::asset('resources/images/rest/family-image.webp') }}" alt="Family">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Section -->
    <x-form id="form" :isBlue="true" />

    <!-- Places Section -->
    <section id="places" class="places">
        <!-- Background decorative elements -->
        <div class="places__decoration places__decoration--left">
            <!-- <svg viewBox="0 0 500 500">
			<path d="M72.92 41.67C72.92 41.67 125 95 200 150C275 205 350 260 427.09 458.33" stroke="currentColor" stroke-width="2" fill="none"/>
			</svg> -->
        </div>
        <div class="places__decoration places__decoration--right">
					<!-- <svg viewBox="0 0 500 500">
					<path d="M72.92 41.67C72.92 41.67 125 95 200 150C275 205 350 260 427.09 458.33" stroke="currentColor" stroke-width="2" fill="none"/>
					</svg> -->
        </div>

        <!-- Sun background element -->
        <div class="places__sun-background">
            <div class="places__sun-circle"></div>
            <div class="places__sun-inner">
            </div>
        </div>

        <div class="places__content container">
            <!-- Section Title -->
            <div class="places__header">
                <h2 class="places__title h2-title">Слишком мало жить обычной жизнью. Ощутите её в месте, где
                    невозможное — норма</h2>
            </div>

            <!-- Places Slider -->
            <div class="places__slider-container">
                <div class="swiper places-swiper places__slider">
                    <div class="swiper-wrapper">
                        <!-- Отель Атлантис -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/atlantis-hotel.webp') }}"
                                        alt="Отель Атлантис" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Отель Атлантис</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Отель Бурж аль Араб -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/burj-al-arab.webp') }}"
                                        alt="Отель Бурж аль Араб" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Отель Бурж аль Араб</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Трасса Формула 1 -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/formula-1.webp') }}"
                                        alt="Трасса Формула 1" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Трасса Формула 1</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Sonara Camp -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/sonara-camp.webp') }}"
                                        alt="Sonara Camp" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Sonara Camp</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Сад чудес -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/miracle-garden.webp') }}"
                                        alt="Сад чудес" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Сад чудес</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Прогулка на яхте -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/yacht-tour.webp') }}"
                                        alt="Прогулка на яхте" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Прогулка на яхте</h3>
                                </div>
                            </div>
                        </div>

                        <!-- La Perle -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/la-perle.webp') }}"
                                        alt="La Perle" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">La Perle</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Sonara Camp 2 -->
                        <div class="swiper-slide places__slide">
                            <div class="places__card">
                                <div class="places__card-background">
                                    <img src="{{ Vite::asset('resources/images/places/sonara-camp-2-492b73.webp') }}"
                                        alt="Sonara Camp" class="places__card-image">
                                    <div class="places__card-overlay"></div>
                                </div>
                                <div class="places__card-content">
                                    <h3 class="places__card-title">Дубай Молл и шопинг</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="swiper-pagination places-swiper-pagination places__pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Client Service Section -->
    <section id="advantages" class="client-service">
        <div class="container">
            <!-- Section Header -->
            <div class="client-service__header">
                <h2 class="client-service__title h2-title">Живём заботой и&nbsp;вниманием к&nbsp;клиентам</h2>
                <p class="client-service__subtitle">Развитый клиентский сервис - это основа нашего агентства. Мы не
                    прощаемся с клиентами, а становимся друзьями и держим связь не только во время тура, но и после.</p>
            </div>

            <!-- Service Cards -->
            <div class="client-service__cards">
                <!-- Card 1: Client Communication -->
                <div class="client-service__card">
                    <div class="client-service__icon">
                        <img src="{{ Vite::asset('resources/images/icons/phone-icon.svg') }}" alt="Phone">
                    </div>

                    <div class="client-service__content">
                        <h3 class="client-service__card-title">Держим связь с клиентами: решаем вопросы, помогаем с
                            проблемами и общаемся</h3>
                    </div>

                    <div class="client-service__mockup">
                        <img src="{{ Vite::asset('resources/images/client-service/chat-mockup-1.webp') }}"
                            alt="Chat example">
                    </div>
                </div>

                <!-- Card 2: Warnings and Advice -->
                <div class="client-service__card">
                    <div class="client-service__icon">
                        <img src="{{ Vite::asset('resources/images/icons/warning-icon.svg') }}" alt="Warning">
                    </div>
                    <div class="client-service__content">
                        <h3 class="client-service__card-title">Предупреждаем обо всех нюансах по туру, чтобы ваш отдых
                            прошёл без запинок</h3>
                    </div>
                    <div class="client-service__mockup">
                        <img src="{{ Vite::asset('resources/images/client-service/chat-mockup-2.webp') }}"
                            alt="Chat example">
                    </div>
                </div>

                <!-- Card 3: Additional Services -->
                <div class="client-service__card client-service__card--dark">
                    {{-- <div class="client-service__wave-decoration client-service__wave-decoration--top">
                        <img src="{{ Vite::asset('resources/images/client-service/wave-decoration-1.svg') }}"
                            alt="Wave">
                    </div>
                    <div class="client-service__wave-decoration client-service__wave-decoration--bottom">
                        <img src="{{ Vite::asset('resources/images/client-service/wave-decoration-2.svg') }}"
                            alt="Wave">
                    </div> --}}

                    <div class="client-service__dark-content">
                        <h3 class="client-service__dark-title">А ещё:</h3>
                        <ul class="client-service__list">
                            <li class="client-service__list-item">
                                <div class="client-service__list-bullet"></div>
                                <span class="client-service__list-text">Дарим подарки клиентам</span>
                            </li>
                            <li class="client-service__list-item">
                                <div class="client-service__list-bullet"></div>
                                <span class="client-service__list-text">Общаемся по-человечески</span>
                            </li>
                            <li class="client-service__list-item">
                                <div class="client-service__list-bullet"></div>
                                <span class="client-service__list-text">Приглашаем на наши мероприятия, чтобы
                                    встретиться лично</span>
                            </li>
                            <li class="client-service__list-item">
                                <div class="client-service__list-bullet"></div>
                                <span class="client-service__list-text">Присылаем рассылки с новыми турами или личными
                                    письмами</span>
                            </li>
                        </ul>

                        <div class="client-service__images">
                            <div class="client-service__image">
								<img src="{{ Vite::asset('resources/images/client-service/presents.jpg') }}"
                                    alt="Award" loading="lazy">
                            </div>
                            <div class="client-service__image">
                                <img src="{{ Vite::asset('resources/images/client-service/award-image.webp') }}"
                                    alt="Award" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Section -->
    <section class="comparison">
        <!-- Background decorative elements -->

        <div class="comparison__content container">
            <div class="comparison__header">
                <h2 class="comparison__title h2-title">Позвольте сэкономить ваше время, нервы и деньги на подборе и
                    организации тура</h2>
            </div>

            <div class="comparison__cards">
                <!-- Left Card - Problems -->
                <div class="comparison__card comparison__card--problems">
                    <div class="comparison__card-header">
                        <div class="comparison__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/smiley-sad.svg') }}" alt="Sad face">
                        </div>
                        <h3 class="comparison__card-title">Подбор тура самостоятельно или с непрофессионалами</h3>
                    </div>

                    <ul class="comparison__list">
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/close-icon.svg') }}" alt="Close">
                            </div>
                            <p class="comparison__list-text">Трата времени и денег: самому искать дольше и почти всегда
                                дороже.</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/close-icon.svg') }}" alt="Close">
                            </div>
                            <p class="comparison__list-text">Шанс наткнуться на дорогой, но плохой тур, который оставит
                                только плохие впечатления.</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/close-icon.svg') }}" alt="Close">
                            </div>
                            <p class="comparison__list-text">Проблемы и оправдания от непрофессионалов: "Ой, отменили
                                рейс", "Ой, слетела бронь".</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/close-icon.svg') }}" alt="Close">
                            </div>
                            <p class="comparison__list-text">Риск попасть в турагентство, которое думает о своей
                                выгоде, а не о клиенте.</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/close-icon.svg') }}" alt="Close">
                            </div>
                            <p class="comparison__list-text">Трата денег на подбор и организацию тура, которую можно
                                избежать.</p>
                        </li>
                    </ul>
                </div>

                <!-- Right Card - Benefits -->
                <div class="comparison__card comparison__card--benefits">
                    <div class="comparison__card-header">
                        <div class="comparison__card-icon comparison__card-icon--crown">
                            <img src="{{ Vite::asset('resources/images/icons/crown.svg') }}" alt="Crown">
                        </div>
                        <h3 class="comparison__card-title">Подбор тура с нами</h3>
                    </div>

                    <ul class="comparison__list">
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/check-square.svg') }}"
                                    alt="Check">
                            </div>
                            <p class="comparison__list-text">Подбор тура за 30 минут</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/check-square.svg') }}"
                                    alt="Check">
                            </div>
                            <p class="comparison__list-text">Цена как у туроператора, без наценок</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/check-square.svg') }}"
                                    alt="Check">
                            </div>
                            <p class="comparison__list-text">Предлагаем то, что нужно вам, а не выгодно нам</p>
                        </li>
                        <li class="comparison__list-item">
                            <div class="comparison__list-icon">
                                <img src="{{ Vite::asset('resources/images/icons/check-square.svg') }}"
                                    alt="Check">
                            </div>
                            <p class="comparison__list-text">Решаем все возникшие трудности, поэтому вы гарантированно
                                полетите в тур.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="team">
        <div class="container">
            <!-- Section Title -->
            <div class="team__header">
                <h2 class="team__title h2-title">Каждый из нашей команды — человек со своей суперсилой</h2>
            </div>

            <!-- Team Members Slider -->
            <div class="team__slider">
                <div class="swiper team-swiper team__swiper">
                    <div class="swiper-wrapper">
                        <!-- Team Member 1: Брославская Ольга -->
                        <div class="swiper-slide team__slide">
                            <div class="team__member-card">
                                <div class="team__member-background">
                                    <img src="{{ Vite::asset('resources/images/team/team-olga-123721.webp') }}"
                                        alt="Брославская Ольга" class="team__member-image">
                                    <div class="team__member-overlay"></div>
                                </div>
                                <div class="team__member-info">
                                    <h3 class="team__member-name">Брославская Ольга</h3>
                                    <p class="team__member-skill">Скорость и точность</p>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 2: Волкова Дарья -->
                        <div class="swiper-slide team__slide">
                            <div class="team__member-card">
                                <div class="team__member-background">
                                    <img src="{{ Vite::asset('resources/images/team/team-darya-volkova-42cae0.webp') }}"
                                        alt="Волкова Дарья" class="team__member-image">
                                    <div class="team__member-overlay"></div>
                                </div>
                                <div class="team__member-info">
                                    <h3 class="team__member-name">Волкова Дарья</h3>
                                    <p class="team__member-skill">Забота и внимание</p>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 3: Гришина Анастасия -->
                        <div class="swiper-slide team__slide">
                            <div class="team__member-card">
                                <div class="team__member-background">
                                    <img src="{{ Vite::asset('resources/images/team/team-anastasia.webp') }}"
                                        alt="Гришина Анастасия" class="team__member-image">
                                    <div class="team__member-overlay"></div>
                                </div>
                                <div class="team__member-info">
                                    <h3 class="team__member-name">Гришина Анастасия</h3>
                                    <p class="team__member-skill">Лидер и пример</p>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 4: Змеева Дарья -->
                        <div class="swiper-slide team__slide">
                            <div class="team__member-card">
                                <div class="team__member-background">
                                    <img src="{{ Vite::asset('resources/images/team/team-darya-zmeeva-2e027a.webp') }}"
                                        alt="Змеева Дарья" class="team__member-image">
                                    <div class="team__member-overlay"></div>
                                </div>
                                <div class="team__member-info">
                                    <h3 class="team__member-name">Змеева Дарья</h3>
                                    <p class="team__member-skill team__member-skill--small">Внимательность и чуткость
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Team Member 5: Петрова Мария -->
                        <div class="swiper-slide team__slide">
                            <div class="team__member-card">
                                <div class="team__member-background">
                                    <img src="{{ Vite::asset('resources/images/team/team-maria-144218.webp') }}"
                                        alt="Петрова Мария" class="team__member-image">
                                    <div class="team__member-overlay"></div>
                                </div>
                                <div class="team__member-info">
                                    <h3 class="team__member-name">Петрова Мария</h3>
                                    <p class="team__member-skill">Душевность</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="swiper-pagination team-swiper-pagination team__pagination"></div>
                </div>
            </div>

            <!-- Founder Story Section -->
            <div class="team__founder">
                <div class="team__founder-content">
                    <div class="team__founder-story">
                        <div class="team__founder-story-content">
                            <blockquote class="team__founder-quote">"Нужно путешествовать, несмотря ни на что, несмотря
                                ни на какие трудности…"</blockquote>
                            <div class="team__founder-info">
                                <h4 class="team__founder-name">Анна Барсегян</h4>
                                <ul class="team__founder-details">
                                    <li class="team__founder-detail">
                                        <div class="team__founder-bullet"></div>
                                        <span class="team__founder-text">Основатель и идейный вдохновитель Guru Tour</span>
                                    </li>
                                    <li class="team__founder-detail">
                                        <div class="team__founder-bullet"></div>
                                        <span class="team__founder-text">Автор и организатор камерных туров</span>
                                    </li>
                                    <li class="team__founder-detail">
                                        <div class="team__founder-bullet"></div>
                                        <span class="team__founder-text">Резидент женских клубов</span>
                                    </li>
                                    <li class="team__founder-detail">
                                        <div class="team__founder-bullet"></div>
                                        <span class="team__founder-text">Тревел эксперт для профильных СМИ</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="team__founder-image">
                        <img src="{{ Vite::asset('resources/images/team/anna-founder.webp') }}"
                            alt="Анна Барсегян">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facts and Awards Section -->
    <section class="awards">
        <!-- Decorative Elements -->
        <div class="awards__decoration awards__decoration--wave-1">
            <img src="{{ Vite::asset('resources/images/icons/decorative-wave-1.svg') }}" alt="Decorative wave">
        </div>
        <div class="awards__decoration awards__decoration--wave-2">
            <img src="{{ Vite::asset('resources/images/icons/decorative-wave-2.svg') }}" alt="Decorative wave">
        </div>
        <div class="awards__decoration awards__decoration--circle-1">
            <img src="{{ Vite::asset('resources/images/awards/decorative-circle-1-6f88f8.webp') }}"
                alt="Decorative circle">
        </div>
        <div class="awards__decoration awards__decoration--circle-2">
            <img src="{{ Vite::asset('resources/images/awards/decorative-circle-2.webp') }}"
                alt="Decorative circle">
        </div>

        <div class="awards__content container">
            <!-- Section Header -->
            <div class="awards__header">
                <h2 class="awards__title h2-title">Работаем с 2013 года<br>и за 12 лет не подвели<br>ни одного клиента
                </h2>
            </div>

            <!-- Facts Section -->
            <div class="awards__facts">
                <div class="awards__section-label">
                    <div class="awards__label"><span>Факты о нас</span></div>
                </div>

                <div class="awards__facts-cards">
                    <!-- Card 1: Company Stability -->
                    <div class="awards__fact-card">
                        <div class="awards__fact-header">
                            <h3 class="awards__fact-title">За 12 лет ни разу<br>не меняли юрлицо</h3>
                            <div class="awards__fact-icon">
                                <img src="{{ Vite::asset('resources/images/icons/plane-icon-awards.svg') }}"
                                    alt="Plane">
                            </div>
                        </div>
                        <div class="awards__fact-content">
                            <p class="awards__fact-text">Стойко пережили все кризисы, закрытия границ, политические
                                трения и продолжаем работать.</p>
                            <div class="">
                                <button class="awards__fact-link" @click="$dispatch('modal', { content: 'crisis' })">
                                    <span>А какие были кризисы?</span>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                            stroke="currentColor" />
                                        <path
                                            d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                            fill="currentColor" />
                                        <path
                                            d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                            fill="currentColor" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Client Return Rate -->
                    <div class="awards__fact-card">
                        <div class="awards__fact-header">
                            <h3 class="awards__fact-title">К нам возвращаются<br>~80% клиентов</h3>
                            <div class="awards__fact-icon">
                                <img src="{{ Vite::asset('resources/images/icons/lock-icon-awards.svg') }}"
                                    alt="Lock">
                            </div>
                        </div>
                        <div class="awards__fact-content">
                            <p class="awards__fact-text">
                                Делаем клиентов довольными и держим с ними контакт после туров: присылаем подборки,
                                личные письма и приглашения на встречи.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3: Founder Story -->
                    <div class="awards__fact-card awards__fact-card--dark">
                        <div class="awards__fact-background">
                            <img src="{{ Vite::asset('resources/images/awards/founder-story-bg-560a98.webp') }}"
                                alt="Founder story background">
                        </div>
                        <div class="awards__fact-background-overlay"></div>
                        <div class="awards__fact-background-content">
                            <h3 class="awards__fact-title">20 лет в туризме<br>и дело по любви</h3>
                            <button class="awards__fact-link" @click="$dispatch('modal', { content: 'anna' })">
                                <span>История основателя Анны Барсегян</span>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                        stroke="currentColor" />
                                    <path
                                        d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                        fill="currentColor" />
                                    <path
                                        d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                        fill="currentColor" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="awards__section-label">
                <div class="awards__label"><span>Награды</span></div>
            </div>
            <!-- Awards Section -->
            <div class="awards__awards-cards">
                <!-- Award 1: Sberbank -->
                <div class="awards__award-card">
                    <div class="awards__award-background">
                        <img src="{{ Vite::asset('resources/images/awards/award-sberbank.jpg') }}"
                            alt="Sberbank award">
                    </div>
                    <div class="awards__award-background-overlay"></div>
                    <div class="awards__award-icon">
                        <img src="{{ Vite::asset('resources/images/icons/prize-icon-awards.svg') }}" alt="Prize">
                    </div>
                    <div class="awards__award-content">
                        <h3 class="awards__award-title">ТОП-1 среди турагентств Москвы по версии Сбербизнес</h3>
                        <button class="awards__award-link" @click="$dispatch('modal', { content: 'sber' })">
                            <span>О награде</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                    stroke="currentColor" />
                                <path
                                    d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                    fill="currentColor" />
                                <path
                                    d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                    fill="currentColor" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Award 2: Coral Starway -->
                <div class="awards__award-card">
                    <div class="awards__award-background">
                        <img src="{{ Vite::asset('resources/images/awards/starway.webp') }}" alt="Coral award">
                    </div>
                    <div class="awards__award-background-overlay"></div>
                    <div class="awards__award-icon">
                        <img src="{{ Vite::asset('resources/images/icons/prize-icon-awards.svg') }}" alt="Prize">
                    </div>
                    <div class="awards__award-content">
                        <h3 class="awards__award-title">ТОП-3 турагентств Москвы по версии премии Coral Starway</h3>
                        <button class="awards__award-link" @click="$dispatch('modal', { content: 'starway' })">
                            <span>О награде</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                    stroke="currentColor" />
                                <path
                                    d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                    fill="currentColor" />
                                <path
                                    d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                    fill="currentColor" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Award 3: Click Voyage -->
                <div class="awards__award-card">
                    <div class="awards__award-background">
                        <img src="{{ Vite::asset('resources/images/awards/award-click-voyage.webp') }}"
                            alt="Click Voyage award">
                    </div>
                    <div class="awards__award-background-overlay"></div>
                    <div class="awards__award-icon">
                        <img src="{{ Vite::asset('resources/images/icons/prize-icon-awards.svg') }}" alt="Prize">
                    </div>
                    <div class="awards__award-content">
                        <h3 class="awards__award-title">3 года подряд входим в ТОП-10 партнеров премиального
                            туроператора Click Voyage</h3>
                        <button class="awards__award-link" @click="$dispatch('modal', { content: 'clickvoyage' })">
                            <span>О награде</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                    stroke="currentColor" />
                                <path
                                    d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                    fill="currentColor" />
                                <path
                                    d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                    fill="currentColor" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Award 4: Partnership Info (Slider) -->
                <div class="awards__award-card awards__award-card--info">
                    <div class="awards__award-icon">
                        <img src="{{ Vite::asset('resources/images/icons/prize-icon-awards.svg') }}" alt="Prize">
                    </div>
                    <div class="swiper awards-swiper">
                        <div class="swiper-wrapper">
                            <!-- Slide 1 -->
                            <div class="swiper-slide" style="background-image: url({{ Vite::asset('resources/images/awards/hotels.webp') }}); background-size: cover; background-position: center;">
								<div class="awards__award-background-overlay"></div>
                                <div class="awards__info-number">01</div>
                                <p class="awards__info-text">Лучшие партнёры лакшери-отелей Турции: Calista Luxury
                                    Resort, Rixos Hotels, NG Phaselis</p>
                            </div>

                            <!-- Slide 2 -->
                            <div class="swiper-slide" style="background-image: url({{ Vite::asset('resources/images/awards/russ-express.webp') }}); background-size: cover; background-position: center;">
								<div class="awards__award-background-overlay"></div>
                                <div class="awards__info-number">02</div>
                                <p class="awards__info-text">Являемся Драгоценным партнером оператора Русский Экспресс</p>
                            </div>

                            <!-- Slide 3 -->
                            <div class="swiper-slide" style="background-image: url({{ Vite::asset('resources/images/awards/phaselis.webp') }}); background-size: cover; background-position: center;">
								<div class="awards__award-background-overlay"></div>
                                <div class="awards__info-number">03</div>
                                <p class="awards__info-text">Входим в ТОП100 агентов в отеле NG Phaselis</p>
                            </div>

                            <!-- Slide 4 -->
                            <div class="swiper-slide">
                                <div class="awards__info-number">04</div>
                                <p class="awards__info-text">Привилегированные участники клубов LOYAL Anex Tour,
                                    SILVER CLUB Fun and Sun, LOTİ Extraordinary Club</p>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div class="swiper-pagination awards-swiper-pagination awards__info-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Section -->
    <x-form id="form2" />

    <!-- myths (Myths) Section -->
    <section class="myths">

        <div class="myths__content container">
            <!-- Decorative palms -->
            <div class="myths__decoration myths__decoration--left">
                <img src="{{ Vite::asset('resources/images/icons/palm-left.svg') }}" alt="Palm left">
            </div>
            <div class="myths__decoration myths__decoration--right">
                <img src="{{ Vite::asset('resources/images/icons/palm-right.svg') }}" alt="Palm right">
            </div>
            <div class="myths__header">
                <h2 class="myths__title h2-title">Мифы про Эмираты</h2>
            </div>

            <div class="myths__cards">
                <!-- Card 1 -->
                <div class="myths__card">
                    <div class="myths__card-header">
                        <h3 class="myths__card-title">Там очень дорого отдыхать</h3>
                        <div class="myths__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/question.svg') }}" alt="Question">
                        </div>
                    </div>
                    <p class="myths__card-text">На самом деле: отдых можно подобрать под разный бюджет. Есть как
                        luxury-отели, так и доступные варианты с отличным сервисом.</p>
                </div>

                <!-- Card 2 -->
                <div class="myths__card">
                    <div class="myths__card-header">
                        <h3 class="myths__card-title">Нужно закрываться в одежду, как местные</h3>
                        <div class="myths__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/question.svg') }}" alt="Question">
                        </div>
                    </div>
                    <p class="myths__card-text">На самом деле: туристы носят обычную летнюю одежду. Ограничения
                        касаются только мечетей и официальных учреждений.</p>
                </div>

                <!-- Card 3 -->
                <div class="myths__card">
                    <div class="myths__card-header">
                        <h3 class="myths__card-title">Алкоголя нет</h3>
                        <div class="myths__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/question.svg') }}" alt="Question">
                        </div>
                    </div>
                    <p class="myths__card-text">На самом деле: алкоголь свободно продаётся в барах, клубах и
                        ресторанах при отелях.</p>
                </div>

                <!-- Card 4 -->
                <div class="myths__card">
                    <div class="myths__card-header">
                        <h3 class="myths__card-title">Все мужчины в национальной одежде — шейхи</h3>
                        <div class="myths__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/question.svg') }}" alt="Question">
                        </div>
                    </div>
                    <p class="myths__card-text">На самом деле: это обычные жители, традиция так одеваться.</p>
                </div>

                <!-- Card 5 -->
                <div class="myths__card">
                    <div class="myths__card-header">
                        <h3 class="myths__card-title">В Эмиратах один эскорт</h3>
                        <div class="myths__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/question.svg') }}" alt="Question">
                        </div>
                    </div>
                    <p class="myths__card-text">На самом деле: это стереотип. Страна развивается как туристический и
                        деловой центр, а репутация безопасности здесь — одна из лучших в мире.</p>
                </div>

                <!-- Card 6 -->
                <div class="myths__card">
                    <div class="myths__card-header">
                        <h3 class="myths__card-title">Везде много запретов</h3>
                        <div class="myths__card-icon">
                            <img src="{{ Vite::asset('resources/images/icons/question.svg') }}" alt="Question">
                        </div>
                    </div>
                    <p class="myths__card-text">На самом деле: туристов они почти не касаются. Всё, что важно —
                        уважать местные традиции.</p>
                </div>
            </div>
        </div>

        <!-- Decorative Wave Element -->
        <div class="decorative-wave--top">
            <img src="{{ Vite::asset('resources/images/icons/waves-top.svg') }}" alt="wave">
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq" x-data="{ openId: null }">
        <div class="faq__background"></div>
        <div class="faq__content container">
            <div class="faq__header">
                <h2 class="faq__title h2-title">Ответы на вопросы</h2>
            </div>

            <div class="faq__list">
                <!-- Item 01 (open by default) -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 1 ? openId = null : openId = 1">
                        <div class="faq__question-left">
                            <span class="faq__number">01</span>
                            <span class="faq__question-text">Можно ли в торговых центрах ходить в шортах?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 1 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 1 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Да. Туристы могут носить лёгкую одежду, но в культовых местах
                                    стоит прикрывать плечи и колени.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 02 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 2 ? openId = null : openId = 2">
                        <div class="faq__question-left">
                            <span class="faq__number">02</span>
                            <span class="faq__question-text">Девушкам безопасно отдыхать без мужчин?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 2 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 2 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Да, Эмираты — одно из самых безопасных направлений для
                                    туристов.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 03 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 3 ? openId = null : openId = 3">
                        <div class="faq__question-left">
                            <span class="faq__number">03</span>
                            <span class="faq__question-text">Можно ли пить алкоголь?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 3 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 3 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Да, в барах, ресторанах и отелях алкоголь свободно доступен.
                                    На улицах пить нельзя.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 04 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 4 ? openId = null : openId = 4">
                        <div class="faq__question-left">
                            <span class="faq__number">04</span>
                            <span class="faq__question-text">Как взять экскурсию в Дубай?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 4 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 4 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Наши менеджеры подберут официальных гидов и проверенные
                                    экскурсии.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 05 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 5 ? openId = null : openId = 5">
                        <div class="faq__question-left">
                            <span class="faq__number">05</span>
                            <span class="faq__question-text">Где лучше менять деньги?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 5 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 5 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Оптимально — в обменниках города. Мы подскажем адреса с
                                    хорошим курсом.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 06 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 6 ? openId = null : openId = 6">
                        <div class="faq__question-left">
                            <span class="faq__number">06</span>
                            <span class="faq__question-text">Какая температура зимой? Можно ли купаться?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 6 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 6 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Температура воздуха до 24, воды до 22))
									Купаться прохладно, но мы знаем места в каких эмиратах теплее
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 07 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 7 ? openId = null : openId = 7">
                        <div class="faq__question-left">
                            <span class="faq__number">07</span>
                            <span class="faq__question-text">В Рамадан всё закрыто и нельзя есть?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 7 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 7 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Нет. Туристы могут питаться в ресторанах и отелях, просто
                                    стоит проявлять уважение на улицах.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 08 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 8 ? openId = null : openId = 8">
                        <div class="faq__question-left">
                            <span class="faq__number">08</span>
                            <span class="faq__question-text">Чем Эмираты отличаются от Египта?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 8 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 8 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Уровень сервиса, безопасность, качество отелей и пляжей — всё
                                    на порядок выше.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 09 -->
                <div class="faq__item">
                    <button class="faq__question" @click="openId === 9 ? openId = null : openId = 9">
                        <div class="faq__question-left">
                            <span class="faq__number">09</span>
                            <span class="faq__question-text">Есть ли акулы в море?</span>
                        </div>
                        <span class="faq__icon" :class="{ 'faq__icon--up': openId === 9 }">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 15l6-6 6 6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq__answer-wrap">
                        <div class="accordion-animation" :class="{ 'accordion-animation_active': openId === 9 }">
                            <div class="accordion-wrapper">
                                <div class="faq__answer">Нет, на популярных курортах акул нет.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Countries Section -->
    <section class="other-countries">
        <div class="other-countries__container container">
            <h2 class="other-countries__title h2-title">Поможем с подбором тура в другие страны</h2>
            <div class="other-countries__cards">
                <div class="other-countries__card">
                    <div class="other-countries__card-bg">
                        <img src="{{ Vite::asset('resources/images/other-countries/maldives.jpg') }}"
                            alt="Подбор тура на Мальдивы">
                    </div>
                    <div class="other-countries__card-overlay"></div>
                    <div class="other-countries__card-content">
						<a href="https://maldives.guru-tour.ru" target="_blank" class="other-countries__link">
							<span class="other-countries__card-title">Подбор тура на Мальдивы</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                    stroke="currentColor" />
                                <path
                                    d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                    fill="currentColor" />
                                <path
                                    d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                    fill="currentColor" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="other-countries__card">
                    <div class="other-countries__card-bg">
                        <img src="{{ Vite::asset('resources/images/other-countries/turkey.jpg') }}"
                            alt="Подбор тура в Турцию">
                    </div>
                    <div class="other-countries__card-overlay"></div>
                    <div class="other-countries__card-content">
						<a href="https://turkey.guru-tour.ru" target="_blank" class="other-countries__link">
							<span class="other-countries__card-title">Подбор тура в Турцию</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.5" y="0.5" width="23" height="23" rx="11.5"
                                    stroke="currentColor" />
                                <path
                                    d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                                    fill="currentColor" />
                                <path
                                    d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                                    fill="currentColor" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <!-- Decorative Wave Element -->
        <div class="footer__top">
            <img src="{{ Vite::asset('resources/images/icons/waves-top.svg') }}" alt="wave">
        </div>

        <div class="footer__header" aria-hidden="true"></div>
		<div class="footer__content container">
			<div class="footer__column">
				{{-- <div class="footer__column-title">Контакты</div> --}}
				<div class="footer__column-content">
					<a href="mailto:info@guru-tour.ru" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M12 15c.81 0 1.5-.3 2.11-.89c.59-.61.89-1.3.89-2.11s-.3-1.5-.89-2.11C13.5 9.3 12.81 9 12 9s-1.5.3-2.11.89C9.3 10.5 9 11.19 9 12s.3 1.5.89 2.11c.61.59 1.3.89 2.11.89m0-13c2.75 0 5.1 1 7.05 2.95S22 9.25 22 12v1.45c0 1-.35 1.85-1 2.55c-.7.67-1.5 1-2.5 1c-1.2 0-2.19-.5-2.94-1.5c-1 1-2.18 1.5-3.56 1.5c-1.37 0-2.55-.5-3.54-1.46C7.5 14.55 7 13.38 7 12c0-1.37.5-2.55 1.46-3.54C9.45 7.5 10.63 7 12 7c1.38 0 2.55.5 3.54 1.46C16.5 9.45 17 10.63 17 12v1.45c0 .41.16.77.46 1.08s.65.47 1.04.47c.42 0 .77-.16 1.07-.47s.43-.67.43-1.08V12c0-2.19-.77-4.07-2.35-5.65S14.19 4 12 4s-4.07.77-5.65 2.35S4 9.81 4 12s.77 4.07 2.35 5.65S9.81 20 12 20h5v2h-5c-2.75 0-5.1-1-7.05-2.95S2 14.75 2 12s1-5.1 2.95-7.05S9.25 2 12 2"/></svg>
						</div>
						<div class="footer__column-item-content">info@guru-tour.ru</div>
					</a>
					<a href="https://wa.me/79859217707" class="footer__column-item">
						<div class="footer__column-item-icon">
							<img src="{{ Vite::asset('resources/images/form/whatsapp-icon.svg') }}" alt="WhatsApp"
                                class="footer__column-item-icon-img">
						</div>
						<div class="footer__column-item-content">WhatsApp</div>
					</a>
					<a href="https://t.me/gurutour" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M9.78 18.65l.28-4.23l7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3L3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z" fill="currentColor"/></svg>
						</div>
						<div class="footer__column-item-content">Telegram</div>
					</a>
				</div>
			</div>
			<div class="footer__column">
				<div class="footer__column-content">
					<a href="https://yandex.ru/maps/-/CLuoRQzd" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M12 11.5A2.5 2.5 0 0 1 9.5 9A2.5 2.5 0 0 1 12 6.5A2.5 2.5 0 0 1 14.5 9a2.5 2.5 0 0 1-2.5 2.5M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7"/></svg>
						</div>
						<div class="footer__column-item-content">Москва, ТЦ Конкорд Маркет, ул.Шаболовка, 10, стр.1</div>
					</a>
					<a href="tel:+74951090075" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M20 15.5c-1.2 0-2.5-.2-3.6-.6h-.3c-.3 0-.5.1-.7.3l-2.2 2.2c-2.8-1.5-5.2-3.8-6.6-6.6l2.2-2.2c.3-.3.4-.7.2-1c-.3-1.1-.5-2.4-.5-3.6c0-.5-.5-1-1-1H4c-.5 0-1 .5-1 1c0 9.4 7.6 17 17 17c.5 0 1-.5 1-1v-3.5c0-.5-.5-1-1-1M5 5h1.5c.1.9.3 1.8.5 2.6L5.8 8.8C5.4 7.6 5.1 6.3 5 5m14 14c-1.3-.1-2.6-.4-3.8-.8l1.2-1.2c.8.2 1.7.4 2.6.4z"/></svg>
						</div>
						<div class="footer__column-item-content">+74951090075</div>
					</a>
					<a href="tel:+74959217707" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M20 15.5c-1.2 0-2.5-.2-3.6-.6h-.3c-.3 0-.5.1-.7.3l-2.2 2.2c-2.8-1.5-5.2-3.8-6.6-6.6l2.2-2.2c.3-.3.4-.7.2-1c-.3-1.1-.5-2.4-.5-3.6c0-.5-.5-1-1-1H4c-.5 0-1 .5-1 1c0 9.4 7.6 17 17 17c.5 0 1-.5 1-1v-3.5c0-.5-.5-1-1-1M5 5h1.5c.1.9.3 1.8.5 2.6L5.8 8.8C5.4 7.6 5.1 6.3 5 5m14 14c-1.3-.1-2.6-.4-3.8-.8l1.2-1.2c.8.2 1.7.4 2.6.4z"/></svg>
						</div>
						<div class="footer__column-item-content">+74959217707</div>
					</a>
				</div>
			</div>
			<div class="footer__column">
				<div class="footer__column-content">
					<a href="https://yandex.ru/maps/-/CLuoRQzd" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M12 11.5A2.5 2.5 0 0 1 9.5 9A2.5 2.5 0 0 1 12 6.5A2.5 2.5 0 0 1 14.5 9a2.5 2.5 0 0 1-2.5 2.5M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7"/></svg>
						</div>
						<div class="footer__column-item-content">Москва, ТЦ Тропа, ул.Профсоюзная, д.118</div>
					</a>
					<a href="tel:+74957760275" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M20 15.5c-1.2 0-2.5-.2-3.6-.6h-.3c-.3 0-.5.1-.7.3l-2.2 2.2c-2.8-1.5-5.2-3.8-6.6-6.6l2.2-2.2c.3-.3.4-.7.2-1c-.3-1.1-.5-2.4-.5-3.6c0-.5-.5-1-1-1H4c-.5 0-1 .5-1 1c0 9.4 7.6 17 17 17c.5 0 1-.5 1-1v-3.5c0-.5-.5-1-1-1M5 5h1.5c.1.9.3 1.8.5 2.6L5.8 8.8C5.4 7.6 5.1 6.3 5 5m14 14c-1.3-.1-2.6-.4-3.8-.8l1.2-1.2c.8.2 1.7.4 2.6.4z"/></svg>
						</div>
						<div class="footer__column-item-content">+74957760275</div>
					</a>
					<a href="tel:+79167167707" class="footer__column-item">
						<div class="footer__column-item-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M20 15.5c-1.2 0-2.5-.2-3.6-.6h-.3c-.3 0-.5.1-.7.3l-2.2 2.2c-2.8-1.5-5.2-3.8-6.6-6.6l2.2-2.2c.3-.3.4-.7.2-1c-.3-1.1-.5-2.4-.5-3.6c0-.5-.5-1-1-1H4c-.5 0-1 .5-1 1c0 9.4 7.6 17 17 17c.5 0 1-.5 1-1v-3.5c0-.5-.5-1-1-1M5 5h1.5c.1.9.3 1.8.5 2.6L5.8 8.8C5.4 7.6 5.1 6.3 5 5m14 14c-1.3-.1-2.6-.4-3.8-.8l1.2-1.2c.8.2 1.7.4 2.6.4z"/></svg>
						</div>
						<div class="footer__column-item-content">+79167167707</div>
					</a>
				</div>
			</div>
		</div>
        <div class="footer__footer">
            <div class="footer__info">
                <div class="footer__brand">
                    <h3 class="footer__company-name">Guru Tour</h3>
                </div>
                <div class="footer__text">
                    <span>ООО "ГУРУ ТУР"</span>
                    <span>ИНН 7724888175</span>
                </div>
            </div>

			<div class="footer__links">
				<a class="footer__link" href="/policy.pdf" target="_blank" rel="noopener">Политика обработки
					персональных данных</a>
				<a class="footer__link" href="/agreement.pdf" target="_blank" rel="noopener">Согласие на обработку персональных данных</a>
			</div>
        </div>
    </footer>

    <div class="modal-overlay" x-data="{ isModalOpen: false, content: null }" x-show="isModalOpen" x-transition.opacity
        @keydown.escape.window="isModalOpen = false"
        @modal.window="isModalOpen = true; content = $event.detail.content" x-cloak>
        <div class="modal" @click.outside="isModalOpen = false">
            <button class="modal__close" @click="isModalOpen = false">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M17.5503 5.15045C17.6357 5.06515 17.7369 4.99748 17.8484 4.95131C17.9598 4.90514 18.0793 4.88138 18.1999 4.88138C18.3206 4.88138 18.44 4.90514 18.5515 4.95131C18.663 4.99748 18.7642 5.06515 18.8495 5.15045C18.9349 5.23576 19.0025 5.33704 19.0487 5.44849C19.0949 5.55995 19.1186 5.67941 19.1186 5.80005C19.1186 5.9207 19.0949 6.04016 19.0487 6.15162C19.0025 6.26307 18.9349 6.36435 18.8495 6.44965L13.3007 12.0001L18.8495 17.5505L18.9679 17.6945C19.0837 17.8713 19.135 18.0826 19.1133 18.2928C19.0916 18.503 18.9981 18.6994 18.8487 18.8488C18.6993 18.9982 18.5029 19.0917 18.2927 19.1134C18.0825 19.1351 17.8712 19.0838 17.6943 18.9681L17.5503 18.8497L11.9999 13.2993L6.44954 18.8513C6.36413 18.9366 6.26275 19.0042 6.1512 19.0503C6.03964 19.0965 5.9201 19.1202 5.79938 19.1201C5.67866 19.12 5.55914 19.0962 5.44764 19.0499C5.33615 19.0036 5.23485 18.9359 5.14954 18.8505C5.06424 18.765 4.99659 18.6637 4.95046 18.5521C4.90433 18.4406 4.88063 18.321 4.88071 18.2003C4.88078 18.0796 4.90463 17.9601 4.9509 17.8486C4.99716 17.7371 5.06493 17.6358 5.15034 17.5505L10.7007 12.0001L5.14874 6.44965L5.03194 6.30565C4.9153 6.12884 4.86324 5.9172 4.88455 5.70645C4.90587 5.49571 4.99925 5.29877 5.14894 5.1489C5.29862 4.99903 5.49544 4.9054 5.70616 4.88382C5.91688 4.86224 6.12859 4.91403 6.30554 5.03045L6.44954 5.15045L11.9999 10.6993L17.5503 5.15045Z"
                        fill="currentColor" />
                </svg>
            </button>
            <div class="modal__content">
                <template x-if="content === 'crisis'">
                    <div class="modal-award">
                        <h3 class="modal__title">Мы прошли через все кризисы вместе с клиентами
                        </h3>

                        <div class="modal-award__text">
                            <p><b>2013</b><br>
                                Резкое падение спроса и банкротство нескольких крупных операторов. Мы быстро перестроили
                                работу, нашли надёжных партнёров и обеспечили клиентам стабильность даже в этот период.

                            </p>
                            <p><b>2014</b><br>
                                Валютные колебания, санкции и новые ограничения снизили спрос и привели к банкротствам
                                на рынке. Мы удержались за счёт гибкости и сделали ставку на внутренний туризм, сохраняя
                                клиентам возможность путешествовать.
                            </p>
                            <p><b>2015</b><br>
                                Финансовый кризис и рекордный спад выездного турпотока на 31,3%. Мы выстояли благодаря
                                индивидуальному подходу и помогли клиентам находить лучшие варианты отдыха в новых
                                условиях.
                            </p>
                            <p><b>2020-2021</b><br>
                                Пандемия и почти полное закрытие границ. Мы сфокусировались на отдыхе внутри России,
                                наладили поддержку по возвратам и переносам туров, сохранили клиентам уверенность и
                                комфорт.
                            </p>
                            <p><b>2022-2023</b><br>
                                Новая волна ограничений, санкций и снижение покупательской способности. Мы расширили
                                направления, перестроили процессы и сохранили доступность отдыха для клиентов.
                            </p>
                        </div>
                    </div>
                </template>
                <template x-if="content === 'sber'">
                    <div class="modal-award">
                        <h3 class="modal__title">ТОП-1 среди турагентств Москвы по версии Сбербизнес</h3>

                        <div class="modal-award__text">
                            <p>В самом начале пути мы приняли решение пользоваться услугами самых надежных и лучших
                                партнёров.
                            </p>
                            <p>Поэтому наши счета - только в самых крупных банках. Например, в Сбере мы открыли счёт со
                                дня
                                открытия нашей компании - 12 лет назад.
                            </p>
                            <p>Беспрерывное сотрудничество со Сбером, хорошие обороты, наша репутация и отзывы на
                                сторонних
                                ресурсах привели к тому, что СберБизнес внес нас в ТОП-100 любимых предприятий малого и
                                среднего бизнеса Москвы. И это из 1100 финалистов.
                            </p>
                            <p>Мы - единственное турагентство Москвы, удостоенное этой награды. </p>
                        </div>
                        <div class="modal-award__image">
                            <img src="{{ Vite::asset('resources/images/modals/sber.jpg') }}" alt="Sberbank award">
                        </div>
                    </div>
                </template>
                <template x-if="content === 'starway'">
                    <div class="modal-award">
                        <h3 class="modal__title">ТОП-3 турагентств Москвы по версии премии Coral Starway</h3>

                        <div class="modal-award__text">
                            <p>Coral Starway – это своего рода "Оскар" в индустрии туризма.
                                Участники премии — несомненные лидеры не только в продажах у оператора Coral, но и в
                                других компаниях отрасли. Это ведущие игроки, демонстрирующие выдающиеся результаты.
                            </p>
                            <p>С 2014 года мы ежегодно являемся лауреатами премии от Coral Travel Starway. Компания
                                награждает своих лучших партнеров по продажам ежегодно, а мы не пропускали ни одного
                                года.
                            </p>
                            <p>Несколько раз мы входили в ТОП-3 по продажам туров в Москве среди агентств до 4 офисов
                                продаж.
                            </p>
                        </div>
                        <div class="modal-award__image">
                            <img src="{{ Vite::asset('resources/images/modals/starway.webp') }}"
                                alt="Sberbank award">
                        </div>
                    </div>
                </template>
                <template x-if="content === 'clickvoyage'">
                    <div class="modal-award">
                        <h3 class="modal__title">3 года подряд входим в ТОП-10 партнеров премиального туроператора
                            Click Voyage</h3>

                        <div class="modal-award__text">
                            <p>Наше агентство вошло в ТОП-10 партнеров премиального туроператора Click Voyage, с которым
                                работают более 2000 турагентов России.
                            </p>
                            <p>Мы входим в ТОП-10 уже 3 года подряд.
                            </p>
                        </div>
                        <div class="modal-award__image">
                            <img src="{{ Vite::asset('resources/images/modals/voyage.jpg') }}"
                                alt="Sberbank award">
                        </div>
                    </div>
                </template>
                <template x-if="content === 'anna'">
                    <div class="modal-award">
                        <h3 class="modal__title">История основателя агентства Анны Барсегян
                        </h3>

                        <div class="modal-award__text">
                            <p>Я долго работала в разных отраслях, пока не перегорела. В один момент я решила понять
                                “чем мне хочется заниматься всю жизнь?”, “что меня вообще заряжает?”.
                            </p>
                            <p>Тогда я вспомнила свои мечты из детства о путешествиях и решила, что вижу себя в
                                этом. В новых впечатлениях, в драйве, в новых местах. В том, чтобы видеть какой
                                разный бывает мир.
                            </p>
                            <p>Как только я это поняла, твёрдо решила устроиться в турагентство. В 2005 году, без
                                опыта и без образования меня взяли на работу.
                            </p>
                            <p>Вот уже 20 лет я нахожусь этом деле. Я никогда не жалела, что выбрала туризм и ни
                                разу не хотела менять работу. И я искренне люблю это дело.
                            </p>
                            <p>Агентство появилось позже, в 2012 году. Но тоже по любви. Я познакомилась с человеком
                                из другой страны и нашим общим условием было, что мы откроем что-то своё и будем
                                работать вместе.
                            </p>
                            <p>Так и появилось наше турагентство. Из детской мечты о путешествиях и взрослой любви к
                                моему мужу.</p>
                        </div>

                        <div class="modal-award__image">
                            <img src="{{ Vite::asset('resources/images/modals/anna.jpg') }}" alt="Sberbank award">
                        </div>
                    </div>
                </template>
                <template x-if="content === 'success'">
                    <div class="modal-award">
                        <h3 class="modal__title">Заявка успешно отправлена
                        </h3>

                        <div class="modal-award__text">
                            <p>Мы скоро свяжемся
                            </p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <button type="button" class="button-up">
        <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <rect x="0.5" y="0.5" width="23" height="23" rx="11.5" stroke="currentColor" />
            <path
                d="M15.995 12.5102H6.995C6.715 12.5102 6.495 12.2902 6.495 12.0102C6.495 11.7302 6.715 11.5102 6.995 11.5102H15.995C16.275 11.5102 16.495 11.7302 16.495 12.0102C16.495 12.2902 16.275 12.5102 15.995 12.5102Z"
                fill="currentColor" />
            <path
                d="M13.495 16.0102C13.4294 16.011 13.3644 15.9981 13.3041 15.9723C13.2438 15.9464 13.1896 15.9083 13.145 15.8602C12.945 15.6602 12.945 15.3502 13.145 15.1502L16.295 12.0002L13.145 8.85023C12.945 8.65023 12.945 8.34023 13.145 8.14023C13.345 7.94023 13.655 7.94023 13.855 8.14023L17.355 11.6402C17.555 11.8402 17.555 12.1502 17.355 12.3502L13.855 15.8502C13.755 15.9502 13.625 16.0002 13.505 16.0002L13.495 16.0102Z"
                fill="currentColor" />
        </svg>
    </button>
</body>

</html>
