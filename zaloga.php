<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['user_role'];
$userId = $_SESSION['user_id'];


$host = 'localhost';
$user = 'root';
$password = '';
$database = 'sccstock';

$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}


if (isset($_POST['submitDevice'])) {
    $deviceName = $_POST['device_name'];
    $deviceType = $_POST['device_type'];
    $quantity = $_POST['quantity'];
    $purchasePrice = $_POST['purchase_price'];
    $totalPrice = $quantity * $purchasePrice;

    $sql = "INSERT INTO zaloga (ime_naprave, tip_naprave, kolicina, nabavna_cena, skupna_cena) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssidd", $deviceName, $deviceType, $quantity, $purchasePrice, $totalPrice);
    if ($stmt->execute()) {
        header("Location: zaloga.php");
        exit();
    } else {
        echo "Napaka pri dodajanju naprave: " . $conn->error;
    }
}

if (isset($_POST['editDevice'])) {
    $deviceId = $_POST['device_id'];
    $deviceName = $_POST['device_name'];
    $deviceType = $_POST['device_type'];
    $quantity = $_POST['quantity'];
    $purchasePrice = $_POST['purchase_price'];
    $totalPrice = $quantity * $purchasePrice;

    $sql = "UPDATE zaloga SET ime_naprave = ?, tip_naprave = ?, kolicina = ?, nabavna_cena = ?, skupna_cena = ? WHERE id_naprave = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiddi", $deviceName, $deviceType, $quantity, $purchasePrice, $totalPrice, $deviceId);
    if ($stmt->execute()) {
        header("Location: zaloga.php");
        exit();
    } else {
        echo "Napaka pri urejanju naprave: " . $conn->error;
    }
}


if (isset($_GET['delete'])) {
    $deviceId = $_GET['delete'];
    $conn->begin_transaction();
    try {
        $sqlDeleteHistory = "DELETE FROM zgodovina_izposoj WHERE id_naprave = ?";
        $stmt = $conn->prepare($sqlDeleteHistory);
        $stmt->bind_param("i", $deviceId);
        $stmt->execute();

        $sqlDeleteDevice = "DELETE FROM zaloga WHERE id_naprave = ?";
        $stmt = $conn->prepare($sqlDeleteDevice);
        $stmt->bind_param("i", $deviceId);
        $stmt->execute();

        $conn->commit();
        header("Location: zaloga.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "Napaka pri brisanju: " . $e->getMessage();
    }
}


if (isset($_POST['borrowDevice'])) {
    $deviceId = $_POST['borrow_device_id'];
    $quantity = $_POST['borrow_quantity'];
    $currentDate = date('Y-m-d H:i:s');

    $sqlCheck = "SELECT (kolicina - IFNULL((SELECT SUM(izposojena_kolicina) FROM zgodovina_izposoj WHERE id_naprave = ? AND datum_vrnitve IS NULL), 0)) AS available FROM zaloga WHERE id_naprave = ?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("ii", $deviceId, $deviceId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['available'] >= $quantity) {
        $sqlInsert = "INSERT INTO zgodovina_izposoj (id_uporabnik, id_naprave, izposojena_kolicina, datum_izposoje) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sqlInsert);
        $stmt->bind_param("iiis", $userId, $deviceId, $quantity, $currentDate);
        if ($stmt->execute()) {
            header("Location: zaloga.php");
            exit();
        } else {
            echo "Napaka pri izposoji: " . $conn->error;
        }
    } else {
        echo "Na voljo ni dovolj naprav za izposojo.";
    }
}


