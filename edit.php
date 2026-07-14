<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('/HSL_MANAGEMENT/index.php');
}

$stmt = $pdo->prepare('SELECT * FROM inventory_items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
    redirect('/HSL_MANAGEMENT/index.php');
}

$errors = [];
$name = $item['name'];
$category = $item['category'];
$quantity = $item['quantity'];
$location = $item['location'];
$notes = $item['notes'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($category === '') {
        $errors[] = 'Category is required.';
    }
    if ($quantity < 0) {
        $errors[] = 'Quantity must be 0 or higher.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE inventory_items SET name = ?, category = ?, quantity = ?, location = ?, notes = ? WHERE id = ?');
        $stmt->execute([$name, $category, $quantity, $location, $notes, $id]);
        redirect('/HSL_MANAGEMENT/index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Inventory Item</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Edit Inventory Item</h1>
        <nav>
            <a href="../index.php">Inventory List</a>
            <a href="add.php">Add Item</a>
        </nav>
    </header>

    <?php if (!empty($errors)): ?>
        <div class="notice">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= sanitize($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-row">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= sanitize($name) ?>" required>
        </div>
        <div class="form-row">
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">Select category</option>
                <?php foreach (getCategories() as $option): ?>
                    <option value="<?= sanitize($option) ?>" <?= $option === $category ? 'selected' : '' ?>><?= sanitize($option) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" value="<?= (int)$quantity ?>" min="0" required>
        </div>
        <div class="form-row">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" value="<?= sanitize($location) ?>">
        </div>
        <div class="form-row">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes"><?= sanitize($notes) ?></textarea>
        </div>
        <button type="submit">Update Item</button>
    </form>
</div>
</body>
</html>
