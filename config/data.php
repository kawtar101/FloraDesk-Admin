
 <?php 
// function  getAllPlants (PDO $pdo): array 
// {
//     $sql='SELECT p.name, p.selling_price, p.stock_level, p.alert_threshold, c.nom AS category
//           FROM plants p
//           inner join category c
//           ON p.category_id = c.id
//           ';
//     $stmt =$pdo -> query($sql);    
//     return $stmt->fetchAll();
// }
// function  UpdatePlant(PDO $pdo): array 
// {
//     $sql='SELECT p.name, p.selling_price, p.stock_level, p.alert_threshold, c.nom AS category
//           FROM plants p
//           inner join category c
//           ON p.category_id = c.id
//           ';
//     $stmt =$pdo -> repare($sql); 
//     $stmt =$pdo -> excute($sql);       
    
//     return $stmt->fetch();
// }



function getAllPlants(PDO $pdo): array
{
    $sql = 'SELECT 
                p.id,
                p.name,
                p.selling_price,
                p.stock_level,
                p.alert_threshold,
                c.name AS category
            FROM plants p
            INNER JOIN category c
                ON p.category_id = c.id
            ';

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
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


