<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: browse_rentals.php");
    exit();
}

$rental_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM rentals WHERE rental_id = ?");
$stmt->bind_param("i", $rental_id);
$stmt->execute();
$rental = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$rental) {
    header("Location: browse_rentals.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM applications WHERE tenant_id = ? AND rental_id = ?");
$stmt->bind_param("ii", $user_id, $rental_id);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    header("Location: my_applications.php?msg=already_applied");
    exit();
}

$message = isset($_POST['message']) ? trim($_POST['message']) : '';

$stmt = $conn->prepare("INSERT INTO applications (tenant_id, rental_id, message, date) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $user_id, $rental_id, $message);
$stmt->execute();
$stmt->close();

header("Location: my_applications.php?msg=applied");
exit();
?>
