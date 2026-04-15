<?php
function getEquipmentStatus(int $stock): string
{
    if ($stock <= 0) {
        return 'Out of stock';
    } elseif ($stock <= 2) {
        return 'Low stock';
    }
    return 'Available';
}

function formatEquipmentName(string $name): string
{
    return strtoupper($name);
}

function getTotalStock(array $equipments): int
{
    return array_reduce($equipments, function ($carry, $eq) {
        return $carry + $eq['stock'];
    }, 0);
}

function getAvailableEquipment(array $equipments): array
{
    return array_values(array_filter($equipments, function ($eq) {
        return $eq['stock'] > 0;
    }));
}