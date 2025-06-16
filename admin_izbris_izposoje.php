<?php
session_start();


if (!isset($_SESSION['loggedin']) || strtolower($_SESSION['user_role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_POST['id_izposoje'])) {
    die("ID izposoje ni podan.");
}

$id = intval($_POST['id_izposoje']);

$conn = new mysqli("localhost", "root", "", "SCCStock");
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

$stmt = $conn->prepare("DELETE FROM zgodovina_izposoj WHERE id_izposoje = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: zgodovinaizposoj.php");
    exit();
} else {
    echo "Napaka pri brisanju: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
