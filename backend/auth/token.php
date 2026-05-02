<?php
/**
 * Token - Génération de token OAuth2
 * Route : POST /auth/token
 * Compatible avec le format OAuth2
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../dao/dbConnex.php';
require_once __DIR__ . '/../dao/param.php';

use Firebase\JWT\JWT;

header("Content-Type: application/json");

$json_input = json_decode(file_get_contents('php://input'), true);

$username = $json_input['username'] ?? $_POST['username'] ?? '';
$password = $json_input['password'] ?? $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Identifiants requis']);
    exit;
}

$pdo = DBConnex::getInstance();

$stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    
    // Access token (1 minute - TEST)
    $accessPayload = [
        'iss' => 'localhost',
        'iat' => time(),
        'exp' => time() + (7 * 24 * 60 * 60),
        'type' => 'access',
        'data' => [
            'id'    => $user['idUser'], 
            'email' => $user['email']          
        ]
    ];

    // Refresh token (2 minutes - TEST)
    $refreshPayload = [
        'iss' => 'localhost',
        'iat' => time(),
        'exp' => time() + 120,
        'type' => 'refresh',
        'data' => [
            'id' => $user['idUser'],
            'email' => $user['email']
        ]
    ];

    $accessToken = JWT::encode($accessPayload, Param::$jwtSecret, 'HS256');
    $refreshToken = JWT::encode($refreshPayload, Param::$jwtSecret, 'HS256');

    echo json_encode([
        "access_token" => $accessToken,
        "refresh_token" => $refreshToken,
        "token_type"   => "Bearer",
        "expires_in"   => 3600
    ]);

} else {
    http_response_code(400); 
    echo json_encode(['error' => 'Identifiants invalides']);
}
?>
