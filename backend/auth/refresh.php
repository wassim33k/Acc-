<?php
/**
 * Refresh - Renouvellement du token
 * Route : POST /auth/refresh
 * Retourne un nouveau access token si le refresh token est valide
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../dao/dbConnex.php';
require_once __DIR__ . '/../dao/param.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"));

$refreshToken = $input->refresh_token ?? '';

if (empty($refreshToken)) {
    http_response_code(400);
    echo json_encode(['error' => 'Refresh token requis']);
    exit;
}

try {
    // Décoder le refresh token
    $decoded = JWT::decode($refreshToken, new Key(Param::$jwtSecret, 'HS256'));
    
    // Vérifier que c'est bien un refresh token
    if (!isset($decoded->type) || $decoded->type !== 'refresh') {
        http_response_code(401);
        echo json_encode(['error' => 'Token invalide']);
        exit;
    }

    // Vérifier que l'utilisateur existe toujours
    $pdo = DBConnex::getInstance();
    $stmt = $pdo->prepare("SELECT * FROM user WHERE idUser = ?");
    $stmt->execute([$decoded->data->id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Utilisateur introuvable']);
        exit;
    }

    // Générer un nouveau access token
    $accessPayload = [
        'iss' => 'localhost',
        'iat' => time(),
        'exp' => time() + 60, // 1 minute - TEST
        'type' => 'access',
        'data' => [
            'id' => $user['idUser'],
            'email' => $user['email']
        ]
    ];

    $newAccessToken = JWT::encode($accessPayload, Param::$jwtSecret, 'HS256');

    echo json_encode([
        "access_token" => $newAccessToken,
        "token_type" => "Bearer",
        "expires_in" => 60
    ]);

} catch (Firebase\JWT\ExpiredException $e) {
    http_response_code(401);
    echo json_encode(['error' => 'Refresh token expiré, veuillez vous reconnecter']);
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(['error' => 'Token invalide']);
}
?>
