<?php
require_once "dao/dbConnex.php";
require_once "dao/param.php";

function getAllRound() {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT * FROM round"); 
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRoundById($id) {
    $pdo = DBConnex::getInstance();
    $stmt = $pdo->prepare("
        SELECT r.idRound AS id, r.nameRound AS name, GROUP_CONCAT(m.idMatch) AS matchIds
        FROM `round` r
        LEFT JOIN `match` m ON r.idRound = m.idRound
        WHERE r.idRound = :id
        GROUP BY r.idRound
    ");
    $stmt->execute(['id' => $id]);
    $round = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        "data" => [
            "id" => (int)$round['id'],
            "name" => $round['name'],
            "matchIds" => $round['matchIds'] ? array_map('intval', explode(',', $round['matchIds'])) : [0]
        ]
    ];
}



function getRoundsByTournament($idTournament) {
    $pdo = DBConnex::getInstance();
    $stmt = $pdo->prepare("
        SELECT
            r.idRound AS id,
            r.nameRound AS name,
            GROUP_CONCAT(m.idMatch) AS matchIds
        FROM `round` r
        LEFT JOIN `match` m ON r.idRound = m.idRound
        WHERE r.idTournament = :id
        GROUP BY r.idRound
    ");

    $stmt->execute(['id' => $idTournament]);
    $rounds = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = array_map(function($round) {
        return [
            "id" => (int)$round['id'],
            "name" => $round['name'],
            "matchIds" => $round['matchIds']
                ? array_map('intval', explode(',', $round['matchIds']))
                : [0]
        ];
    }, $rounds);

    return ["data" => $data];
}