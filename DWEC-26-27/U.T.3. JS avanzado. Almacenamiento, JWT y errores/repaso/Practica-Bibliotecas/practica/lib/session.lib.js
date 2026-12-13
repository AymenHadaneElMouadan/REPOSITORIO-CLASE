import {decodeToken} from './decode_token.js'

export const TOKEN_KEY = 'token_biblioteca';

export function checkToken(){
    const token = window.localStorage.getItem(TOKEN_KEY);

    if(!token){
        alert('El token de sesion no existe, vuelve a iniciar sesion');
        window.location = './index.html'
        return
    }

    try{
        const {exp} = decodeToken(token);
        if (exp * 1000 < Date.now()){
            throw new Error('Token Caducado');
        }
    }catch{
        window.localStorage.removeItem(TOKEN_KEY);
        alert('La sesion o no es valida o ha caducado')
        window.location = './index.html';
        return
    }
    return token;
}

export function renderUsuario(token){
    const{firstname : nombre, lastname : apellido} = decodeToken(token);
    document.querySelector('#tSpanUsuario').textContent = `${nombre} ${apellido}`;
}

