import { decodeToken } from "./decode_token.js";

export const TOKEN_KEY = 'token_museo';

export function checkToken(){
    const token = window.localStorage.getItem(TOKEN_KEY);

    if(!token){
        alert('La sesion no se ha creado, vuevle a inicar sesion');
        window.location = 'index.html';
        return;
    }
    return token
}
export function renderUsuario(token){
    const {firstanme: nombre, lastname: apellido} = decodeToken(token);
    document.querySelector('#tSpanUsuario').textContent = `${nombre} ${apellido}`;
}