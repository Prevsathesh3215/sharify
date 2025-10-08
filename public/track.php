<?php
include("../config/db.php");

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$pageUrl = $data['pageUrl'] ?? '';
$platform = $data['platform'] ?? '';

if ($pageUrl && $platform) {
    try {
        $stmt = $pdo->prepare("INSERT INTO social_shares (page_url, platform) VALUES (?, ?)");
        $stmt->execute([$pageUrl, $platform]);

        echo json_encode(["status" => "ok"]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["error" => "Invalid input"]);
}
