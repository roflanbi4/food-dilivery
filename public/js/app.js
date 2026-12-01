// Add novalidate to all forms
document.querySelectorAll('form').forEach(function(form) {
    form.setAttribute('novalidate', '');
});

// Form validation on submit
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.tagName !== 'FORM') return;

    let valid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

    // Clear previous errors
    form.querySelectorAll('.error-message').forEach(function(el) { el.remove(); });
    form.querySelectorAll('input, select, textarea').forEach(function(el) { el.style.borderColor = ''; });

    inputs.forEach(function(input) {
        if (!input.value.trim()) {
            valid = false;
            showError(input, 'Заполните это поле');
        } else {
            // Email validation
            if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim())) {
                valid = false;
                showError(input, 'Введите корректный адрес электронной почты');
            }
            // Phone validation
            if (input.name === 'phone') {
                const digits = input.value.replace(/\D/g, '');
                if (digits.length < 10) {
                    valid = false;
                    showError(input, 'Введите корректный номер телефона');
                }
            }
        }
    });

    // Password confirmation check
    const password = form.querySelector('input[name="password"]');
    const passwordConfirm = form.querySelector('input[name="password_confirmation"]');
    if (password && passwordConfirm && password.value && passwordConfirm.value) {
        if (password.value !== passwordConfirm.value) {
            valid = false;
            showError(passwordConfirm, 'Пароли не совпадают');
        }
    }

    if (!valid) {
        e.preventDefault();
    }
});

function showError(input, message) {
    input.style.borderColor = '#FF3126';
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.cssText = 'color: #FF3126; font-size: 12px; margin-top: 4px;';
    errorDiv.textContent = message;
    input.parentNode.appendChild(errorDiv);
}

// Clear error on input/change
document.addEventListener('input', function(e) {
    if (e.target.matches('input, select, textarea')) {
        e.target.style.borderColor = '';
        const errorMsg = e.target.parentNode.querySelector('.error-message');
        if (errorMsg) errorMsg.remove();
    }
});

// Live search on menu page (filters dish cards by name/description)
const searchInput = document.querySelector('input[name="search"]');
const dishCols = document.querySelectorAll('.row.g-3 > div[class*="col-"]');
if (searchInput && dishCols.length > 0) {
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        dishCols.forEach(function(col) {
            const card = col.querySelector('.card-custom');
            if (!card) return;
            const title = card.querySelector('h5');
            const desc = card.querySelector('.card-text, .text-secondary');
            const titleText = title ? title.textContent.toLowerCase() : '';
            const descText = desc ? desc.textContent.toLowerCase() : '';
            if (!query || titleText.includes(query) || descText.includes(query)) {
                col.style.display = '';
            } else {
                col.style.display = 'none';
            }
        });
    });
}