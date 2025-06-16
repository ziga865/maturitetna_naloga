<?php
session_start();


if (!isset($_SESSION['loggedin']) || $_SESSION['vloga'] !== 'admin') {
    header("Location: login.php");
    exit();
}


$host = "localhost";
$db = "SCCStock";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}


$ime = trim($_POST['ime']);
$priimek = trim($_POST['priimek']);
$vloga = $_POST['vloga'];
$predmet = trim($_POST['predmet']);
$uporabnisko_ime = trim($_POST['uporabnisko_ime']);
$geslo = $_POST['geslo'];

if (empty($ime) || empty($priimek) || empty($vloga) || empty($uporabnisko_ime) || empty($geslo)) {
    echo "Prosimo, izpolnite vsa zahtevana polja.";
    exit();
}

$hashedPassword = password_hash($geslo, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO uporabniki (ime_uporabnik, priimek_uporabnik, vloga, predmet, uporabnisko_ime, geslo) 
                        VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $ime, $priimek, $vloga, $predmet, $uporabnisko_ime, $hashedPassword);

if ($stmt->execute()) {

    header("Location: upravljanje_uporabnikov.php");
    exit();
} else {
    echo "Napaka pri vnosu: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
