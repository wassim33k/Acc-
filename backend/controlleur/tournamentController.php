<?php
require_once "dao/dbConnex.php";
require_once "dao/param.php";




function getAllTournament() {
    $pdo = DBConnex::getInstance();
    $stmt = $pdo->prepare("INSERT INTO tournament (tournamentName, game, status) VALUES (:name, :game, 'Pending')");

    $sql = "SELECT idTournament as id, tournamentName as name, game, status FROM tournament";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $tournaments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "data" => $tournaments
    ];
}




function getTournamentById($id) {
    $pdo = DBConnex::getInstance();

    $sql = "SELECT idTournament as id, tournamentName as name, game, status FROM tournament WHERE idTournament = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    $tournament = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        "data" => $tournament
    ];
}




function addTournament($data) {
    $pdo = DBConnex::getInstance();

    try {
        $pdo->beginTransaction();

        $nbTeams = isset($data["teamCount"]) ? (int)$data["teamCount"] : 0;

        if ($nbTeams < 2) {
            throw new Exception("Nombre d'équipes insuffisant.");
        }

        $stmt = $pdo->prepare("
            INSERT INTO tournament (tournamentName, game)
            VALUES (:name, :game)
        ");

        $stmt->bindParam(":name", $data["name"], PDO::PARAM_STR);
        $stmt->bindParam(":game", $data["game"], PDO::PARAM_STR);
        $stmt->execute();

        $newTournamentId = $pdo->lastInsertId();

        // Calcul de la structure du tournoi
        // log(8, 2) = 3 rounds
        $nbRounds = ceil(log($nbTeams, 2));

        // Premier round : 8 équipes / 2 = 4 matchs
        $matchesPerRound = pow(2, $nbRounds) / 2;

        for ($roundNum = 1; $roundNum <= $nbRounds; $roundNum++) {
            $nameRound = "Round " . $roundNum;

            $stmtR = $pdo->prepare("INSERT INTO round (nameRound, idTournament) VALUES (:nameRound, :idTournament)");
            $stmtR->bindParam(":nameRound", $nameRound, PDO::PARAM_STR);
            $stmtR->bindParam(":idTournament", $newTournamentId, PDO::PARAM_INT);
            $stmtR->execute();

            $currentRoundId = $pdo->lastInsertId();

            $stmtM = $pdo->prepare("INSERT INTO `match` (idRound, pointsTeam1, pointsTeam2) VALUES (:idRound, 0, 0)");

            for ($matchIndex = 1; $matchIndex <= $matchesPerRound; $matchIndex++) {
                $stmtM->bindParam(":idRound", $currentRoundId, PDO::PARAM_INT);
                $stmtM->execute();
            }

            // Divise par 2 pour le round suivant (ex: 4 -> 2 -> 1)
            $matchesPerRound /= 2;
        }

        $pdo->commit();

        return [
            "data" => [
                "id" => (int)$newTournamentId,
                "name" => $data["name"],
                "game" => $data["game"],
                "status" => "In Progress"
            ]
        ];

    } catch (Exception $e) {
        // En cas d'erreur (clé manquante, erreur SQL, etc.), on annule tout
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return [
            "success" => false,
            "error" => $e->getMessage()
        ];
    }
}


function deleteTournament($id) {
    $pdo = DBConnex::getInstance();

    try {
        // Supprimer matchs (via rounds)
        $stmt1 = $pdo->prepare("DELETE FROM `match` WHERE idRound IN (SELECT idRound FROM round WHERE idTournament = :id)");
        $stmt1->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt1->execute();

        // Supprimer rounds
        $stmt2 = $pdo->prepare("DELETE FROM round WHERE idTournament = :id");
        $stmt2->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt2->execute();


        // Supprimer équipes liées au tournoi
        $stmtTeams = $pdo->prepare("DELETE FROM team WHERE idTournament = :id");
        $stmtTeams->bindParam(":id", $id, PDO::PARAM_INT);
        $stmtTeams->execute();

        // supprimer tournoi
        $stmt3 = $pdo->prepare("DELETE FROM tournament WHERE idTournament = :id");
        $stmt3->bindParam(":id", $id, PDO::PARAM_INT);
        $success = $stmt3->execute();

        return ["success" => $success];

    } catch (PDOException $e) {
        return [
            "success" => false,
            "error" => $e->getMessage()
        ];
    }
}


function modifTournament($id, $data) {
    $pdo = DBConnex::getInstance();

    try {
        $stmt = $pdo->prepare("UPDATE tournament SET tournamentName = :name, game = :game, status = :status WHERE idTournament = :id
        ");

        $stmt->bindParam(":name", $data["name"], PDO::PARAM_STR);
        $stmt->bindParam(":game", $data["game"], PDO::PARAM_STR);
        $stmt->bindParam(":status", $data["status"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();

        return [
            "data" => [
                "id" => (int)$id,
                "name" => $data["name"],
                "game" => $data["game"],
                "status" => $data["status"]
            ]
        ];

        } catch (PDOException $e) {
            return [
                "error" => "Erreur de mise à jour",
                "message" => $e->getMessage()
            ];
        }
}




//api/v1/tournament/{tournamentId}/team/{teamId}
//Pour un tournoi donné et une équipe donnée, supprimer l'équipe du tournoi
function deleteTeamFromTournament($tournamentId, $teamId) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare(
        "DELETE FROM team 
        WHERE idTeam = :teamId 
        AND idTournament = :tournamentId"
    );

    $stmt->bindParam(":teamId", $teamId, PDO::PARAM_INT);
    $stmt->bindParam(":tournamentId", $tournamentId, PDO::PARAM_INT);

    return $stmt->execute();
}


function renderTournamentImage($tournamentId) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT image FROM tournament WHERE idTournament = ?");
    $stmt->execute([$tournamentId]);
    $tournament = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tournament || empty($tournament['image']) || !file_exists($tournament['image'])) {
        http_response_code(404);
        exit;
    }

    $path = $tournament['image'];
    $extension = pathinfo($path, PATHINFO_EXTENSION);

    header("Content-Type: image/" . $extension);
    header("Content-Length: " . filesize($path));

    readfile($path);
    exit;
}


function uploadTournamentImage($tournamentId, $file) {
    if (!$file) return ["error" => "Aucun fichier reçu"];

    $dir = "uploads/";
    if (!is_dir($dir)) { mkdir($dir, 0777, true); }

    $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
    $path = $dir . "tournament_" . $tournamentId . "." . $ext;

    if (move_uploaded_file($file["tmp_name"], $path)) {
        $pdo = DBConnex::getInstance();

        $stmt = $pdo->prepare("UPDATE tournament SET image = :image WHERE idTournament = :id");
        $stmt->bindParam(':image', $path, PDO::PARAM_STR);
        $stmt->bindParam(':id', $tournamentId, PDO::PARAM_INT);
        $stmt->execute();

        $stmt = $pdo->prepare("SELECT idTournament, tournamentName, game, status FROM tournament WHERE idTournament = :id");
        $stmt->bindParam(':id', $tournamentId, PDO::PARAM_INT);
        $stmt->execute();

        $tournament = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($tournament) {
            return [
                "data" => [
                    "id" => (int)$tournament['idTournament'],
                    "name" => $tournament['tournamentName'],
                    "game" => $tournament['game'],
                    "status" => $tournament['status']
                ]
            ];
        }
        }
    }

