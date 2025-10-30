<?php

require_once __DIR__ . '/../model/modeloRegistro.php';
class RegistroPersonas
{

    public function insertarPersona(): void
    {

        try {

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // creamos un nuevo objeto (instanciar calses)
                $registro = new Registro(
                    // capturar los datos del front_ent html css js
                    $_POST['cedula'],
                    $_POST['nombre'],
                    $_POST['apellidos'],
                    $_POST['direccion'],
                    $_POST['telefono'],
                    $_POST['correo']

                );

                if ($registro->insertar()) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Registro exitoso']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar']);
                    exit;
                }
            }
        } catch (Exception $e) {

            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function actualizarPersona(): void
    {
        try {

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // creamos un nuevo objeto (instanciar calses)
                $registroActualizado = new Registro(
                    // capturar los datos del front_ent html css js  
                    $_POST['cedula'],
                    $_POST['nombre'],
                    $_POST['apellidos'],
                    $_POST['direccion'],
                    $_POST['telefono'],
                    $_POST['correo']

                );

                if ($registroActualizado->actualizar($_POST['cedula'])) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Registro Actualizado exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al actualizar']);
                    exit;
                }
            }
        } catch (Exception $e) {

            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function eliminarPersona(): void
    {
        try {

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // creamos un nuevo objeto (instanciaralses)
                $registroEliminado = new Registro();
                $cedula = $_POST['cedula'];
                if ($registroEliminado->eliminar($cedula)) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Registro eliminado exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al eliminar']);
                    exit;
                }
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }


    public function listar(): void
    {
        try {
            $registros = new Registro();
            echo $datos = $registros->listar();
            exit;
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }


public function listarID(): void
    {
        try {

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                // creamos un nuevo objeto (instanciaralses)
                $registroID = new Registro(
                    $cedula = $_POST['cedula']);
                    $datos = $registroID ->listarID($cedula);
                
                if ($registroID->listarID($cedula)) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => $datos]);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al listar']);
                    exit;
                }
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }



}
$controlador = new RegistroPersonas();
$ruta = $_GET['ruta'] ?? '';
switch ($ruta) {
    case 'registrar':
        $controlador->insertarPersona();
        break;
    case 'actualizar':
        $controlador->actualizarPersona();
        break;
    case 'eliminar':
        $controlador->eliminarPersona();
        break;
        case '':
        $controlador->listar();
        break;
    default:
        die("Ruta no encontrada");
        break;
}
