<?php
require_once "dao/dbConnex.php";
require_once "dao/param.php";


function getAllUser() {
    $pdo = DBConnex::getInstance();

    $sql = "SELECT idUser as id, email, username as name FROM user";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "data" => $users
    ];
}





function getUserById($id) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("SELECT idUser as id, email, username as name FROM user WHERE idUser = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        "data" => $user
    ];
}




function deleteUser($id) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare("
    DELETE FROM user 
    WHERE idUser = :id");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    return $stmt->execute();
}




function modifUser($id, $data) {
    $pdo = DBConnex::getInstance();

    $stmt = $pdo->prepare(
        "UPDATE user SET email = :email, username = :username WHERE idUser = :id"
    );

    $stmt->bindParam(":email", $data["email"], PDO::PARAM_STR);
    $stmt->bindParam(":username", $data["name"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    return [
        "data" => [
            "id" => $id,
            "email" => $data["email"],
            "name" => $data["name"]
        ]
    ];
}




function modifUserPassword($id, $data) {
    $pdo = DBConnex::getInstance();

    // 1. On hache le nouveau mot de passe
    $hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE user SET password = :password WHERE idUser = :id");

    $stmt->bindParam(":password", $hashedPassword, PDO::PARAM_STR);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $success = $stmt->execute();

    return [
        "success" => $success
    ];
}
