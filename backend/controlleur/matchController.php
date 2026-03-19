<?php
require_once "dao/dbConnex.php";
require_once "dao/param.php";

function getAllMatch() {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT idMatch AS id, idRound FROM `match`");
    $stmt->execute();
    $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// array_map va parcourir chaque ligne du tableau $matches (venant de la base de données)
// et transformer chaque ligne selon la structure définie dans la fonction.
    $data = array_map(function($match) {
        return [
            "id" => $match['id'],
            "idRound" => $match['idRound']
        ];
    }, $matches);

    return ["data" => $data];
}


function getMatchById($id) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("
        SELECT
            idMatch AS id,
            idTeam1 AS team1Id,
            idTeam2 AS team2Id,
            pointsTeam1,
            pointsTeam2
        FROM `match`
        WHERE idMatch = :id
    ");
    $stmt->execute(['id' => $id]);
    $match = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        "data" => $match

        ];
}

function addMatch($data) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("
        INSERT INTO `match` (idTeam1, idTeam2, pointsTeam1, pointsTeam2, idRound)
        VALUES (:idTeam1, :idTeam2, :pointsTeam1, :pointsTeam2, :idRound)
    ");

    $stmt->bindParam(":idTeam1", $data["idTeam1"], PDO::PARAM_INT);
    $stmt->bindParam(":idTeam2", $data["idTeam2"], PDO::PARAM_INT);
    $stmt->bindParam(":pointsTeam1", $data["pointsTeam1"], PDO::PARAM_INT);
    $stmt->bindParam(":pointsTeam2", $data["pointsTeam2"], PDO::PARAM_INT);
    $stmt->bindParam(":idRound", $data["idRound"], PDO::PARAM_INT);

    return $stmt->execute();
}

function deleteMatch($id) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("
    DELETE FROM `match` 
    WHERE idMatch = :id");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    return $stmt->execute();
}

function getMatchesByTournament($idTournament) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("
        SELECT
            m.idMatch AS id,
            m.idTeam1 AS team1Id,
            m.idTeam2 AS team2Id,
            m.pointsTeam1 AS team1Point,
            m.pointsTeam2 AS team2Point,
            r.idTournament
        FROM `match` m, `round` r
        WHERE r.idTournament = :idTournament
        AND m.idRound = r.idRound
    ");

    $stmt->bindParam(":idTournament", $idTournament, PDO::PARAM_INT);
    $stmt->execute();
    $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "data" => $matches
        ];
}

// Récupère un match spécifique d'un tournoi
function getMatchByIdByTournament($idMatch, $idTournament) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("
        SELECT
            idMatch AS id,
            idTeam1 AS team1Id,
            idTeam2 AS team2Id,
            pointsTeam1 AS team1Point,
            pointsTeam2 AS team2Point
        FROM `match`
        WHERE idMatch = :idMatch
    ");

    $stmt->bindParam(":idMatch", $idMatch, PDO::PARAM_INT);
    $stmt->execute();

    $match = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        "data" => $match
    ];
}




// MODIFIER UN MATCH
function updateMatchPoints($idMatch, $teamId, $teamPoint) {
    $pdo = DBConnex::getInstance();

    // 1. Récupération de l'état actuel avant modification
    $stmt = $pdo->prepare("
        SELECT m.*, r.idTournament
        FROM `match` m
        JOIN round r ON m.idRound = r.idRound
        WHERE m.idMatch = :idMatch
    ");
    $stmt->bindParam(':idMatch', $idMatch, PDO::PARAM_INT);
    $stmt->execute();
    $match = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$match) return ["success" => false, "message" => "Match non trouvé"];

    // Déterminer l'ancien vainqueur avant l'update
    $oldWinnerId = null;
    if ($match['pointsTeam1'] !== null && $match['pointsTeam2'] !== null) {
        if ($match['pointsTeam1'] > $match['pointsTeam2']) $oldWinnerId = $match['idTeam1'];
        elseif ($match['pointsTeam2'] > $match['pointsTeam1']) $oldWinnerId = $match['idTeam2'];
    }

    // Mise à jour du score
    $colPoints = ($match['idTeam1'] == $teamId) ? "pointsTeam1" : "pointsTeam2";
    $stmtUp = $pdo->prepare("UPDATE `match` SET $colPoints = :pts WHERE idMatch = :idM");
    $stmtUp->bindParam(':pts', $teamPoint, PDO::PARAM_INT);
    $stmtUp->bindParam(':idM', $idMatch, PDO::PARAM_INT);
    $stmtUp->execute();

    // Mettre à jour l'objet local pour les calculs suivants
    $match[$colPoints] = $teamPoint;

    // 3. Gérer l'incrément / décrément des points de l'équipe
    if ($match['idTeam1'] && $match['idTeam2']) {
        $newWinnerId = null;
        if ($match['pointsTeam1'] > $match['pointsTeam2']) $newWinnerId = $match['idTeam1'];
        elseif ($match['pointsTeam2'] > $match['pointsTeam1']) $newWinnerId = $match['idTeam2'];

        // Si le vainqueur a changé
        if ($newWinnerId !== $oldWinnerId) {
            // Décrémenter l'ancien
            if ($oldWinnerId) {
                $stmtDec = $pdo->prepare("UPDATE team SET points = GREATEST(0, points - 1) WHERE idTeam = :oldW");
                $stmtDec->bindParam(':oldW', $oldWinnerId, PDO::PARAM_INT);
                $stmtDec->execute();
            }
            // Incrémenter le nouveau
            if ($newWinnerId) {
                $stmtInc = $pdo->prepare("UPDATE team SET points = points + 1 WHERE idTeam = :newW");
                $stmtInc->bindParam(':newW', $newWinnerId, PDO::PARAM_INT);
                $stmtInc->execute();
            }
        }

        // Propager le vainqueur au match suivant
        if ($newWinnerId !== null) {
            $stmtNext = $pdo->prepare("
                SELECT idMatch FROM `match`
                WHERE idRound = (
                    SELECT idRound FROM round
                    WHERE idTournament = :idT AND idRound > :currR
                    ORDER BY idRound ASC LIMIT 1
                )
                ORDER BY idMatch ASC
            ");
            $stmtNext->bindParam(':idT', $match['idTournament'], PDO::PARAM_INT);
            $stmtNext->bindParam(':currR', $match['idRound'], PDO::PARAM_INT);
            $stmtNext->execute();
            $nextRoundMatches = $stmtNext->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($nextRoundMatches)) {
                $stmtPos = $pdo->prepare("SELECT idMatch FROM `match` WHERE idRound = :idR ORDER BY idMatch ASC");
                $stmtPos->bindParam(':idR', $match['idRound'], PDO::PARAM_INT);
                $stmtPos->execute();
                $currentMatches = $stmtPos->fetchAll(PDO::FETCH_COLUMN);

                $pos = array_search($idMatch, $currentMatches);
                $targetMatchId = $nextRoundMatches[floor($pos / 2)];
                $targetCol = ($pos % 2 == 0) ? "idTeam1" : "idTeam2";

                $stmtAdv = $pdo->prepare("UPDATE `match` SET $targetCol = :winner WHERE idMatch = :nextM");
                $stmtAdv->bindParam(':winner', $newWinnerId, PDO::PARAM_INT);
                $stmtAdv->bindParam(':nextM', $targetMatchId, PDO::PARAM_INT);
                $stmtAdv->execute();
            }
        }
    }

    return ["success" => true];
}