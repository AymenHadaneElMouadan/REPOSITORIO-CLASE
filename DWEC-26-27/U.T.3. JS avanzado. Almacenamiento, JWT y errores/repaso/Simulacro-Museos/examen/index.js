import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";
import { AuthSerivce } from "./services/AuthService.js";
import { TOKEN_KEY } from "./lib/session.lib.js";

setup();

function setup(){
    window.localStorage.removeItem = TOKEN_KEY

    document.querySelector('#tButValidar').addEventListener('click', loginHandler);
}

async function loginHandler(){
    const username = document.querySelector('#tTxtUsuario').value.trim();

    const password = document.querySelector('#tPwdClave').value

    if(!username || !password){
        alert('Los datos del usuario son errones');
        return;
    }
    try{
        openSpinner();
        const token = await (new AuthSerivce().validateUser(username, password));
        window.localStorage.setItem(TOKEN_KEY, token);
        window.location = './seleccionar_museo.html';
    }catch(error){
        alert('El usuario no esta regitrado en la BBDD' + error.message);
    }finally{
        closeSpinner();
    }
}
