<?php
declare(strict_types=1);

final class Entrada{
    public static function id(mixed $valor): ?int{
        $validar = filter_var($valor, FILTER_VALIDATE_INT, ['min_tange' => 1]);

        if($validar === false){
            return null;
        }
 
        return $validar;
    }
    public static function texto (mixed $valor): ?string{
        $validar = !is_string($valor);
    }
    public static function fecha(mixed $valor): ?string{

    }
}