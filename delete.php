<?php 
require_once 'database.php';
require_once 'article.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $articleManager = new Article($db);
    $articleManager->id = $_GET['id'];
    $articleManager->delete();

    header("Location: index.php");
    exit;
}
?>