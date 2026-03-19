<?php
/**
 * Me - Informations de l'utilisateur connecté
 * Route : GET /auth/me
 * Nécessite un token JWT valide
 */

header('Content-Type: application/json');

require_once __DIR__ . '/auth_guard.php';

// Vérifier l'authentification
$user_id = requireAuth();

$pdo = DBConnex::getInstance();

$stmt = $pdo->prepare("SELECT * FROM user WHERE idUser = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo json_encode([
        "data" => [
            "id"    => $user['idUser'], 
            "email" => $user['email'],
            "name"  => $user['username'] 
        ]
    ], JSON_PRETTY_PRINT);
} else {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
}
?>
