<?php
ob_start();
/**
 * ============================================================
 * API TOURNAMENT MANAGER - Routeur Principal
 * ============================================================
 * 
 * Ce fichier gère toutes les routes de l'API avec :
 * - Routes publiques (auth)
 * - Routes protégées par BRToken (JWT)
 * 
 * Documentation accessible via : GET /docs ou GET /
 * ============================================================
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Extraction de la route
$route = $_GET['route'] ?? '';
$parts = explode('/', trim($route, '/'));

// ============================================================
// GESTION DU PRÉFIXE /api/v1
// ============================================================

// Vérification du préfixe obligatoire /api/v1
if (count($parts) >= 2 && $parts[0] === 'api' && $parts[1] === 'v1') {
    // Retirer le préfixe api/v1 pour traiter le reste de la route
    array_shift($parts); // Retire 'api'
    array_shift($parts); // Retire 'v1'
} elseif (!empty($parts[0]) && $parts[0] !== 'docs') {
    // Si ce n'est pas /docs et pas /api/v1, erreur
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Préfixe API invalide",
        "message" => "Toutes les routes doivent commencer par /api/v1/",
        "exemple" => "/api/v1/auth/login"
    ]);
    exit;
}

// ============================================================
// ROUTES PUBLIQUES (Sans authentification)
// ============================================================

// Route : Documentation / Accueil
if (empty($parts[0]) || $parts[0] === 'docs') {
    header('Content-Type: text/html');
    require __DIR__ . '/docs.php';
    exit;
}

// ============================================================
// ROUTES D'AUTHENTIFICATION (Publiques)
// ============================================================

if ($parts[0] === "auth") {
    $action = $parts[1] ?? null;

    // POST /auth/token - OAuth2 Token
    if ($action === "token" && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require "auth/token.php";
        exit;
    }

    // POST /auth/login - Connexion classique
    if ($action === "login" && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require "auth/login.php";
        exit;
    }
    
    // POST /auth/register - Inscription
    if ($action === "register" && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require "auth/register.php";
        exit;
    }

    // POST /auth/refresh - Rafraîchir le token
    if ($action === "refresh" && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require "auth/refresh.php";
        exit;
    }

    // GET /auth/me - Nécessite authentification (traité après le guard)
}


// GET /tournaments - Liste tous les tournois
if ($parts[0] === "tournaments" && count($parts) === 1 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require "controlleur/tournamentController.php";
    echo json_encode(getAllTournament());
    exit;
}

// GET /tournaments/{id} - Récupère un tournoi par ID
if ($parts[0] === "tournaments" && isset($parts[1]) && !isset($parts[2]) && !isset($parts[3]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = intval($parts[1]);
    require "controlleur/tournamentController.php";
    echo json_encode(getTournamentById($id));
    exit;
}

// GET /tournaments/{id}/image - Récupère un tournoi par ID
if (($parts[0] ?? '') === "tournaments" && isset($parts[1]) && ($parts[2] ?? '') === 'image' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = intval($parts[1]); // Ajout du ;
    require_once "controlleur/tournamentController.php";
    renderTournamentImage($id);
    exit;
}

// GET /tournaments/{tournamentId}/teams - Liste toutes les équipes
if ($parts[0] === "tournaments" && isset($parts[1]) && $parts[2] === "teams" && !isset($parts[3]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $idTournament = intval($parts[1]);
    require "controlleur/teamController.php";
    echo json_encode(getTeamsByTournament($idTournament));
    exit;
}

// GET /tournaments/{tournamentId}/teams/{id} - Récupère une équipe par ID
if (($parts[0] ?? '') === "tournaments" && isset($parts[1]) && ($parts[2] ?? '') === "teams" && isset($parts[3]) && !isset($parts[4]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $idTournament = intval($parts[1]);
    $idTeam = intval($parts[3]);
    require "controlleur/teamController.php";
    echo json_encode(getTeamsByIdByTournament($idTeam, $idTournament));
    exit;
}

// GET /tournaments/{tournamentId}/teams/{id}/image
if (($parts[0] ?? '') === "tournaments" && ($parts[2] ?? '') === "teams" && ($parts[4] ?? '') === "image" && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once "controlleur/teamController.php";
    renderTeamImage(intval($parts[3]));
    exit;
}

// GET /tournaments/{id}/rounds/{roundId}
if ($parts[0] === "tournaments" && ($parts[2] ?? '') === "rounds" && isset($parts[3]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $idRound = intval($parts[3]); // On prend l'ID du round à la fin de l'URL
    require "controlleur/roundController.php";
    echo json_encode(getRoundById($idRound));
    exit;
}

// GET /tournaments/{id}/rounds (La liste complète - doit être APRÈS la route spécifique)
if ($parts[0] === "tournaments" && ($parts[2] ?? '') === "rounds" && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $idTournament = intval($parts[1]);
    require "controlleur/roundController.php";
    echo json_encode(getRoundsByTournament($idTournament));
    exit;
}

// GET /tournaments/{id}/matches - Liste les matchs d'un tournoi
if ($parts[0] === "tournaments" && isset($parts[1]) && isset($parts[2]) && $parts[2] === "matches" && !isset($parts[3]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require "controlleur/matchController.php";
    $idTournament = $parts[1];
    echo json_encode(getMatchesByTournament($idTournament));
    exit;
}

// GET /tournaments/{id}/matches/{id}
if ($parts[0] === "tournaments" && ($parts[2] ?? '') === "matches" && isset($parts[3])  && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $idTournament = intval($parts[1]);
    $idMatch = intval($parts[3]);
    require "controlleur/matchController.php";
    echo json_encode(getMatchByIdByTournament($idMatch, $idTournament));
    exit;
}



// ============================================================
// BARRIÈRE DE SÉCURITÉ - BRToken
// À partir d'ici, toutes les routes nécessitent un token valide
// ============================================================

require_once 'auth/auth_guard.php';
$user_id = requireAuth();

// ============================================================
// ROUTES PROTÉGÉES (Avec authentification BRToken)
// ============================================================

// --- Route : /auth/me (protégée) ---
if ($parts[0] === "auth" && ($parts[1] ?? '') === "me") {
    require "auth/me.php";
    exit;
}

// ============================================================
// USERS (Utilisateurs)
// ============================================================

// GET /users - Liste tous les utilisateurs
if ($parts[0] === "users" && count($parts) === 1 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require "controlleur/userController.php";
    echo json_encode(getAllUser());
    exit;
}

// PUT /users/{userId}/password
if ($parts[0] === "users" && isset($parts[1]) && isset($parts[2]) && $parts[2] === "password" && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = intval($parts[1]);
    $data = json_decode(file_get_contents("php://input"), true);
    require "controlleur/userController.php";
    echo json_encode(modifUserPassword($id, $data));
    exit;
}

// GET /users/{id} - Récupère un utilisateur par ID
if ($parts[0] === "users" && isset($parts[1]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = intval($parts[1]);
    require "controlleur/userController.php";
    echo json_encode(getUserById($id));
    exit;
}

// POST /users - Crée un nouvel utilisateur
if ($parts[0] === "users" && count($parts) === 1 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require "controlleur/userController.php";
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (!$data) {
        echo json_encode(["error" => "Aucune donnée reçue"]);
        exit;
    }

    $result = addUser($data);
    echo json_encode([
        "success" => $result,
        "message" => $result ? "User added" : "Error adding user"
    ]);
    exit;
}

// DELETE /users/{id} - Supprime un utilisateur
if ($parts[0] === "users" && isset($parts[1]) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = intval($parts[1]);
    require "controlleur/userController.php";
    $result = deleteUser($id);
    echo json_encode([
        "success" => $result,
        "message" => $result ? "User deleted" : "Error deleting user"
    ]);
    exit;
}

// PUT /users/{id} - Modifie un utilisateur
if ($parts[0] === "users" && isset($parts[1]) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = intval($parts[1]);
    require "controlleur/userController.php";

    $data = $_GET;
    unset($data['route']);
    if (empty($data)) {
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);
    }

    if (!$data) {
        echo json_encode(["error" => "Aucune donnée reçue"]);
        exit;
    }

    $result = modifUser($id, $data);
    echo json_encode([
        $result
    ]);
    exit;
}

// ============================================================
// TOURNAMENTS (Tournois)
// ============================================================

// POST /tournaments
if ($parts[0] === "tournaments" && count($parts) === 1 && !isset($parts[2]) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require "controlleur/tournamentController.php";
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode(addTournament($data));
    exit;
}

// POST /tournaments/{id}/image
if (($parts[0] ?? '') === "tournaments" && isset($parts[1]) && ($parts[2] ?? '') === 'image' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($parts[1]);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["error" => "ID du tournoi invalide"]);
        exit;
    }

    require_once "controlleur/tournamentController.php";

    echo json_encode(uploadTournamentImage($id, $_FILES['file'] ?? null));
    exit;
}

// DELETE /tournaments/{id} - Supprime un tournoi
if ($parts[0] === "tournaments" && isset($parts[1]) && !isset($parts[2]) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = intval($parts[1]);
    require "controlleur/tournamentController.php";
    echo json_encode(deleteTournament($id));
    exit;
}

// PUT /tournaments/{id}
if ($parts[0] === "tournaments" && isset($parts[1]) && !isset($parts[2]) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = intval($parts[1]);
    require "controlleur/tournamentController.php";

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(["error" => "Données JSON invalides"]);
        exit;
    }

    $result = modifTournament($id, $data);
    echo json_encode($result);
    exit;
}

// ============================================================
// TEAMS (Équipes)
// ============================================================

// POST /tournaments/{tournamentId}/teams
if (($parts[0] ?? '') === "tournaments" && ($parts[2] ?? '') === "teams" && !isset($parts[3]) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require "controlleur/teamController.php";
    $idTournament = intval($parts[1]);
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode(addTeam($data, $idTournament));
    exit;
}

// POST /tournaments/{id}/teams/{id}/image
if (($parts[0] ?? '') === "tournaments" && ($parts[2] ?? '') === "teams" && ($parts[4] ?? '') === "image") {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idTeam = intval($parts[3]);
        require_once "controlleur/teamController.php";
        echo json_encode(uploadTeamImage($idTeam, $_FILES['file'] ?? null));
        exit;
    }
}

// PUT /tournaments/{tournamentId}/team/{teamId}
if ($parts[0] === "tournaments" && $parts[2] === "teams" && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $tournamentId = intval($parts[1]);
    $teamId = intval($parts[3]);
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    if (!$data || !isset($data['name'])) {
        echo json_encode(["error" => "Le nom de l'équipe est requis"]);
        exit;
    }

    require "controlleur/teamController.php";

    $result = updateTeamInTournament($tournamentId, $teamId, $data);
    echo json_encode($result);
    exit;
}

// DELETE /tournaments/{tournamentId}/teams/{id}
if ($parts[0] === "tournaments" && isset($parts[1]) && $parts[2] === "teams" && isset($parts[3]) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $teamId = intval($parts[3]);
    require "controlleur/teamController.php";
    $result = deleteTeam($teamId);
    echo json_encode([
        "success" => $result
    ]);
    exit;
}

// ============================================================
// ROUNDS (Manches)
// ============================================================



// ============================================================
// MATCHES (Rencontres)
// ============================================================

// POST /match - Crée un nouveau match

// PUT /tournaments/{id}/match/{id}/point - Update match point
if ( $parts[0] === "tournaments" && ($parts[2] ?? '') === "matches" && isset($parts[3]) && ($parts[4] ?? '') === "point" && $_SERVER['REQUEST_METHOD'] === 'PUT' ) {
    require "controlleur/matchController.php";
    $idMatch = intval($parts[3]);
    $data = json_decode(file_get_contents("php://input"), true);

    $teamId = intval($data['teamId'] ?? 0);
    $teamPoint = intval($data['teamPoint'] ?? 0);

    echo json_encode(updateMatchPoints($idMatch, $teamId, $teamPoint));
    exit;
}

// ============================================================
// 404 - Route non trouvée
// ============================================================

http_response_code(404);
echo json_encode(["error" => "Route not found"]);
