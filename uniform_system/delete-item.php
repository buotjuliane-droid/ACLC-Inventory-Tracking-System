<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = mysqli_query($conn, "DELETE FROM uniforms WHERE id = '$id'");
    
    if($query) {
        header("Location: inventory.php?msg=Deleted successfully");
    } else {
        header("Location: inventory.php?msg=Error deleting record");
    }
} else {
    header("Location: inventory.php");
}
?>