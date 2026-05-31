<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth');
    }

    public function index() {
        return 'Mostrando Albumes de usuario';
    }

    public function getCrear() {
        return 'Mostrando Formulario de Creación de Albúm';
    }

    public function postCrear() {
        return 'Almacenando Album en DB';
    }

    public function getActualizar() {
        return 'Mostrando Formulario de Actualización de Albúm';
    }

    public function postActualizar() {
        return 'Actualizando de Albúm';
    }

    public function postEliminar() {
        return 'Eliminando Album';
    }

    public function missingMethod($parameters=array()) {
        abort(404);
    }
}