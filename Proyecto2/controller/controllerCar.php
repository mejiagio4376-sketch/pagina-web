<?php

require_once __DIR__ . '/../model/modelCar.php';

class RegistroCarros {

    public function insertarCarro():void{
        try{
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                // Creamos un nuevo objeto (instanciar clases)
                $carro = new Carro(
                    // Capturar los datos del Front-End - HTML - CSS - JS
                    $_POST['placa'],
                    $_POST['marca'],
                    $_POST['serie'],
                    $_POST['cilindraje'],
                    $_POST['modelo'],
                    (int)$_POST['kilometraje'],
                    $_POST['cedula_usuario']
                );
                if($carro->insertar()){
                    echo "Carro registrado exitosamente";
                    // echo json_encode(['estado' => 'ok', 'mensaje' => 'Carro registrado exitosamente.']);
                    exit;
                }else{
                    echo "Error al registrar el carro";
                    // echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar el carro.']);
                    exit;
                }

            }
        }catch(Exception $e){
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
            exit;
        }
    }


    public function actualizarCarro():void{
        try{
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                // Creamos un nuevo objeto (instanciar clases)
                $carroActualizado = new Carro(
                    // Capturar los datos del Front-End - HTML - CSS - JS
                    $_POST['placa'],
                    $_POST['marca'],
                    $_POST['serie'],
                    $_POST['cilindraje'],
                    $_POST['modelo'],
                    (int)$_POST['kilometraje'],
                    $_POST['cedula_usuario']
                );
                if($carroActualizado->actualizar($_POST['placa'])){
                    echo "Carro actualizado exitosamente";
                    // echo json_encode(['estado' => 'ok', 'mensaje' => 'Carro actualizado exitosamente.']);
                    exit;
                }else{
                    echo "Error al actualizar el carro";
                    // echo json_encode(['estado' => 'error', 'mensaje' => 'Error al actualizar el carro.']);
                    exit;
                }

            }
        }catch(Exception $e){
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
            exit;
        }
    }


    public function eliminarCarro():void{
        try{
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                // Obtenemos la placa del carro a eliminar
                $placa = $_POST['placa'];
                
                $carroEliminado = new Carro();
                
                if($carroEliminado->eliminar($placa)){
                    echo "Carro eliminado exitosamente";
                    // echo json_encode(['estado' => 'ok', 'mensaje' => 'Carro eliminado exitosamente.']);
                    exit;
                }else{
                    echo "Error al eliminar el carro";
                    // echo json_encode(['estado' => 'error', 'mensaje' => 'Error al eliminar el carro.']);
                    exit;
                }

            }
        }catch(Exception $e){
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
            exit;
        }
    }

    public function listar():void{
        try{
            $carros = new Carro();
            $datos = $carros->listar();
            echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            exit;
        }catch(Exception $e){
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
            exit;
        }
    }


    public function listarId():void{
        try{
            if($_SERVER['REQUEST_METHOD'] === 'GET'){
                // Obtenemos la placa del carro
                $placa = $_GET['placa'];
                
                $carroId = new Carro();
                $datos = $carroId->listarId($placa);
                
                if($datos){
                    echo json_encode(['estado' => 'ok', 'mensaje' => $datos]);
                    exit;
                }else{
                    echo "Error al listar el carro";
                    // echo json_encode(['estado' => 'error', 'mensaje' => 'Error al listar el carro.']);
                    exit;
                }

            }
        }catch(Exception $e){
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
            exit;
        }
    }

}

// Una instancia de la clase RegistroCarros
$controlador = new RegistroCarros();
$ruta = $_GET['ruta'] ?? '';

//Llamo al método correspondiente según la ruta
switch ($ruta) {
    case 'registrar':
        $controlador->insertarCarro();
        break;
    case 'actualizar':
        $controlador->actualizarCarro();
        break;
    case 'eliminar':
        $controlador->eliminarCarro();
        break;
    case '':
        $controlador->listar();
        break;
    case 'listarId':
        $controlador->listarId();
        break;
    default:
        die("Ruta no encontrada.");
        break;
}

//Requiero la vista
require_once '../index.php';

?>