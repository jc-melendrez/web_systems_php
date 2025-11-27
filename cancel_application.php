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

$stmt = $conn->prepare("SELECT * FROM applications WHERE tenant_id = ? AND rental_id = ?");
$stmt->bind_param("ii", $user_id, $rental_id);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$application) {
    header("Location: my_applications.php?msg=no_application");
    exit();
}

$stmt = $conn->prepare("DELETE FROM applications WHERE tenant_id = ? AND rental_id = ?");
$stmt->bind_param("ii", $user_id, $rental_id);
$stmt->execute();
$stmt->close();

header("Location: my_applications.php?msg=canceled");
exit();
?>
