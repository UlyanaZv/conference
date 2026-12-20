document.addEventListener('DOMContentLoaded', function () {

    // Проверка форм перед отправкой
    const forms = document.querySelectorAll('form');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(function (field) {

                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('invalid');
                } else {
                    field.classList.remove('invalid');
                }

            });

            if (!valid) {
                event.preventDefault();
                alert('Заполните все обязательные поля.');
            }

        });

    });

    // Маска телефона
    const phoneInput = document.querySelector('input[name="phone"]');

    if (phoneInput) {

        phoneInput.addEventListener('input', function () {

            let digits = this.value.replace(/\D/g, '');

            if (digits.length > 11) {
                digits = digits.slice(0, 11);
            }

            if (digits.length === 11 && digits[0] === '8') {
                this.value =
                    digits.slice(0, 1) + '(' +
                    digits.slice(1, 4) + ')' +
                    digits.slice(4, 7) + '-' +
                    digits.slice(7, 9) + '-' +
                    digits.slice(9, 11);
            }

        });

    }

    // Подтверждение отправки отзыва
    const reviewForms = document.querySelectorAll(
        'form:has(textarea[name="review_text"])'
    );

    reviewForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm('Отправить отзыв?')) {
                event.preventDefault();
            }
        });
    });

});