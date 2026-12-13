<?php

declare(strict_types=1);

const LIMITE_PORTADA = 2 * 1024 * 1024;
const DIRECTORIO_PORTADAS = __DIR__ . '/../storage/portadas';
const EXTENSIONES_PORTADA = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validarTitulo(mixed $valor): array
{
    if (!is_string($valor)) {
        return ['', 'Debe ser texto.'];
    }

    $titulo = trim($valor);

    if ($titulo === '') {
        return [$titulo, 'El título es obligatorio.'];
    }

    if (mb_strlen($titulo, 'UTF-8') > 120) {
        return [$titulo, 'El título no puede superar 120 caracteres.'];
    }

    return [$titulo, null];
}

function validarPaginas(mixed $valor): array
{
    if (!is_string($valor)) {
        return ['', null, 'Debe ser texto.'];
    }

    $texto = trim($valor);
    $numero = filter_var($texto, FILTER_VALIDATE_INT);

    if ($numero === false || $numero < 1 || $numero > 3000) {
        return [$texto, null, 'Introduce un entero entre 1 y 3000.'];
    }

    return [$texto, $numero, null];
}

function estructuraArchivoValida(mixed $archivo): bool
{
    return is_array($archivo)
        && is_int($archivo['error'] ?? null)
        && is_int($archivo['size'] ?? null)
        && is_string($archivo['tmp_name'] ?? null);
}

function mensajeErrorSubida(int $codigo): string
{
    return match ($codigo) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La portada supera el tamaño permitido por el servidor.',
        UPLOAD_ERR_PARTIAL => 'La portada solo se recibió en parte.',
        default => 'No se pudo recibir la portada.',
    };
}

function tamanoValido(int $tamano): bool
{
    return $tamano >= 1 && $tamano <= LIMITE_PORTADA;
}

function detectarMime(string $ruta): string|false
{
    return (new finfo(FILEINFO_MIME_TYPE))->file($ruta);
}

function revisarPortada(mixed $archivo): array
{
    if ($archivo === null) {
        return ['recibida' => false, 'error' => null];
    }

    if (!estructuraArchivoValida($archivo)) {
        return ['recibida' => false, 'error' => 'La portada no tiene una estructura válida.'];
    }

    if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return ['recibida' => false, 'error' => null];
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return ['recibida' => false, 'error' => mensajeErrorSubida($archivo['error'])];
    }

    if (!tamanoValido($archivo['size'])) {
        return ['recibida' => false, 'error' => 'La portada debe ocupar entre 1 byte y 2 MiB.'];
    }

    $mime = detectarMime($archivo['tmp_name']);

    if ($mime === false || !isset(EXTENSIONES_PORTADA[$mime])) {
        return ['recibida' => false, 'error' => 'La portada debe ser JPEG, PNG o WebP.'];
    }

    return [
        'recibida' => true,
        'error' => null,
        'tmp' => $archivo['tmp_name'],
        'mime' => $mime,
        'extension' => EXTENSIONES_PORTADA[$mime],
    ];
}

function generarNombre(string $extension): string
{
    return bin2hex(random_bytes(16)) . '.' . $extension;
}

function prepararDestino(string $nombre): string
{
    if (!is_dir(DIRECTORIO_PORTADAS) || !is_writable(DIRECTORIO_PORTADAS)) {
        throw new RuntimeException('El directorio de portadas no está disponible.');
    }

    $destino = DIRECTORIO_PORTADAS . '/' . $nombre;

    if (file_exists($destino)) {
        throw new RuntimeException('Ya existe un archivo con ese nombre.');
    }

    return $destino;
}

function nombrePortadaValido(mixed $nombre): bool
{
    return is_string($nombre) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $nombre) === 1;
}

function eliminarPortada(string $nombre): void
{
    if (!nombrePortadaValido($nombre)) {
        return;
    }

    $ruta = DIRECTORIO_PORTADAS . '/' . $nombre;

    if (is_file($ruta) && !unlink($ruta)) {
        error_log("No se pudo eliminar la portada $nombre");
    }
}

function guardarPortadaPrueba(): string
{
    $nombre = generarNombre('png');
    copy(__DIR__ . '/../pruebas/portada.png', DIRECTORIO_PORTADAS . '/' . $nombre);

    return $nombre;
}
