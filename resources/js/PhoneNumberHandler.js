export default class PhoneNumberHandler {
    // Переменная для отслеживания последнего значения
    lastValue = "";

    /**
     * Форматирует телефонный номер по маске +7(999)999-99-99
     * Автоматически добавляет +7 при вводе цифр
     */
    formatPhoneNumber(value) {
        // Если поле полностью пустое, возвращаем пустую строку
        if (!value) {
            return "";
        }

        // Удаляем все символы кроме цифр
        let cleaned = value.replace(/\D/g, "");

        // Если нет цифр, возвращаем пустую строку
        if (!cleaned) {
            return "";
        }

        // Если номер начинается с 8, заменяем на 7
        if (cleaned.startsWith("8")) {
            cleaned = "7" + cleaned.slice(1);
        }

        // Если номер не начинается с 7, добавляем 7 в начало
        if (!cleaned.startsWith("7")) {
            cleaned = "7" + cleaned;
        }

        // Ограничиваем длину до 11 цифр (7 + 10 цифр номера)
        cleaned = cleaned.slice(0, 11);

        // Если только код страны 7, возвращаем +7
        if (cleaned === "7") {
            return "+7";
        }

        // Применяем маску +7(999)999-99-99
        let formatted = "+7";

        if (cleaned.length > 1) {
            formatted += "(" + cleaned.slice(1, 4);
        }
        if (cleaned.length >= 4) {
            formatted += ")";
        }
        if (cleaned.length > 4) {
            formatted += cleaned.slice(4, 7);
        }
        if (cleaned.length > 7) {
            formatted += "-" + cleaned.slice(7, 9);
        }
        if (cleaned.length > 9) {
            formatted += "-" + cleaned.slice(9, 11);
        }

        return formatted;
    }

    /**
     * Вычисляет корректную позицию курсора после форматирования
     */
    getNewCursorPosition(oldValue, newValue, oldCursor, isInput = false) {
        // Если новое значение пустое, курсор в начало
        if (!newValue) {
            return 0;
        }

        // Если новое значение только +7, курсор в конец
        if (newValue === "+7") {
            return 2;
        }

        // При вводе символа - ставим курсор после добавленного символа
        if (isInput && newValue.length > oldValue.length) {
            // Считаем сколько цифр было введено
            const oldDigits = (oldValue.match(/\d/g) || []).length;
            const newDigits = (newValue.match(/\d/g) || []).length;

            if (newDigits > oldDigits) {
                // Находим позицию после новой цифры
                let digitCount = 0;
                for (let i = 0; i < newValue.length; i++) {
                    if (/\d/.test(newValue[i])) {
                        digitCount++;
                        if (digitCount === newDigits) {
                            return i + 1;
                        }
                    }
                }
            }
        }

        // Если курсор был в начале старого значения, ставим после +7 в новом
        if (oldCursor <= 2 && newValue.startsWith("+7")) {
            return 2;
        }

        // Считаем количество цифр до позиции курсора в старом значении
        let digitsBeforeCursor = 0;
        for (let i = 0; i < oldCursor && i < oldValue.length; i++) {
            if (/\d/.test(oldValue[i])) {
                digitsBeforeCursor++;
            }
        }

        // Находим позицию после такого же количества цифр в новом значении
        let digitCount = 0;
        for (let i = 0; i < newValue.length; i++) {
            if (/\d/.test(newValue[i])) {
                digitCount++;
                if (digitCount === digitsBeforeCursor) {
                    return i + 1;
                }
            }
        }

        return newValue.length;
    }

    inputHandler(e) {
        const cursorPosition = e.target.selectionStart;
        const currentValue = e.target.value;

        const newValue = this.formatPhoneNumber(currentValue);
        e.target.value = newValue;

        // Вычисляем новую позицию курсора (передаем флаг isInput = true)
        const newCursorPosition = this.getNewCursorPosition(
            this.lastValue,
            newValue,
            cursorPosition,
            true
        );

        // Устанавливаем курсор в правильную позицию
        setTimeout(() => {
            e.target.setSelectionRange(newCursorPosition, newCursorPosition);
        }, 0);

        this.lastValue = newValue;
    }

    keydownHandler(e) {
        const cursorPosition = e.target.selectionStart;
        const currentValue = e.target.value;

        // Для backspace - если курсор стоит после символа форматирования, перемещаем его через этот символ
        if (e.key === "Backspace" && cursorPosition > 0) {
            const charBefore = currentValue[cursorPosition - 1];
            if (charBefore && /[()\\-]/.test(charBefore)) {
                e.preventDefault();
                // Находим предыдущую цифру и удаляем её
                let newValue = currentValue;
                for (let i = cursorPosition - 2; i >= 0; i--) {
                    if (/\d/.test(newValue[i])) {
                        newValue = newValue.slice(0, i) + newValue.slice(i + 1);
                        break;
                    }
                }
                const formatted = this.formatPhoneNumber(newValue);
                e.target.value = formatted;

                // Позиционируем курсор
                const newCursorPos = this.getNewCursorPosition(
                    currentValue,
                    formatted,
                    cursorPosition - 1
                );
                setTimeout(() => {
                    e.target.setSelectionRange(newCursorPos, newCursorPos);
                }, 0);

                this.lastValue = formatted;
            }
        }
    }

    // Обработчик вставки для поля телефона
    pasteHandler(e) {
        e.preventDefault();
        const pastedText = (e.clipboardData || window.clipboardData).getData(
            "text"
        );
        const formatted = this.formatPhoneNumber(pastedText);
        e.target.value = formatted;
        this.lastValue = formatted;
        setTimeout(() => {
            e.target.setSelectionRange(formatted.length, formatted.length);
        }, 0);
    }
}
