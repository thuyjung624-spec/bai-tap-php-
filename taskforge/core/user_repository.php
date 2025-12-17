<?php
require_once 'db_connector.php';

class user_repository {
    private $pdoDB;
    
    public function __construct() {
        $objDB = new db_connector();
        $this->pdoDB = $objDB->getPDO();
    }
    
    public function insertUser($strUsername, $strEmail, $strPassword) {
        $strHashedPassword = password_hash($strPassword, PASSWORD_DEFAULT);
        $strSQL = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute([
            ':username' => $strUsername,
            ':email' => $strEmail,
            ':password' => $strHashedPassword
        ]);
        return $this->pdoDB->lastInsertId();
    }
    
    public function findUserByUsername($strUsername) {
        $strSQL = "SELECT * FROM users WHERE username = :username";
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute([':username' => $strUsername]);
        return $objStmt->fetch();
    }
    
    public function validateCredentials($strUsername, $strPassword) {
        $arrUserData = $this->findUserByUsername($strUsername);
        if ($arrUserData && password_verify($strPassword, $arrUserData['password'])) {
            return $arrUserData;
        }
        return false;
    }
    
    public function usernameAlreadyExists($strUsername) {
        $strSQL = "SELECT COUNT(*) FROM users WHERE username = :username";
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute([':username' => $strUsername]);
        return $objStmt->fetchColumn() > 0;
    }
    
    public function emailAlreadyExists($strEmail) {
        $strSQL = "SELECT COUNT(*) FROM users WHERE email = :email";
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute([':email' => $strEmail]);
        return $objStmt->fetchColumn() > 0;
    }
}

