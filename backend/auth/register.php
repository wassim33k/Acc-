    <?php
    /**
     * Register - Inscription utilisateur
     * Route : POST /auth/register
     * Crée un nouvel utilisateur et retourne un token JWT
     */

    require_once __DIR__ . '/../vendor/autoload.php';
    require_once __DIR__ . '/../dao/dbConnex.php';
    require_once __DIR__ . '/../dao/param.php';

    use Firebase\JWT\JWT;

    header("Content-Type: application/json");

    $input = json_decode(file_get_contents("php://input"));

    if (!isset($input->email) || !isset($input->password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Email et password requis']);
        exit;
    }

    try {
        $pdo = DBConnex::getInstance();

        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT idUser FROM user WHERE email = ?");
        $stmt->execute([$input->email]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Email déjà existant']);
            exit;
        }

        // Hasher le mot de passe
        $hash = password_hash($input->password, PASSWORD_BCRYPT);

        // Insérer le nouvel utilisateur
        $insert = $pdo->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
        $insert->execute([$input->email, $hash]);

        $newUserId = $pdo->lastInsertId();

        // Access token (1 heure par exemple)
        $accessPayload = [
            'iss' => 'localhost',
            'iat' => time(),
            'exp' => time() + (60 * 60),
            'type' => 'access',
            'data' => ['id' => $newUserId, 'email' => $input->email]
        ];

        // Refresh token (7 jours)
        $refreshPayload = [
            'iss' => 'localhost',
            'iat' => time(),
            'exp' => time() + (7 * 24 * 60 * 60), // <--- Le calcul pour 7 jours
            'type' => 'refresh',
            'data' => ['id' => $newUserId, 'email' => $input->email]
        ];

        $accessToken = JWT::encode($accessPayload, Param::$jwtSecret, 'HS256');
        $refreshToken = JWT::encode($refreshPayload, Param::$jwtSecret, 'HS256');

        http_response_code(201);
        echo json_encode([
            "access_token" => $accessToken,
            "refresh_token" => $refreshToken,
            "token_type"   => "Bearer",
            "expires_in"   => 3600
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur serveur']);
    }
