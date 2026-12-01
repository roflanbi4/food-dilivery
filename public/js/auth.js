function switchAuthTab(tab) {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const tabs = document.querySelectorAll('.auth-tab');
    if (tab === 'login') {
        loginForm.classList.remove('d-none');
        registerForm.classList.add('d-none');
        tabs[0].className = 'auth-tab flex-fill cursor-pointer position-relative active-tab';
        tabs[1].className = 'auth-tab flex-fill cursor-pointer position-relative inactive-tab';
    } else {
        loginForm.classList.add('d-none');
        registerForm.classList.remove('d-none');
        tabs[0].className = 'auth-tab flex-fill cursor-pointer position-relative inactive-tab';
        tabs[1].className = 'auth-tab flex-fill cursor-pointer position-relative active-tab';
    }
}
const starsContainer = document.getElementById('stars');
const ratingInput = document.getElementById('rating-input');
if (starsContainer) {
    const spans = starsContainer.querySelectorAll('span');
    let selected = 0;

    function renderStars() {
        spans.forEach((s, j) => {
            const filled = j < selected;
            s.textContent = filled ? '★' : '☆';
            s.style.color = filled ? '#FF3126' : '#9CA3AF';
        });
        if (ratingInput) {
            ratingInput.value = selected;
        }
    }

    spans.forEach((span, i) => {
        span.onmouseenter = () => {
            spans.forEach((s, j) => {
                const filled = j <= i;
                s.textContent = filled ? '★' : '☆';
                s.style.color = filled ? '#FF3126' : '#9CA3AF';
            });
        };
        span.onmouseleave = () => renderStars();
        span.onclick = () => {
            selected = i + 1;
            renderStars();
        };
    });
    renderStars();
    const dishesData = window.dishesData;
    let currentDishIndex = 0;

    function renderDish(index) {
        const dish = dishesData[index];
        if (!dish) return;

        const nameEl = document.getElementById('dish-name');
        if (nameEl) nameEl.textContent = dish.name;

        const ratings = dish.reviews ? dish.reviews.map(r => r.rating) : [];
        const avgRating = ratings.length > 0
            ? (ratings.reduce((a, b) => a + b, 0) / ratings.length).toFixed(1)
            : 'Нет оценок';
        const ratingEl = document.querySelector('.fs-56');
        if (ratingEl) ratingEl.textContent = avgRating;

        const starsEl = document.querySelector('.text-accent.fs-25');
        if (starsEl) {
            const starCount = ratings.length > 0
                ? Math.round(ratings.reduce((a, b) => a + b, 0) / ratings.length)
                : 0;
            starsEl.textContent = '★'.repeat(starCount) + '☆'.repeat(5 - starCount);
        }

        const countEl = document.getElementById('reviews-count-text');
        if (countEl) {
            const reviewCount = ratings.length;
            countEl.textContent = `из 5 · ${reviewCount} отзывов`;
        }

        const recommendEl = document.querySelector('.text-success.fs-12');
        if (recommendEl) {
            const recommendCount = ratings.filter(r => r >= 4).length;
            const recommendPct = ratings.length > 0
                ? Math.round((recommendCount / ratings.length) * 100)
                : 0;
            recommendEl.textContent = `${recommendPct}% рекомендуют`;
        }

        const reviewsList = document.querySelector('.mt-5');
        if (reviewsList && dish.reviews) {
            const reviewsHtml = dish.reviews.map(review => `
                <div class="review-item mb-3 pb-3 border-bottom border-border-color">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-semibold text-white fs-14">${review.user ? review.user.full_name : 'Пользователь'}</span>
                        <span class="text-secondary fs-11">${review.created_at ? new Date(review.created_at).toLocaleDateString('ru-RU') : ''}</span>
                    </div>
                    <div class="text-accent fs-14">${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}</div>
                    <p class="text-secondary mb-0 fs-13">${review.comment || ''}</p>
                </div>
            `).join('') || '<p class="text-secondary">Пока нет отзывов</p>';
            reviewsList.innerHTML = '<h5 class="fw-semibold text-white mb-3 fs-18">Отзывы покупателей</h5>' + reviewsHtml;
        }

        const prevBtn = document.getElementById('dish-prev');
        const nextBtn = document.getElementById('dish-next');
        if (prevBtn) prevBtn.disabled = index <= 0;
        if (nextBtn) nextBtn.disabled = index >= dishesData.length - 1;
    }

    document.getElementById('dish-prev')?.addEventListener('click', () => {
        if (currentDishIndex > 0) {
            currentDishIndex--;
            renderDish(currentDishIndex);
        }
    });

    document.getElementById('dish-next')?.addEventListener('click', () => {
        if (currentDishIndex < dishesData.length - 1) {
            currentDishIndex++;
            renderDish(currentDishIndex);
        }
    });

    renderDish(0);
}