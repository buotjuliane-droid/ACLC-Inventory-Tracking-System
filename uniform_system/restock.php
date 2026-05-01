<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['add'])) {
    $id = $_GET['id'];
    $add = $_GET['add'];
    
    $check = mysqli_query($conn, "SELECT quantity FROM uniforms WHERE id = '$id'");
    $data = mysqli_fetch_assoc($check);
    $new_qty = $data['quantity'] + $add;
    
    mysqli_query($conn, "UPDATE uniforms SET quantity = '$new_qty' WHERE id = '$id'");
    
    header("Location: dashboard.php?msg=Restocked successfully (+$add items)");
} else {
    header("Location: dashboard.php");
}
?>