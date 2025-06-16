<?php
session_start();

$loginError = ""; 
$host = "localhost";
$db = "SCCStock";
$user = "root";
$pass = "";


$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];


    $stmt = $conn->prepare("SELECT * FROM uporabniki WHERE uporabnisko_ime = ? AND geslo = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
         $user = $result->fetch_assoc();
    $_SESSION["loggedin"] = true;
    $_SESSION["username"] = $username;
    $_SESSION["user_id"] = $user["id_uporabnik"];
    $_SESSION["user_role"] = $user['vloga'];
    $_SESSION["vloga"] = $user['vloga']; 

    header("Location: home.php");
    exit();
        exit();
    } else {
        $loginError = "Napačno uporabniško ime ali geslo.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="background">
        <div class="circle">Izposoja</div>
        <div class="circle">Zgodovina izposoj</div>
        <div class="circle">Zaloga</div>
        <div class="circle">KER zmoremo</div>
        <div class="circle">KER</div>
        <div class="circle">SCCStock</div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>
    
    <div class="login-container">
        <h2>Prijava</h2>
        <form method="post" action="">
            <label for="username">Uporabniško ime</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Geslo</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Prijava</button> <br><br>
            <?php if ($loginError): ?>
                <p style="color: red;"><?php echo $loginError; ?></p>
            <?php endif; ?>
          <div style="margin-top: 10px; text-align: center;">
    <a href="pozabljeno_geslo.php" style="text-decoration: none; color: #0071eb; font-size: 18px;">
        Pozabljeno geslo?
    </a>
</div>
            
        </form>

        
    </div>

</body>
</html>
