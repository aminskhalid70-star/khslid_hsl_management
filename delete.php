<?php
require_once __DIR__ . '/../includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM inventory_items WHERE id = ?');
    $stmt->execute([$id]);
}
redirect('/HSL_MANAGEMENT/index.php');
