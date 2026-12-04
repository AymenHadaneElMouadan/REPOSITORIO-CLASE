import { decodeToken } from '../lib/decode-token.lib.js';

const userDiv = document.querySelector('#tDivUser');
const loginButton = document.querySelector('#tButLogin');

showUser();
setupLoginButton();

function showUser() {
    const token = window.localStorage.getItem('token-playmobil');
    if (!token) {
        userDiv.textContent = '';
        loginButton.textContent = 'Iniciar sesión';
        return;
    }

    try {
        const decodedToken = decodeToken(token);
        userDiv.textContent = `${decodedToken.firstname ?? ''} ${decodedToken.lastname ?? ''}`.trim();
        loginButton.textContent = 'Cerrar sesión';
    } catch (error) {
        window.localStorage.removeItem('token-playmobil');
        userDiv.textContent = '';
        loginButton.textContent = 'Iniciar sesión';
    }
}

function setupLoginButton() {
    loginButton.addEventListener('click', () => {
        const token = window.localStorage.getItem('token-playmobil');
        if (token) {
            window.localStorage.removeItem('token-playmobil');
        }
        window.location.href = './login.html';
    });
}
