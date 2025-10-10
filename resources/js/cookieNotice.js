function insertNotice() {
    if (document.cookie.includes("cookie-notice-accepted")) {
        return;
    }

    const notice = document.createElement("div");
    notice.classList.add("cookie-notice");
    notice.innerHTML = `
		<div class="container">
			<div class="cookie-notice__content">
				<p>Сайт использует cookie-файлы, чтобы сделать ваше пребывание на нем максимально удобным. К cайту подключен сервис веб-аналитики Яндекс. Метрика, использующий cookie-файлы. Оставаясь на сайте, вы даете свое <a href="/agreement.pdf" target="_blank">согласие на обработку персональных данных</a> в порядке, указанном в <a href="/policy.pdf" target="_blank">Политике обработки персональных данных</a>.</p>
			</div>
			<button class="btn cookie-notice__button">OK</button>
		</div>
	`;
    document.body.appendChild(notice);

    notice
        .querySelector(".cookie-notice__button")
        .addEventListener("click", () => {
            document.cookie = "cookie-notice-accepted=true; path=/";
            notice.remove();
        });
}

insertNotice();
