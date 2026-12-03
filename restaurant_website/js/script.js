// ===== Mobile navigation =====
const navToggle = document.getElementById('navToggle');
const mainNav = document.getElementById('mainNav');
if (navToggle) {
    navToggle.addEventListener('click', function () {
        const open = mainNav.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', open);
    });
}

// ===== Menu search + category filter =====
const searchBox = document.getElementById('menuSearch');
const filterButtons = document.querySelectorAll('.filter-btn');
const menuCards = document.querySelectorAll('.menu-card');
let currentCategory = 'all';

function filterMenu() {
    const term = searchBox ? searchBox.value.trim().toLowerCase() : '';
    let visible = 0;
    menuCards.forEach(function (card) {
        const matchesCategory = currentCategory === 'all' || card.dataset.category === currentCategory;
        const matchesSearch = card.dataset.name.indexOf(term) !== -1;
        const show = matchesCategory && matchesSearch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const msg = document.getElementById('noResults');
    if (msg) msg.hidden = visible !== 0;
}

filterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
        filterButtons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        currentCategory = btn.dataset.category;
        filterMenu();
    });
});
if (searchBox) searchBox.addEventListener('input', filterMenu);

// ===== Form validation (runs before the form is sent to PHP) =====
function showError(field, text) {
    clearError(field);
    field.classList.add('invalid');
    const p = document.createElement('p');
    p.className = 'field-error';
    p.textContent = text;
    field.insertAdjacentElement('afterend', p);
}
function clearError(field) {
    field.classList.remove('invalid');
    const next = field.nextElementSibling;
    if (next && next.classList.contains('field-error')) next.remove();
}

function checkField(field) {
    const value = field.value.trim();
    const label = field.closest('div, form').querySelector('label[for="' + field.id + '"]');
    const labelText = label ? label.textContent.toLowerCase() : 'this field';

    if (field.required && value === '') return 'Please fill in ' + labelText + '.';
    if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'Enter a valid email address.';
    if (field.type === 'tel' && !/^\+?[0-9 ]{9,15}$/.test(value)) return 'Enter a valid phone number.';
    if (field.name === 'guests') {
        const n = parseInt(value, 10);
        if (isNaN(n) || n < 1 || n > 20) return 'Guests must be between 1 and 20.';
    }
    if (field.name === 'reservation_date' && value < new Date().toISOString().split('T')[0]) {
        return 'The date cannot be in the past.';
    }
    if (field.name === 'reservation_time' && (value < '09:00' || value > '22:00')) {
        return 'Choose a time between 09:00 and 22:00.';
    }
    if (field.name === 'message' && value.length < 10) return 'Your message should be at least 10 characters.';
    return '';
}

document.querySelectorAll('.validate-form').forEach(function (form) {
    const fields = form.querySelectorAll('input, textarea');
    form.addEventListener('submit', function (event) {
        let ok = true;
        fields.forEach(function (field) {
            const problem = checkField(field);
            if (problem) { showError(field, problem); ok = false; } else { clearError(field); }
        });
        if (!ok) event.preventDefault();
    });
    fields.forEach(function (field) {
        field.addEventListener('input', function () { clearError(field); });
    });
});

// Stop people picking past dates in the reservation form
const dateInput = document.getElementById('reservation_date');
if (dateInput) dateInput.min = new Date().toISOString().split('T')[0];
