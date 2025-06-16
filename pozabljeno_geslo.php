<?php
$host = "localhost";
$db = "SCCStock";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $newPassword = $_POST["new_password"];
    $confirmPassword = $_POST["confirm_password"];

    if ($newPassword !== $confirmPassword) {
        $message = "Gesli se ne ujemata.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM uporabniki WHERE uporabnisko_ime = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $update = $conn->prepare("UPDATE uporabniki SET geslo = ? WHERE uporabnisko_ime = ?");
            $update->bind_param("ss", $newPassword, $username);
            if ($update->execute()) {
                $message = "Geslo je bilo uspešno spremenjeno.";
            } else {
                $message = "Napaka pri posodabljanju gesla.";
            }
        } else {
            $message = "Uporabniško ime ni najdeno.";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Pozabljeno geslo</title>
    <link rel="stylesheet" href="login.css">
    <script>

        window.onload = function() {
            const msg = <?php echo json_encode($message); ?>;
            if (msg) alert(msg);
        };
    </script>
</head>
<body>
    <div class="login-container">
        <h2>Pozabljeno geslo</h2>
        <form method="post" action="">
            <label for="username">Uporabniško ime</label>
            <input type="text" id="username" name="username" required>

            <label for="new_password">Novo geslo</label>
            <input type="password" id="new_password" name="new_password" required>

            <label for="confirm_password">Potrdi novo geslo</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <button type="submit">Shrani novo geslo</button>
        </form>
        <br>
           <a href="login.php" style="text-decoration: none; color: #0071eb; font-size: 18px;">
        Nazaj na prijavo
    </a>
    </div>
</body>
</html>
