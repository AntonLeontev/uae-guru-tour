@props(['isBlue' => false, 'id'])

<section id="{{ $id }}" @class(['form-section', 'form-section--blue' => $isBlue]) x-data="{
    loading: false,
    errors: {},

    onInput(e) {
        PNH.inputHandler(e);
    },

    onKeydown(e) {
        PNH.keydownHandler(e);
    },

    onPaste(e) {
        PNH.pasteHandler(e);
    },

    submit() {
        this.loading = true;
        this.errors = {};

        let form = new FormData(this.$event.target);

        axios.post('/form', form).then((response) => {
                this.$dispatch('modal', { content: 'success' });
                this.$event.target.reset();
				localStorage.removeItem('utmData');
            }).catch((error) => {
                this.errors = error.response.data.errors;
            })
            .finally(() => {
                this.loading = false;
            });
    },
}">
    <div class="form-section__container">
        <div class="form-section__background">
            <picture>
                <source srcset="{{ Vite::asset('resources/images/form/form-background-hd.webp') }}" type="image/webp"
                    media="(min-width: 1920px)">
                <source srcset="{{ Vite::asset('resources/images/form/form-background.webp') }}" type="image/webp"
                    media="(min-width: 451px)">
                <img src="{{ Vite::asset('resources/images/form/form-background-mob.webp') }}" alt="Form background"
                    loading="lazy">
            </picture>
        </div>
        <div class="form-section__content container">
            <!-- Left Side - Form -->
            <div class="form-section__form-container">
                <!-- Form Header -->
                <div class="form-section__header">
                    <h2 class="form-section__title h2-title">Расскажите об идеальном туре, подберём 3&nbsp;варианта
                        через 30&nbsp;минут</h2>
                    <p class="form-section__subtitle">Если не знаете какой тур вам нужен, то поможем определиться.
                    </p>
                </div>

                <!-- Form Container -->
                <form class="form-section__form" @submit.prevent="submit">
                    <input type="hidden" name="utm_source" value="{{ request()->utm_source }}">
                    <input type="hidden" name="utm_medium" value="{{ request()->utm_medium }}">
                    <input type="hidden" name="utm_campaign" value="{{ request()->utm_campaign }}">
                    <input type="hidden" name="utm_content" value="{{ request()->utm_content }}">
                    <input type="hidden" name="utm_term" value="{{ request()->utm_term }}">
                    <!-- Input Fields -->
                    <div class="form-section__fields">
                        <!-- Name Input -->
                        <div class="form-section__field">
                            <div class="form-section__input-container">
                                <input type="text" placeholder="Имя" class="form-section__input" name="name">
                            </div>
                            <template x-if="errors.name">
                                <div class="form-section__error" x-text="errors.name"></div>
                            </template>
                        </div>

                        <!-- Phone Input -->
                        <div class="form-section__field">
                            <div class="form-section__input-container">
                                <input type="tel" placeholder="Телефон" class="form-section__input" name="phone"
                                    @input="onInput" @keydown="onKeydown" @paste="onPaste">
                            </div>
                            <template x-if="errors.phone">
                                <div class="form-section__error" x-text="errors.phone"></div>
                            </template>
                        </div>

                        <!-- Checkbox -->
                        <div class="form-section__checkbox-container" x-data="{ checked: false }">
                            <div class="form-section__checkbox-wrapper" @click="checked = !checked">
                                <input id="consent-{{ $id }}" type="checkbox" class="form-section__checkbox"
                                    x-model="checked" name="consent">
                                <svg class="form-section__checkbox-icon"
                                    :class="checked ? 'form-section__checkbox-icon--checked' : ''" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <label for="consent-{{ $id }}" class="form-section__checkbox-label">Даю согласие
                                на обработку
                                персональных данных</label>
                        </div>
                        <template x-if="errors.consent">
                            <div class="form-section__error" x-text="errors.consent"></div>
                        </template>
                    </div>

                    <!-- Button Container -->
                    <div class="form-section__buttons">
                        <button class="form-section__button form-section__button--primary" type="submit"
                            :disabled="loading" :class="{ 'form-section__button--loading': loading }">
                            <span class="btn__text" x-ref="btnText">Подобрать туры</span>
                            <svg class="loader" width="30" height="30" viewBox="0 0 50 50">
                                <circle cx="25" cy="25" r="20" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round" stroke-dasharray="60 120">
                                    <animateTransform attributeName="transform" type="rotate" from="0 25 25"
                                        to="360 25 25" dur="1s" repeatCount="indefinite"></animateTransform>
                                </circle>
                            </svg>
                        </button>
                        <a href="https://wa.me/79859217707"
                            class="form-section__button form-section__button--secondary">
                            <img src="{{ Vite::asset('resources/images/form/whatsapp-icon.svg') }}" alt="WhatsApp"
                                class="form-section__button-icon">
                            <span class="form-section__button-text form-section__button-text--desktop">Написать в
                                Whatsapp</span>
                            <span class="form-section__button-text form-section__button-text--mobile">WhatsApp</span>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Right Side - Chat Messages -->
            <div class="form-section__chat">
                <img src="{{ Vite::asset('resources/images/form/messages.webp') }}" alt="Form chat" loading="lazy">
            </div>
        </div>
    </div>
</section>
