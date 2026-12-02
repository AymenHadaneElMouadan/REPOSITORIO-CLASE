import { AuthService } from "../services/auth-service.js";

if(window.localStorage.getItem('token-playmobil')){
    window.localStorage.removeItem('token-playmobil');
}

tFrmLogin.addEventListener('submit', async e =>{
    //e.preventDefault();

    const username = tTxtUsername.value;
    const password = tPwdPassword.value;

    try{
        openSpinner();
        const service = new AuthService();
        const token = await service.validateUser(username, password);
        window.localStorage.setItem('token-playmobil');
    }catch(error){
        alert('Hay un problema en el login' + error.message);
    }finally{
        closeSpinner();
    }

});