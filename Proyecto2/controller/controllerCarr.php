
<?php
require_once __DIR__ . '/../model/modeloCarro.php';

class CarroController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Carro();
    }

    public function listar(): void {
        try {
            $carros = $this->modelo->listar();
            echo json_encode([
                'estado' => 'ok',
                'datos' => $carros
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'estado' => 'error',
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function registrar(): void {
        try {
            $this->modelo = new Carro(
                $_POST['placa'],
                $_POST['marca'],
                $_POST['serie'],
                $_POST['cilindraje'],
                $_POST['modelo'],
                $_POST['kilometraje'],
                $_POST['cedula_usuario']
            );

            if ($this->modelo->insertar()) {
                echo json_encode([
                    'estado' => 'ok',
                    'mensaje' => 'Carro registrado exitosamente'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'estado' => 'error',
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function actualizar(): void {
        try {
            $this->modelo = new Carro(
                $_POST['placa'],
                $_POST['marca'],
                $_POST['serie'],
                $_POST['cilindraje'],
                $_POST['modelo'],
                $_POST['kilometraje'],
                $_POST['cedula_usuario']
            );

            if ($this->modelo->actualizar($_POST['placa'])) {
                echo json_encode([
                    'estado' => 'ok',
                    'mensaje' => 'Carro actualizado exitosamente'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'estado' => 'error',
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function eliminar(): void {
        try {
            if ($this->modelo->eliminar($_POST['placa'])) {
                echo json_encode([
                    'estado' => 'ok',
                    'mensaje' => 'Carro eliminado exitosamente'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'estado' => 'error',
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function listarPorId(): void {
        try {
            $carro = $this->modelo->listarID($_GET['placa']);
            if ($carro) {
                echo json_encode([
                    'estado' => 'ok',
                    'datos' => $carro
                ]);
            } else {
                echo json_encode([
                    'estado' => 'error',
                    'mensaje' => 'Carro no encontrado'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'estado' => 'error',
                'mensaje' => $e->getMessage()
            ]);
        }
    }
}

// Manejo de rutas
$controller = new CarroController();
$ruta = $_GET['ruta'] ?? '';

switch ($ruta) {
    case 'registrar':
        $controller->registrar();
        break;
    case 'actualizar':
        $controller->actualizar();
        break;
    case 'eliminar':
        $controller->eliminar();
        break;
    case 'listarId':
        $controller->listarPorId();
        break;
    default:
        $controller->listar();
        break;
}