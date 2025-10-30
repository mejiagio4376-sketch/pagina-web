<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/app.php';

class Carro
{
    private PDO $conn;
    private ?string $placa;
    private ?string $marca;
    private ?string $serie;
    private ?string $cilindraje;
    private ?string $modelo;
    private ?int $kilometraje;
    private ?string $cedula_usuario;

    public function __construct(
        ?string $placa = null,
        ?string $marca = null,
        ?string $serie = null,
        ?string $cilindraje = null,
        ?string $modelo = null,
        ?int $kilometraje = null,
        ?string $cedula_usuario = null
    ) {
        $this->conn = Database::getInstance(require __DIR__ . '/../config/app.php')->getConnection();
        $this->setPlaca($placa);
        $this->setMarca($marca);
        $this->setSerie($serie);
        $this->setCilindraje($cilindraje);
        $this->setModelo($modelo);
        $this->setKilometraje($kilometraje);
        $this->setCedulaUsuario($cedula_usuario);
    }

    // Setters
    public function setPlaca(?string $placa): void
    {
        if ($placa !== null && empty(trim($placa))) {
            throw new Exception("La placa no puede estar vacía");
        }
        $this->placa = $placa;
    }

    public function setMarca(?string $marca): void
    {
        $this->marca = $marca;
    }

    public function setSerie(?string $serie): void
    {
        $this->serie = $serie;
    }

    public function setCilindraje(?string $cilindraje): void
    {
        $this->cilindraje = $cilindraje;
    }

    public function setModelo(?string $modelo): void
    {
        $this->modelo = $modelo;
    }

    public function setKilometraje(?int $kilometraje): void
    {
        $this->kilometraje = $kilometraje;
    }

    public function setCedulaUsuario(?string $cedula_usuario): void
    {
        $this->cedula_usuario = $cedula_usuario;
    }

    // Getters
    public function getPlaca(): ?string 
    {
        return $this->placa;
    }

    public function getMarca(): ?string
    {
        return $this->marca;
    }

    public function getSerie(): ?string
    {
        return $this->serie;
    }

    public function getCilindraje(): ?string
    {
        return $this->cilindraje;
    }

    public function getModelo(): ?string
    {
        return $this->modelo;
    }

    public function getKilometraje(): ?int
    {
        return $this->kilometraje;
    }

    public function getCedulaUsuario(): ?string
    {
        return $this->cedula_usuario;
    }

    // Operaciones CRUD
    public function insertar(): bool
    {
        $sql = "INSERT INTO carros (placa, marca, serie, cilindraje, modelo, kilometraje, cedula_usuario) 
                VALUES (:placa, :marca, :serie, :cilindraje, :modelo, :kilometraje, :cedula_usuario)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':placa' => $this->placa,
            ':marca' => $this->marca,
            ':serie' => $this->serie,
            ':cilindraje' => $this->cilindraje,
            ':modelo' => $this->modelo,
            ':kilometraje' => $this->kilometraje,
            ':cedula_usuario' => $this->cedula_usuario
        ]);
    }

    public function actualizar(string $placa): bool
    {
        $sql = "UPDATE carros SET 
                marca = :marca,
                serie = :serie,
                cilindraje = :cilindraje,
                modelo = :modelo,
                kilometraje = :kilometraje,
                cedula_usuario = :cedula_usuario
                WHERE placa = :placa";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':placa' => $placa,
            ':marca' => $this->marca,
            ':serie' => $this->serie,
            ':cilindraje' => $this->cilindraje,
            ':modelo' => $this->modelo,
            ':kilometraje' => $this->kilometraje,
            ':cedula_usuario' => $this->cedula_usuario
        ]);
    }

    public function eliminar(string $placa): bool
    {
        $sql = "DELETE FROM carros WHERE placa = :placa";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':placa' => $placa]);
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM carros";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarID(string $placa): ?array
    {
        $sql = "SELECT * FROM carros WHERE placa = :placa";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':placa' => $placa]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}
?>