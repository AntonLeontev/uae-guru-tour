import Swiper from "swiper";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import "swiper/css/effect-fade";
import { Navigation, Pagination, EffectFade } from "swiper/modules";
import throttle from "./throttle";
import "./utmHandling";
import "./cookieNotice";

import.meta.glob([
    "/resources/images/**",
    "/resources/fonts/**",
    "/resources/video/**",
]);

import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

import PhoneNumberHandler from "./PhoneNumberHandler";
window.PNH = new PhoneNumberHandler();

import axios from "axios";
window.axios = axios;

// Initialize Swipers
document.addEventListener("DOMContentLoaded", function () {
    // Places Swiper
    const placesSwiper = new Swiper(".places-swiper", {
        modules: [Pagination],
        slidesPerView: 1,
        spaceBetween: 16,
        loop: false,
        // navigation: {
        //   nextEl: ".places-swiper-button-next",
        //   prevEl: ".places-swiper-button-prev",
        // },
        pagination: {
            el: ".places-swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 16,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 16,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 16,
            },
        },
    });

    // Team Swiper
    const teamSwiper = new Swiper(".team-swiper", {
        modules: [Pagination],
        slidesPerView: 1,
        spaceBetween: 16,
        loop: false,
        pagination: {
            el: ".team-swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 16,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 16,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 16,
            },
        },
    });

    // Awards (Info) Swiper - fade effect, single active slide
    const awardsSwiper = new Swiper(".awards-swiper", {
        modules: [Pagination, EffectFade],
        slidesPerView: 1,
        effect: "fade",
        fadeEffect: { crossFade: true },
        speed: 500,
        autoplay: {
            delay: 2000,
        },
        loop: true,
        allowTouchMove: true,
        pagination: {
            el: ".awards-swiper-pagination",
            clickable: true,
            bulletClass: "awards__info-dot",
            bulletActiveClass: "awards__info-dot--active",
            renderBullet: function (index, className) {
                const isActive = className.includes("awards__info-dot--active");
                const inactiveClass = isActive
                    ? ""
                    : " awards__info-dot--inactive";
                return `<span class="awards__info-dot${inactiveClass}"></span>`;
            },
        },
    });

    awardsSwiper.enable();

    const header = document.querySelector("header");

    if (header) {
        const evaluateHeaderColor = (scrollPosition) => {
            if (scrollPosition > 0) {
                header.classList.add("header--blue");
            } else {
                header.classList.remove("header--blue");
            }
        };

        let ticking = false;

        const onScroll = () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(() => {
                    const scrollPosition =
                        window.scrollY ||
                        document.documentElement.scrollTop ||
                        0;
                    evaluateHeaderColor(scrollPosition);
                    ticking = false;
                });
            }
        };

        const throttledOnScroll = throttle(onScroll, 200);

        // Установить начальное состояние при загрузке
        evaluateHeaderColor(
            window.scrollY || document.documentElement.scrollTop || 0
        );

        // Отслеживать прокрутку
        window.addEventListener("scroll", throttledOnScroll, { passive: true });
    }

	const toTopButton = document.querySelector(".button-up");
    if (toTopButton) {
        toTopButton.addEventListener("click", (e) => {
            if (
                !e.target
                    .closest(".button-up")
                    .classList.contains("button-up--active")
            ) {
                return;
            }

            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        window.addEventListener(
            "scroll",
            throttle(() => {
                if (window.scrollY > 200) {
                    toTopButton.classList.add("button-up--active");
                } else {
                    toTopButton.classList.remove("button-up--active");
                }
            }, 200)
        );
    }

    const origin = window.location.origin;
    document.addEventListener("click", (event) => {
        if (
            !event.target.closest("a") ||
            !event.target.closest("a")?.href.startsWith(origin)
        ) {
            return;
        }

        if (!event.target.closest("a")?.href.includes("#")) {
            return;
        }

        event.preventDefault();

        const href = event.target.closest("a").href;
        const id = href.split("#")[1];
        const element = document.getElementById(id);
        element.scrollIntoView({ behavior: "smooth" });
    });
});
