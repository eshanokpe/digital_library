<?php
include('assets/config/config.php');

if(isset($_POST['bc_name'])) {
    $bc_name = $_POST['bc_name'];
    $query = "SELECT bc_id FROM iL_BookCategories WHERE bc_name = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $bc_name);
    $stmt->execute();
    $stmt->bind_result($bc_id);
    $stmt->fetch();
    echo $bc_id;
    $stmt->close();
}
?> 