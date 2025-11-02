<?php   
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"] =="POST"){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM tenants WHERE name=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss",$username,$password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows>0){
        $_SESSION['username']=$username;
        header("Location: home.php");
        exit;
    }else {
        $_SESSION['error']="invalid Username or Password";
        header("Location: index.php");
    }
}
?>