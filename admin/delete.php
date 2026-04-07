<?php 
require_once '../classes/database.php';
require_once '../classes/Article.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $articleManager = new Article($db);

    $id = $_GET['id'];  

    if ($articleManager->delete($id)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<h2 style='color: #ff3366; text-align: center; font-family: monospace; margin-top: 50px;'>ERROR: DELETION PROTOCOL FAILED.</h2>";
        echo "<a href='dashboard.php' style='display: block; text-align: center; color: #00ffff;'>RETURN TO DASHBOARD</a>";
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>