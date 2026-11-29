const menuToggle = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');
const navClose = document.querySelector('.nav-close');
const navBackdrop = document.querySelector('.nav-backdrop');

function openMenu() {
    mainNav?.classList.add('open');
    navBackdrop?.classList.add('open');
    menuToggle?.setAttribute('aria-expanded', 'true');
    document.body.classList.add('nav-open');
}

function closeMenu() {
    mainNav?.classList.remove('open');
    navBackdrop?.classList.remove('open');
    menuToggle?.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('nav-open');
}

menuToggle?.addEventListener('click', (event) => {
    event.stopPropagation();
    mainNav?.classList.contains('open') ? closeMenu() : openMenu();
});

navClose?.addEventListener('click', closeMenu);
navBackdrop?.addEventListener('click', closeMenu);

mainNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
});

window.addEventListener('resize', () => {
    if (window.innerWidth > 900) closeMenu();
});

function setupFilters(buttonSelector, itemSelector, dataAttribute, gridSelector) {
    const buttons = document.querySelectorAll(buttonSelector);
    const items = document.querySelectorAll(itemSelector);
    const grid = document.querySelector(gridSelector);
    if (!buttons.length || !items.length || !grid) return;

    const emptyMessage = document.createElement('p');
    emptyMessage.className = 'filter-empty';
    emptyMessage.textContent = 'لا توجد نتائج لهذا التصنيف.';
    emptyMessage.hidden = true;
    emptyMessage.setAttribute('role', 'status');
    grid.append(emptyMessage);

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            buttons.forEach((item) => item.classList.remove('active'));
            button.classList.add('active');
            const filter = button.dataset.filter;
            let visible = 0;

            items.forEach((item) => {
                const matches = filter === 'all' || item.dataset[dataAttribute] === filter;
                item.style.display = matches ? '' : 'none';
                if (matches) visible++;
            });
            emptyMessage.hidden = visible > 0;
        });
    });
}

setupFilters('.member-filter', '.member-card', 'grade', '.grid-4');
setupFilters('.activity-filter', '.activity-card, .featured[data-category]', 'category', '.grid-3');

const anonymous = document.querySelector('#is-anonymous');
const nameField = document.querySelector('#student-name');

function updateAnonymousName() {
    if (anonymous.checked && nameField) {
        nameField.value = '';
        nameField.disabled = true;
    } else if (nameField) {
        nameField.disabled = false;
    }
}

if (anonymous && nameField) {
    updateAnonymousName();
    anonymous.addEventListener('change', updateAnonymousName);
}

document.querySelectorAll('form[method="POST"]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton?.disabled) {
            event.preventDefault();
        } else if (submitButton) {
            submitButton.dataset.submitting = 'true';
            submitButton.disabled = true;
        }
    });
});

window.addEventListener('pageshow', () => {
    document.querySelectorAll('button[data-submitting="true"]').forEach((button) => {
        button.disabled = false;
        delete button.dataset.submitting;
    });
});
