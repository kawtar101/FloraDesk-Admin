<?php

function getAllPlants(PDO $pdo, ?int $categoryId = null, string $search = ''): array
{
    $sql = 'SELECT
                p.id,
                p.name,
                p.selling_price,
                p.stock_level,
                p.alert_threshold,
                p.category_id,
                c.name AS category
            FROM plants p
            INNER JOIN category c ON p.category_id = c.id
            WHERE 1=1';

    $params = [];

    if ($categoryId !== null) {
        $sql .= ' AND p.category_id = :category_id';
        $params[':category_id'] = $categoryId;
    }

    if ($search !== '') {
        $sql .= ' AND p.name LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    $sql .= ' ORDER BY p.name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function getPlantById(PDO $pdo, int $id): array|false
{
    $stmt = $pdo->prepare('SELECT * FROM plants WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->fetch();
}

function addPlant(
    PDO $pdo,
    string $name,
    float $price,
    int $stock,
    int $threshold,
    int $categoryId
): bool {
    $sql = 'INSERT INTO plants
            (name, selling_price, stock_level, alert_threshold, category_id)
            VALUES (:name, :price, :stock, :threshold, :category_id)';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':stock' => $stock,
        ':threshold' => $threshold,
        ':category_id' => $categoryId
    ]);
}

function updatePlant(
    PDO $pdo,
    int $id,
    string $name,
    float $price,
    int $stock,
    int $threshold,
    int $categoryId
): bool {
    $sql = 'UPDATE plants
            SET name = :name,
                selling_price = :price,
                stock_level = :stock,
                alert_threshold = :threshold,
                category_id = :category_id
            WHERE id = :id';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':stock' => $stock,
        ':threshold' => $threshold,
        ':category_id' => $categoryId,
        ':id' => $id
    ]);
}

function deletePlant(PDO $pdo, int $id): void
{
    $pdo->beginTransaction();

    try {
        // Remove supplier relationships first.
        $stmt = $pdo->prepare(
            'DELETE FROM plant_supplier WHERE plant_id = :id'
        );
        $stmt->execute([':id' => $id]);

        // If the plant has already been ordered, the foreign key
        // prevents this deletion.
        $stmt = $pdo->prepare('DELETE FROM plants WHERE id = :id');
        $stmt->execute([':id' => $id]);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}