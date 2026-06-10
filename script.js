const wrapper = document.querySelector('.wrapper');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');
const btnPopup = document.querySelector('.btnLogin-popup');
const iconClose = document.querySelector('.icon-close');

// Pindah ke Register
registerLink.addEventListener('click', () => {
    wrapper.classList.add('active');
});

// Pindah ke Login
loginLink.addEventListener('click', () => {
    wrapper.classList.remove('active');
});

// Buka Popup
btnPopup.addEventListener('click', () => {
    wrapper.classList.add('active-popup');
});

// Tutup Popup
iconClose.addEventListener('click', () => {
    wrapper.classList.remove('active-popup');
});

