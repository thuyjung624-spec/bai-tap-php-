<?php
require_once 'db_connector.php';

class task_repository {
    private $pdoDB;
    
    public function __construct() {
        $objDB = new db_connector();
        $this->pdoDB = $objDB->getPDO();
    }
    
    public function selectAllTasks($intUserId, $strStatusFilter = null, $strSortField = 'due_date') {
        $strSQL = "SELECT * FROM tasks WHERE user_id = :user_id";
        $arrParams = [':user_id' => $intUserId];
        
        if ($strStatusFilter && $strStatusFilter !== 'all') {
            $strSQL .= " AND status = :status";
            $arrParams[':status'] = $strStatusFilter;
        }
        
        $arrValidSorts = ['due_date', 'created_at', 'title'];
        $strSortColumn = in_array($strSortField, $arrValidSorts) ? $strSortField : 'due_date';
        $strSQL .= " ORDER BY {$strSortColumn} ASC";
        
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute($arrParams);
        return $objStmt->fetchAll();
    }
    
    public function selectTaskById($intTaskId, $intUserId) {
        $strSQL = "SELECT * FROM tasks WHERE id = :id AND user_id = :user_id";
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute([
            ':id' => $intTaskId,
            ':user_id' => $intUserId
        ]);
        return $objStmt->fetch();
    }
    
    public function insertTask($intUserId, $strTitle, $strDescription, $strDueDate) {
        $strSQL = "INSERT INTO tasks (user_id, title, description, due_date, status) 
                   VALUES (:user_id, :title, :description, :due_date, 'pending')";
        $objStmt = $this->pdoDB->prepare($strSQL);
        $objStmt->execute([
            ':user_id' => $intUserId,
            ':title' => $strTitle,
            ':description' => $strDescription ?: null,
            ':due_date' => $strDueDate ?: null
        ]);
        return $this->pdoDB->lastInsertId();
    }
    
    public function updateTask($intTaskId, $intUserId, $strTitle, $strDescription, $strDueDate, $strStatus) {
        $strSQL = "UPDATE tasks SET title = :title, description = :description, 
                   due_date = :due_date, status = :status 
                   WHERE id = :id AND user_id = :user_id";
        $objStmt = $this->pdoDB->prepare($strSQL);
        return $objStmt->execute([
            ':title' => $strTitle,
            ':description' => $strDescription ?: null,
            ':due_date' => $strDueDate ?: null,
            ':status' => $strStatus,
            ':id' => $intTaskId,
            ':user_id' => $intUserId
        ]);
    }
    
    public function deleteTask($intTaskId, $intUserId) {
        $strSQL = "DELETE FROM tasks WHERE id = :id AND user_id = :user_id";
        $objStmt = $this->pdoDB->prepare($strSQL);
        return $objStmt->execute([
            ':id' => $intTaskId,
            ':user_id' => $intUserId
        ]);
    }
}

