<?php
$equipments = require __DIR__ . '/../src/Data/equipment.php';
require __DIR__ . '/../src/Helpers/functions.php';

$totalTypes = count($equipments);
$totalStock = getTotalStock($equipments);
$availableEquipments = getAvailableEquipment($equipments);
$availableCount = count($availableEquipments);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Equipment Inventory</title>
</head>
<body>
    <h1>Warehouse Inventory</h1>
    
    <h2>Statistics</h2>
    <ul>
        <li>Total equipment types: <?php echo $totalTypes; ?></li>
        <li>Total stock quantity: <?php echo $totalStock; ?></li>
        <li>Available types: <?php echo $availableCount; ?></li>
    </ul>

    <h2>Equipment List</h2>
    <?php foreach ($equipments as $eq): ?>
        <div style="margin-bottom: 16px; padding: 8px; border: 1px solid #ccc;">
            <p><strong>Name:</strong> <?php echo formatEquipmentName($eq['name']); ?></p>
            <p><strong>Brand:</strong> <?php echo $eq['brand']; ?></p>
            <p><strong>Type:</strong> <?php echo $eq['type']; ?></p>
            <p><strong>Year:</strong> <?php echo $eq['year']; ?></p>
            <p><strong>Stock:</strong> <?php echo $eq['stock']; ?></p>
            <p><strong>Status:</strong> <?php echo getEquipmentStatus($eq['stock']); ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>