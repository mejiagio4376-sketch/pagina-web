<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/app.php';
class Registro
{

    // propiedades de la calse 
    private PDO $conn;
    private ?string $cedula;
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $direccion;
    private ?string $telefono;
    private ?string $correo;

    // funcion constructora

    function __construct(?string $cedula = null, ?string $nombre = null, ?string $apellidos = null, ?string $direccion = null, ?string $telefono = null, ?string $correo = null)
    {
        $this->conn = Database::getInstance(require __DIR__ . '/../config/app.php')->getConnection();
        $this->setCedula($cedula);
        $this->setNombre($nombre);
        $this->setApellidos($apellidos);
        $this->setDireccion($direccion);
        $this->setTelefono($telefono);
        $this->setCorreo($correo);
    }

    // setters-----------------------------------------------------------------------------------------------



    public function setCedula(?string $cedula): void
    {

        if ($cedula !== null && (empty($cedula) || trim($cedula) === '')) {
            throw new Exception("La cédula no puede estar vacía");
        }
        $this->cedula = $cedula;
    }

    public function setNombre(?string $nombre): void
    {
        // aqui van las validaciones 
        $this->nombre = $nombre;
    }

    public function setApellidos(?string $apellidos): void
    {
        // aqui van las validaciones 
        $this->apellidos = $apellidos;
    }

    public function setDireccion(?string $direccion): void
    {
        // aqui van las validaciones 
        $this->direccion = $direccion;
    }

    public function setTelefono(?string $telefono): void
    {
        // aqui van las validaciones 
        $this->telefono = $telefono;
    }

    public function setCorreo(?string $correo): void
    {
        // aqui van las validaciones 
        $this->correo = $correo;
    }



    //getters-------------------------------------------------------------------------------------------------




    public function getCedula(): string
    {
        return $this->cedula;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getApellido(): string
    {
        return $this->apellidos;
    }

    public function getDireccion(): string
    {
        return $this->direccion;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }

    public function getCorreo(): string
    {
        return $this->correo;
    }





    public function insertar(): bool
    {
        $sql = "INSERT INTO usuarios (cedula, nombre,apellidos, direccion, telefono, correo) VALUES (:cedula, :nombre, :apellidos, :direccion, :telefono, :correo)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':cedula' => $this->cedula,
            ':nombre' => $this->nombre,
            ':apellidos' => $this->apellidos,
            ':direccion' => $this->direccion,
            ':telefono' => $this->telefono,
            ':correo' => $this->correo
        ]);
    }


    public function actualizar($cedula): bool
    {
        $sql = "UPDATE usuarios SET  nombre= :nombre, apellidos = :apellidos, direccion = :direccion, telefono = :telefono, correo = :correo WHERE cedula = :cedula";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nombre' => $this->nombre,
            ':apellidos' => $this->apellidos,
            ':direccion' => $this->direccion,
            ':telefono' => $this->telefono,
            ':correo' => $this->correo,
            ':cedula' => $cedula
        ]);
    }


    public function eliminar($cedula): bool
    {
        $sql = "DELETE FROM usuarios WHERE cedula = :cedula";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':cedula' => $cedula
        ]);
    }

    public function listar(): array
    {

        $sql = "SELECT * FROM usuarios";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   public function listarID(string $cedula): array
    {
        $sql = "SELECT * FROM usuarios WHERE cedula = :cedula";
        $stmt = $this->conn->prepare($sql);
        $resultado= $stmt->execute([':cedula'=> $cedula]);
        return $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    }


 

}
