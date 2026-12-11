document.querySelector('.menu-button')?.addEventListener('click', () => {
    document.querySelector('.sidebar')?.classList.toggle('open');
});

document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
        if (!window.confirm(button.dataset.confirm)) event.preventEvent();
    });
});
