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


$conn = new mysqli("localhost", "root", "", "SCCStock");
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

$poizvedba = "SELECT * FROM uporabniki";
$rezultat = $conn->query($poizvedba);

if (!$rezultat) {
    die("Napaka pri poizvedbi: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Upravljanje uporabnikov</title>
    <link rel="stylesheet" href="upravljanje_uporabnikov.css">
     <link rel="stylesheet" href="home.css">
     <script src="upravljanje_uporabnikov.js"></script>
</head>
<header>


  <h1> 
    <a href="home.php" 
       style="text-decoration: none; color: white; cursor: pointer;"> 
      <span style="color: black; font-weight: bold; transition: color 0.3s;">
        KERstocks!
      </span>
    </a>
  </h1>

<div id="modalDodaj" class="modal">
  <div class="modal-content">
    <span class="close" onclick="zapriModal()">&times;</span>
    <h2 style = 'color: black;'>Dodaj novega uporabnika</h2>
    <form action="dodaj_uporabnika.php" method="POST">
        <label for="ime">Ime:</label>
        <input type="text" name="ime" required><br>

        <label for="priimek">Priimek:</label>
        <input type="text" name="priimek" required><br>

        <label for="vloga">Vloga:</label>
        <select name="vloga" required>
            <option value="uporabnik">Uporabnik</option>
            <option value="admin">Admin</option>
        </select><br>

        <label for="predmet">Predmet:</label>
        <input type="text" name="predmet"><br>

        <label for="uporabnisko_ime">Uporabniško ime:</label>
        <input type="text" name="uporabnisko_ime" required><br>

        <label for="geslo">Geslo:</label>
        <input type="password" name="geslo" required><br>

        <button type="submit" class="add-btn">Shrani uporabnika</button>
    </form>
  </div>
</div>

<div id="modalUredi" class="modal">
  <div class="modal-content">
    <span class="close" onclick="zapriModalUredi('modalUredi')">&times;</span>
    <h2 style = 'color: black;' >Uredi uporabnika</h2>
    <form action="shrani_urejenega_uporabnika.php" method="POST">
        <input type="hidden" name="id_uporabnik" id="uredi-id">

        <label for="ime">Ime:</label>
        <input type="text" name="ime" id="uredi-ime" required><br>

        <label for="priimek">Priimek:</label>
        <input type="text" name="priimek" id="uredi-priimek" required><br>

        <label for="vloga">Vloga:</label>
        <select name="vloga" id="uredi-vloga" required>
            <option value="uporabnik">Uporabnik</option>
            <option value="admin">Admin</option>
        </select><br>

        <label for="predmet">Predmet:</label>
        <input type="text" name="predmet" id="uredi-predmet"><br>

        <label for="uporabnisko_ime">Uporabniško ime:</label>
        <input type="text" name="uporabnisko_ime" id="uredi-uporabnisko_ime" required><br>

        <button type="submit" class="add-btn">Shrani spremembe</button>
    </form>
  </div>
</div>
  
</header>
<nav>
  <a href="home.php">Home</a>
  <a href="zaloga.php">Zaloga</a>
  <a href="zgodovinaizposoj.php">Zgodovina izposoj</a>
  <a href="kontakt.php">Kontakt</a>
</nav>

<div class="button-container">
    <button class="add-btn" onclick="odpriModal()">Dodaj novega uporabnika</button>
</div>

    <table>
        <tr>
            <th>ID</th>
            <th>Ime</th>
            <th>Priimek</th>
            <th>Vloga</th>
            <th>Predmet</th>
            <th>Uporabniško ime</th>
            <th>Dejanja</th>
        </tr>

        <?php while ($row = $rezultat->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id_uporabnik']) ?></td>
                <td><?= htmlspecialchars($row['ime_uporabnik']) ?></td>
                <td><?= htmlspecialchars($row['priimek_uporabnik']) ?></td>
                <td><?= htmlspecialchars($row['vloga']) ?></td>
                <td><?= htmlspecialchars($row['predmet']) ?></td>
                <td><?= htmlspecialchars($row['uporabnisko_ime']) ?></td>
                <td>
        
                        <button class="borrow-btn" onclick="odpriUrediModal(
                        <?= $row['id_uporabnik'] ?>,
                        '<?= htmlspecialchars($row['ime_uporabnik'], ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($row['priimek_uporabnik'], ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($row['vloga'], ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($row['predmet'], ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($row['uporabnisko_ime'], ENT_QUOTES) ?>'
                        )"> Uredi</button>
                  
                    <a href="izbrisi_uporabnika.php?id=<?= $row['id_uporabnik'] ?>" onclick="return confirm('Ali res želiš izbrisati tega uporabnika?');">
                        <button class="delete-btn">Izbriši</button>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<footer class="site-footer">
  <div class="footer-content">
    <div class="footer-section about">
      <h3>KERstocks!</h3>
      <p>Tvoja prva izbira za izposojo tehnoloških pripomočkov v Šolskem centru Celje. Kjer inovacije srečajo dostopnost.</p>
    </div>
    <div class="footer-section links">
      <h4>Hitre povezave</h4>
      <ul>
        <li><a href="home.php">Domov</a></li>
        <li><a href="zaloga.php">Zaloga</a></li>
        <li><a href="zgodovinaizposoj.php">Zgodovina izposoj</a></li>
        <li><a href="kontakt.php">Kontakt</a></li>
      </ul>
    </div>
    <div class="footer-section contact">
      <h4>Kontakt</h4>
      <p>Email: <a href="mailto:info@kerstocks.si">info@kerstocks.si</a></p>
      <p>Telefon: +386 31 123 456</p>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; 2025 KERstocks | Vse pravice pridržane.
  </div>
</footer>

</body>
</html>

<?php $conn->close(); ?>

