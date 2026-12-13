// TODO
import { AuthService } from "./services/AuthService.js";
import { BibliotecaService } from "./services/BibliotecaService.js";
import { TOKEN_KEY } from "./lib/session.lib.js";
import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";

setup();

function setup(){
    window.localStorage.removeItem = TOKEN_KEY;

    document.querySelector('#tButEntrar').addEventListener('click', loginHandler)
}

async function loginHandler(){
    const username = document.querySelector('#tTxtUsuario').value.trim();

    const password = document.querySelector('#tPwdClave').value;

    if(!username || !password){
        alert('El usuario y contrasena estan vacios');
        return;
    }
    
    try{
        openSpinner();
        const token = await (new AuthService().validateUser(username, password));
        window.localStorage.setItem(TOKEN_KEY,token);
        window.location = './seleccionar_biblioteca.html';
    }catch(error){
        alert('El login del usurio a fallado. ERROR: ' + error.message);
    }finally{
        closeSpinner();
    }
}