$sql = "SELECT z.*, (SELECT IFNULL(SUM(izposojena_kolicina), 0) FROM zgodovina_izposoj WHERE id_naprave = z.id_naprave AND datum_vrnitve IS NULL) AS izposojena_kolicina, (z.kolicina - (SELECT IFNULL(SUM(izposojena_kolicina), 0) FROM zgodovina_izposoj WHERE id_naprave = z.id_naprave AND datum_vrnitve IS NULL)) AS trenutna_zaloga FROM zaloga z";
$result = $conn->query($sql);
$naprave = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $naprave[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="zaloga.css">
    <script src="zaloga.js"></script>
    <title>Zaloga</title>
    
</head>
<body>
<header>
  <h1>
    <a href="home.php" 
       style="text-decoration: none; color: white; cursor: pointer;"> 
      <span style="color: black; font-weight: bold; transition: color 0.3s;">
        KERstocks!
      </span>
    </a>
</h1>
</header>

<nav>
  <a href="home.php">Home</a>
  <a href="zaloga.php">Zaloga</a>
  <a href="zgodovinaizposoj.php">Zgodovina izposoj</a>
  <a href="kontakt.php">Kontakt</a>
</nav>

    <div class="content">
        <table>
            <thead>
                <tr>
                    <th>Ime naprave</th>
                    <th>Tip naprave</th>
                    <th>Skupna količina</th>
                    <th>Izposojena količina</th>
                    <th>Trenutna zaloga</th>
                    <th>Nabavna cena (€)</th>
                    <th>Skupna vrednost (€)</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($naprave) === 0): ?>
                    <tr><td colspan="8">Ni podatkov v bazi.</td></tr>
                <?php else: ?>
                    <?php foreach ($naprave as $naprava): 
                        $trenutna_zaloga = $naprava['trenutna_zaloga'];
                        $izposojena_kolicina = $naprava['izposojena_kolicina'];
                        $razred = ($trenutna_zaloga <= 0) ? 'ni-na-voljo' : 'trenutna-zaloga';
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($naprava['ime_naprave']) ?></td>
                            <td><?= htmlspecialchars($naprava['tip_naprave']) ?></td>
                            <td><?= htmlspecialchars($naprava['kolicina']) ?></td>
                            <td><?= htmlspecialchars($izposojena_kolicina) ?></td>
                            <td class="<?= $razred ?>">
                                <?= $trenutna_zaloga ?>
                                <?php if ($trenutna_zaloga <= 0): ?>
                                    (vse izposojeno)
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($naprava['nabavna_cena']) ?></td>
                            <td><?= htmlspecialchars($naprava['skupna_cena']) ?></td>
                            <td>
                                <?php if (strtolower($userRole) === 'admin'): ?>
                                   <button class="borrow-btn" onclick="toggleEditForm(<?= $naprava['id_naprave'] ?>, '<?= htmlspecialchars($naprava['ime_naprave']) ?>', '<?= htmlspecialchars($naprava['tip_naprave']) ?>', <?= $naprava['kolicina'] ?>, <?= $naprava['nabavna_cena'] ?>)" >Uredi</button>
                                    <button class="delete-btn" onclick="confirmDelete(<?= $naprava['id_naprave'] ?>)">Izbriši</button>
                                <?php else: ?>
                                    <?php if ($trenutna_zaloga > 0): ?>
                                        <button class="borrow-btn" onclick="toggleBorrowForm(<?= $naprava['id_naprave'] ?>, '<?= htmlspecialchars($naprava['ime_naprave']) ?>', <?= $trenutna_zaloga ?>)">Izposodi</button>
                                    <?php else: ?>
                                        <span style="color: #999;">Ni na voljo</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if (strtolower($userRole) === 'admin'): ?>
            <div class="button-container">
                <button class="add-btn" onclick="toggleAddForm()">Dodaj napravo</button>
            </div>
        <?php endif; ?>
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



    <div id="addDeviceForm" class="modal">
        <form method="POST" action="zaloga.php">
            <h3>Dodaj novo napravo</h3>
            
            <label for="device_name">Ime naprave:</label>
            <input type="text" id="device_name" name="device_name" required>
            
            <label for="device_type">Tip naprave:</label>
            <input type="text" id="device_type" name="device_type" required>
            
            <label for="quantity">Količina:</label>
            <input type="number" id="quantity" name="quantity" required>
            
            <label for="purchase_price">Nabavna cena (€):</label>
            <input type="number" id="purchase_price" name="purchase_price" step="0.01" required>
            
            <div class="form-buttons">
                <button type="button" onclick="closeAllModals()">Prekliči</button>
                <button type="submit" name="submitDevice">Dodaj napravo</button>
            </div>
        </form>
    </div>


    <div id="editDeviceForm" class="modal">
        <form method="POST" action="zaloga.php">
            <h3>Uredi napravo</h3>
            
            <input type="hidden" id="edit_device_id" name="device_id">
            
            <label for="edit_device_name">Ime naprave:</label>
            <input type="text" id="edit_device_name" name="device_name" required>
            
            <label for="edit_device_type">Tip naprave:</label>
            <input type="text" id="edit_device_type" name="device_type" required>
            
            <label for="edit_quantity">Količina:</label>
            <input type="number" id="edit_quantity" name="quantity" required>
            
            <label for="edit_purchase_price">Nabavna cena (€):</label>
            <input type="number" id="edit_purchase_price" name="purchase_price" step="0.01" required>
            
            <div class="form-buttons">
                <button type="button" onclick="closeAllModals()">Prekliči</button>
                <button type="submit" name="editDevice">Shrani spremembe</button>
            </div>
        </form>
    </div>

   
    <div id="borrowDeviceForm" class="modal">
        <form method="POST" action="zaloga.php">
            <h3>Izposodi napravo</h3>
            
            <input type="hidden" id="borrow_device_id" name="borrow_device_id">
            
            <label for="borrow_device_name">Ime naprave:</label>
            <input type="text" id="borrow_device_name" name="borrow_device_name" readonly>
            
            <label>Na voljo: <span id="available_quantity"></span></label>
            
            <label for="borrow_quantity">Količina za izposojo:</label>
            <input type="number" id="borrow_quantity" name="borrow_quantity" min="1" required>
            
            <div class="form-buttons">
                <button type="button" onclick="closeAllModals()">Prekliči</button>
                <button type="submit" name="borrowDevice">Potrdi izposojo</button>
            </div>
        </form>
    </div>
</body>
</html>