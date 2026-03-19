<?php
require_once "dao/dbConnex.php";
require_once "dao/param.php";



function getAllTeam() {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT idTeam as id, nameTeam as name, points FROM team");
    $stmt->execute();

    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "data" => $teams
    ];
}

function getTeamsByTournament($idTournament) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT idTeam as id, nameTeam as name, points FROM team WHERE idTournament = ?");
    $stmt->execute([$idTournament]);

    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "data" => $teams
    ];
}





function addTeam($data, $idTournament) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("INSERT INTO team (nameTeam, points, idTournament) VALUES (:name, 0, :idTournament)");
    $stmt->bindParam(":name", $data["name"], PDO::PARAM_STR);
    $stmt->bindParam(":idTournament", $idTournament, PDO::PARAM_INT);
    $stmt->execute();

    $newTeamId = $pdo->lastInsertId();

    $stmtMatch = $pdo->prepare("
        SELECT m.idMatch, m.idTeam1, m.idTeam2
        FROM `match` m
        JOIN round r ON m.idRound = r.idRound
        WHERE r.idTournament = :idT
        AND r.nameRound = 'Round 1'
        AND (m.idTeam1 IS NULL OR m.idTeam2 IS NULL)
        ORDER BY m.idMatch ASC
        LIMIT 1
    ");
    $stmtMatch->execute([':idT' => $idTournament]);
    $match = $stmtMatch->fetch(PDO::FETCH_ASSOC);

    if ($match) {
        if ($match['idTeam1'] === null) {
            $update = $pdo->prepare("UPDATE `match` SET idTeam1 = ? WHERE idMatch = ?");
        } else {
            $update = $pdo->prepare("UPDATE `match` SET idTeam2 = ? WHERE idMatch = ?");
        }
        $update->execute([$newTeamId, $match['idMatch']]);
    }

    return [
        "data" => [[
            "id" => (int)$newTeamId,
            "name" => $data["name"],
            "idTournament" => (int)$idTournament
        ]]
    ];
}




function deleteTeam($id) {
    $pdo = DBConnex::getInstance();

    $stmtMatch1 = $pdo->prepare("UPDATE `match` SET idTeam1 = NULL WHERE idTeam1 = :id");
    $stmtMatch1->execute(['id' => $id]);

    $stmtMatch2 = $pdo->prepare("UPDATE `match` SET idTeam2 = NULL WHERE idTeam2 = :id");
    $stmtMatch2->execute(['id' => $id]);

    $stmtTeam = $pdo->prepare("DELETE FROM team WHERE idTeam = :id");
    $stmtTeam->execute(['id' => $id]);

    return $stmtTeam->rowCount() > 0;
}





function updateTeamInTournament($tournamentId, $teamId, $data) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("UPDATE team SET nameTeam = :name WHERE idTeam = :teamId AND idTournament = :tournamentId");
    $stmt->bindParam(":name", $data["name"], PDO::PARAM_STR);
    $stmt->bindParam(":teamId", $teamId, PDO::PARAM_INT);
    $stmt->bindParam(":tournamentId", $tournamentId, PDO::PARAM_INT);
    $stmt->execute();

    $stmt = $pdo->prepare("SELECT idTeam as id, nameTeam as name, points FROM team WHERE idTeam = :teamId AND idTournament = :tournamentId");
    $stmt->bindParam(":teamId", $teamId, PDO::PARAM_INT);
    $stmt->bindParam(":tournamentId", $tournamentId, PDO::PARAM_INT);
    $stmt->execute();

    $team = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$team) {
        return [
            "data" => [
                "id" => null,
                "name" => "Équipe non trouvée",
                "points" => 0
            ]
        ];
    }

    return [
        "data" => [
            "id" => (int)$team['id'],
            "name" => $team['name'],
            "points" => (int)$team['points']
        ]
    ];
}





// Récupère une équipe spécifique d'un tournoi
function getTeamsByIdByTournament($idTeam, $idTournament) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT idTeam AS id, nameTeam AS name, points FROM team  WHERE idTeam = :idTeam AND idTournament = :idTournament");
    $stmt->bindValue(':idTeam', $idTeam, PDO::PARAM_INT);
    $stmt->bindValue(':idTournament', $idTournament, PDO::PARAM_INT);
    $stmt->execute();

    $team = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        "data" => [
            "id" => $team['id'],
            "name" => $team['name'],
            "points" => $team['points']
        ]
    ];
}


function renderTeamImage($teamId) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT image FROM team WHERE idTeam = ?");
    $stmt->execute([$teamId]);
    $team = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$team || empty($team['image']) || !file_exists($team['image'])) {
        http_response_code(404);
        exit;
    }

    $extension = pathinfo($team['image'], PATHINFO_EXTENSION);
    $mimeType = ($extension === 'png') ? 'image/png' : 'image/jpeg';

    header("Content-Type: " . $mimeType);
    header("Content-Length: " . filesize($team['image']));

    readfile($team['image']);
    exit;
}


function uploadTeamImage($teamId, $file) {
    if (!$file) return ["error" => "Aucun fichier reçu"];

    $dir = "uploads/";
    if (!is_dir($dir)) { mkdir($dir, 0777, true); }

    $pdo = DBConnex::getInstance();

    $stmtName = $pdo->prepare("SELECT nameTeam FROM team WHERE idTeam = ?");
    $stmtName->execute([$teamId]);
    $currentTeam = $stmtName->fetch(PDO::FETCH_ASSOC);

    if (!$currentTeam) {
        http_response_code(404);
        return ["error" => "Équipe introuvable"];
    }

    $teamName = $currentTeam['nameTeam'];
    $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
    $path = $dir . "team_" . md5($teamName) . "." . $ext;

    if (move_uploaded_file($file["tmp_name"], $path)) {

        $stmtUpdate = $pdo->prepare("UPDATE team SET image = :image WHERE nameTeam = :name");
        $stmtUpdate->execute([
            ':image' => $path,
            ':name'  => $teamName
        ]);

        $stmt = $pdo->prepare("SELECT idTeam, nameTeam, points FROM team WHERE idTeam = :id");
        $stmt->execute([':id' => $teamId]);
        $team = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            "data" => [
                "id" => (int)$team['idTeam'],
                "name" => $team['nameTeam'],
                "points" => $team['points']
            ]
        ];
    }

    http_response_code(500);
    return ["error" => "Échec du transfert"];
}