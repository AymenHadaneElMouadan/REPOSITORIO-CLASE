<?php

declare(strict_types=1);

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Vista;

final class PlanetasControlador{
    public function __construct(private readonly FactoriaPDO $factoria){}

    public function mostrar(string $metodo, array $consulta, array $post):void{
        if(!Acceso::consultar()){
            return;
        }

        if ($metodo === 'POST'){
            if (!Acceso::gestionar()){
                return;
            }

            $accion = $post['accion'] ?? null;
            if($accion === 'crear'){
                $this->crear($post);
            } else{
                Vista::error(400,'La accion no es válida');
            }
            return;
        }

        if($metodo !== 'GET'){
            Vista::error(405, 'Metodo no soportado');
            return;
        }

        if(($consulta['accion'] ?? null) === 'nueva'){
            if(!Acceso::gestionar()){
                return;
            }

            Vista::mostrar('planeta/forumulario', [

            ])
        }
        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        if(!isset($consulta['id'])){
            Vista::mostrar('planeta/listado',[
                'titulo' => 'Planetas',
                'planetas' => $planetaRepositorio->listar()
            ]);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if($id === null){
            Vista::error(404, 'Identificado no valido');
            return;
        }
        $planeta = $planetaRepositorio->buscar($id);
        if($planeta === null){
            Vista::error(404, 'No hay ningun planeta con ese id');
            return;
        }

        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta
        ]);
    }
    private function crear(array $post):void{
        if(($post['accion'] ?? null) !== 'crear'){
            Vista::error(400, 'La accion no es valida');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null ){
            Vista::mostrar('planeta/formulario', [
                'titulo' => 'Creacion de un planeta',
                'error' => 'Escribe un nombre correcto'
            ], 400);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $id = $planetaRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Planeta creado');
        Vista::redirigir('/plaentas.php?id=' .$id);
    }
}