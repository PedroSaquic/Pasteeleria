<?php

require_once __DIR__ . '/../config/SqlRepository.php';

class Ingrediente
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {

        $query = SqlRepository::ingredientesGetAll();

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $query = SqlRepository::ingredientesCreate();

        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':fecha_ingreso' => $data['fecha_ingreso'],
            ':fecha_vencimiento' => $data['fecha_vencimiento']
        ]);
    }

    public function delete(int $id): bool
    {
        $query = SqlRepository::ingredientesDelete();

        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function listarConFiltro(string $columna): array
    {
        $query = SqlRepository::ingredientesGetPorFiltro($columna, 'DESC');

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }



    public function update(array $data): bool
    {
        $query = SqlRepository::ingredientesUpdate();

        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':id_ingrediente' => $data['id_ingrediente'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':fecha_ingreso' => $data['fecha_ingreso'],
            ':fecha_vencimiento' => $data['fecha_vencimiento']
        ]);
    }
}