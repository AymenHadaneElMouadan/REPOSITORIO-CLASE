export class AuthService {
    static URL = 'http://localhost:8081/api/login_user';

    async validateUser(username, password) {
        let response;
        try {
            const body = new URLSearchParams();
            body.append('username', username);
            body.append('password', password);

            response = await fetch(AuthService.URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json'
                },
                body
            });
        } catch (error) {
            throw new Error(`Cannot validate user: ${error.message}`);
        }

        // Comprueba si el fetch fue correcto
        if (!response.ok) {
            throw new Error(`Cannot validate user: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot validate user: invalid JSON response`);
        }

        if (!response.ok || !data.ok) {
            throw new Error(`Cannot validate user: ${data.message ?? `${response.status} ${response.statusText}`}`);
        }

        return data.accessToken;
    }
}