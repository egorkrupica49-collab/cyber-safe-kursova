document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-menu]');
    if (menuButton && menu) {
        menuButton.addEventListener('click', () => menu.classList.toggle('hidden'));
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-flash]').forEach((flash) => {
        setTimeout(() => flash.classList.add('opacity-0'), 5000);
        setTimeout(() => flash.remove(), 5600);
    });

    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.querySelector('[data-image-preview]');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (!file) {
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('Розмір зображення перевищує 2 МБ.');
                imageInput.value = '';
                return;
            }
            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.remove('hidden');
        });
    }

    const passwordInput = document.querySelector('[data-password-meter]');
    const bar = document.querySelector('[data-strength-bar]');
    const label = document.querySelector('[data-strength-label]');
    if (passwordInput && bar && label) {
        const levels = [
            { text: 'Дуже слабкий', color: 'bg-rose-500', width: '20%' },
            { text: 'Слабкий', color: 'bg-orange-500', width: '40%' },
            { text: 'Середній', color: 'bg-amber-400', width: '60%' },
            { text: 'Надійний', color: 'bg-lime-500', width: '80%' },
            { text: 'Дуже надійний', color: 'bg-emerald-600', width: '100%' },
        ];

        passwordInput.addEventListener('input', () => {
            const value = passwordInput.value;
            let score = 0;
            if (value.length >= 8) score++;
            if (value.length >= 12) score++;
            if (/[a-zа-я]/.test(value) && /[A-ZА-Я]/.test(value)) score++;
            if (/\d/.test(value)) score++;
            if (/[^\w\s]/.test(value)) score++;

            const level = levels[Math.max(0, Math.min(score, 5) - 1)] || levels[0];
            bar.className = `h-2 rounded-full transition-all ${level.color}`;
            bar.style.width = value ? level.width : '0';
            label.textContent = value ? level.text : '';
        });
    }

    const toggle = document.querySelector('[data-toggle-password]');
    if (toggle && passwordInput) {
        toggle.addEventListener('click', () => {
            const hidden = passwordInput.type === 'password';
            passwordInput.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'Сховати' : 'Показати';
        });
    }
});
