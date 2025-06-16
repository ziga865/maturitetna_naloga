<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['vloga'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID uporabnika ni podan.");
}

$id = intval($_GET['id']);

$mysqli = new mysqli("localhost", "root", "", "SCCStock");
if ($mysqli->connect_error) {
    die("Povezava ni uspela: " . $mysqli->connect_error);
}

$stmt = $mysqli->prepare("DELETE FROM uporabniki WHERE id_uporabnik = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: upravljanje_uporabnikov.php");
    exit();
} else {
    echo "Napaka pri brisanju: " . $stmt->error;
}

$stmt->close();
$mysqli->close();
?>
