document.addEventListener("DOMContentLoaded", function () {
    // Созранение utm меток
    const hasUtmParams = /[?&]utm_(source|medium|campaign|content|term)=/i.test(
        window.location.search
    );

    if (hasUtmParams) {
        const utm_params = window.location.search.match(
            /[?&]utm_(source|medium|campaign|content|term)=([^&]*)/g
        );

        let utmData = {};

        utm_params.forEach((param) => {
            const [key, value] = param.split("=");
            utmData[key.substring(1)] = decodeURI(value);
        });

        localStorage.setItem("utmData", JSON.stringify(utmData));
    }

    if (localStorage.getItem("utmData")) {
        const utmData = JSON.parse(localStorage.getItem("utmData"));

        console.log(utmData);

        if (utmData.utm_source) {
            document
                .querySelectorAll('input[name="utm_source"]')
                .forEach((input) => {
                    input.value = utmData.utm_source;
                });
        }
        if (utmData.utm_medium) {
            document
                .querySelectorAll('input[name="utm_medium"]')
                .forEach((input) => {
                    input.value = utmData.utm_medium;
                });
        }
        if (utmData.utm_campaign) {
            document
                .querySelectorAll('input[name="utm_campaign"]')
                .forEach((input) => {
                    input.value = utmData.utm_campaign;
                });
        }
        if (utmData.utm_content) {
            document
                .querySelectorAll('input[name="utm_content"]')
                .forEach((input) => {
                    input.value = utmData.utm_content;
                });
        }
        if (utmData.utm_term) {
            document
                .querySelectorAll('input[name="utm_term"]')
                .forEach((input) => {
                    input.value = utmData.utm_term;
                });
        }
    }
});
