<?php
include("../config/db.php");

$dateFrom = $_GET['dateFrom'] ?? '';
$dateTo = $_GET['dateTo'] ?? '';

$sql = "SELECT platform, COUNT(*) as count FROM social_shares";
$params = [];

if (!empty($dateFrom) && !empty($dateTo)) {
    $sql .= " WHERE DATE(created_at) BETWEEN ? AND ?";
    $params[] = $dateFrom;
    $params[] = $dateTo;
} elseif (!empty($dateFrom)) {
    $sql .= " WHERE DATE(created_at) >= ?";
    $params[] = $dateFrom;
} elseif (!empty($dateTo)) {
    $sql .= " WHERE DATE(created_at) <= ?";
    $params[] = $dateTo;
}

$sql .= " GROUP BY platform ORDER BY count DESC";

if (!empty($params)) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} else {
    $stmt = $pdo->query($sql);
}

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$platforms = array_column($rows, 'platform');
$counts = array_column($rows, 'count');

echo json_encode([
    "platforms" => $platforms, 
    "counts" => $counts,
    "dateFrom" => $dateFrom,
    "dateTo" => $dateTo
]);
?>
