<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['vloga'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "SCCStock");
if ($mysqli->connect_error) {
    die("Povezava ni uspela: " . $mysqli->connect_error);
}

$id = intval($_POST['id_uporabnik']);
$ime = $_POST['ime'];
$priimek = $_POST['priimek'];
$vloga = $_POST['vloga'];
$predmet = $_POST['predmet'];
$uporabnisko_ime = $_POST['uporabnisko_ime'];

$stmt = $mysqli->prepare("UPDATE uporabniki SET ime_uporabnik=?, priimek_uporabnik=?, vloga=?, predmet=?, uporabnisko_ime=? WHERE id_uporabnik=?");
$stmt->bind_param("sssssi", $ime, $priimek, $vloga, $predmet, $uporabnisko_ime, $id);

if ($stmt->execute()) {
    header("Location: upravljanje_uporabnikov.php");
    exit();
} else {
    echo "Napaka pri posodabljanju: " . $stmt->error;
}
?>
