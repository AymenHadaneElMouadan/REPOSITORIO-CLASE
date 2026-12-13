// Trozo de examen "decodeToken" + export.
// Único cambio: el payload de un JWT va en Base64URL (usa - y _ en lugar de + y /).
// atob solo entiende Base64 normal, así que se sustituyen antes; si no, algunos tokens fallan.
export function decodeToken(token) {
    const parseJwt = token => {
        try {
            const base64 = token.split('.')[1].replaceAll('-', '+').replaceAll('_', '/');
            return JSON.parse(atob(base64));
        } catch (error) {
            throw new Error(`Problem decoding token "${token}": ${error.message}.`);
        }
    }
    const tokenDecodificado = parseJwt(token);
    return tokenDecodificado;
}
