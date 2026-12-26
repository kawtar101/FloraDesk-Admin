<?php

// Get all categories, sorted by name
function getAllCategories(PDO $pdo): array
{
    $sql = 'SELECT id, name
            FROM category
            ORDER BY name ASC';

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}