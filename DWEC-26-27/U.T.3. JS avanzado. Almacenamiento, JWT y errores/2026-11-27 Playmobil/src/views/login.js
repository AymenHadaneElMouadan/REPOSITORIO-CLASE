import { AuthService } from '../services/auth-service.js';
import { openSpinner, closeSpinner } from '../lib/spinner.lib.js';

const form = document.querySelector('#tFrmLogin');
const usernameInput = document.querySelector('#tTxtUsername');
const passwordInput = document.querySelector('#tPwdPassword');

if (window.localStorage.getItem('token-playmobil')) {
    window.localStorage.removeItem('token-playmobil');
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const username = usernameInput.value.trim();
    const password = passwordInput.value;

    try {
        openSpinner();
        const service = new AuthService();
        const token = await service.validateUser(username, password);
        window.localStorage.setItem('token-playmobil', token);
        window.location.href = './index.html';
    } catch (error) {
        alert(`Hay un problema en el login: ${error.message}`);
    } finally {
        closeSpinner();
    }
});