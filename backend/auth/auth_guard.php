<?php
/**
 * Middleware d'authentification BRToken (JWT)
 * Ce fichier vérifie la présence et la validité du token JWT
 * À inclure avant toute route protégée
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../dao/dbConnex.php';
require_once __DIR__ . '/../dao/param.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Vérifie le token JWT et retourne l'ID utilisateur
 * @return int|null L'ID de l'utilisateur si authentifié, null sinon
 */
function verifyBRToken() {
    $headers = function_exists('apache_request_headers') 
        ? apache_request_headers() 
        : getallheaders();
    
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

    if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        return null;
    }

    $jwt = $matches[1];

    try {
        $decoded = JWT::decode($jwt, new Key(Param::$jwtSecret, 'HS256'));
        return $decoded->data->id ?? null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Middleware qui bloque l'accès si le token est invalide
 * Retourne une erreur 401 et arrête l'exécution
 */
function requireAuth() {
    $user_id = verifyBRToken();
    
    if ($user_id === null) {
        http_response_code(401);
        echo json_encode(['error' => 'Accès refusé. Token manquant ou invalide.']);
        exit;
    }
    
    return $user_id;
}

/**
 * Fallback pour getallheaders() si non disponible
 */
if (!function_exists('getallheaders')) {
    function getallheaders() {
        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) === 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        return $headers;
    }
}
?>
