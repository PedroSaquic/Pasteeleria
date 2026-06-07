<?php

require_once __DIR__ . '/../config/SqlRepository.php';

class Pastel
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getReporte(): array
    {
        $queryPasteles = SqlRepository::pastelesGetReporte();
        $stmtPasteles = $this->conn->prepare($queryPasteles);
        $stmtPasteles->execute();
        $pasteles = $stmtPasteles->fetchAll();

        $reporte = [];
        foreach ($pasteles as $pastel) {
            $queryDetalle = SqlRepository::pastelesGetDetalle();
            $stmtDetalle = $this->conn->prepare($queryDetalle);
            $stmtDetalle->execute([':id_pastel' => $pastel['id_pastel']]);
            $pastel['ingredientes'] = $stmtDetalle->fetchAll();

            $reporte[] = $pastel;
        }
        return $reporte;
    }

    public function create(array $data): bool
    {
        try {
            $this->conn->beginTransaction();

            $queryPastel = SqlRepository::pastelesCreate();
            $stmt = $this->conn->prepare($queryPastel);
            $stmt->execute([
                ':nombre' => $data['nombre'],
                ':descripcion' => $data['descripcion'] ?? null,
                ':preparado_por' => $data['preparado_por'],
                ':fecha_creacion' => $data['fecha_creacion'],
                ':fecha_vencimiento' => $data['fecha_vencimiento']
            ]);

            $id_pastel = $this->conn->lastInsertId();
            $this->insertarIngredientesDetalle($id_pastel, $data['ingredientes']);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
    public function update(array $data): bool
    {
        try {
            $this->conn->beginTransaction();

            $queryPastel = SqlRepository::pastelesUpdate();
            $stmt = $this->conn->prepare($queryPastel);
            $stmt->execute([
                ':nombre' => $data['nombre'],
                ':descripcion' => $data['descripcion'] ?? null,
                ':preparado_por' => $data['preparado_por'],
                ':fecha_creacion' => $data['fecha_creacion'],
                ':fecha_vencimiento' => $data['fecha_vencimiento'],
                ':id_pastel' => $data['id_pastel']
            ]);

            $queryDelete = SqlRepository::pastelIngredientesDeletePorPastel();
            $stmtDelete = $this->conn->prepare($queryDelete);
            $stmtDelete->execute([':id_pastel' => $data['id_pastel']]);
            $this->insertarIngredientesDetalle((int) $data['id_pastel'], $data['ingredientes']);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // Borrado lógico
    public function delete(int $id): bool
    {
        $query = SqlRepository::pastelesDelete();
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
    private function insertarIngredientesDetalle(int $id_pastel, array $ingredientes): void
    {
        $queryDetalle = SqlRepository::pastelIngredientesCreate();
        $stmtDetalle = $this->conn->prepare($queryDetalle);

        foreach ($ingredientes as $ing) {
            $stmtDetalle->execute([
                ':id_pastel' => $id_pastel,
                ':id_ingrediente' => $ing['id_ingrediente'],
                ':cantidad' => $ing['cantidad'],
                ':unidad_medida' => $ing['unidad_medida']
            ]);
        }
    }
}