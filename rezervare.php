<?php
session_start();
include('conexiune.php');

// Verific dacă utilizatorul este logat  
if (!isset($_SESSION['utilizator_id'])) {
    die("Trebuie să fii logat pentru a face o rezervare. <a href='login.php'>Login aici</a>");
}

// iau id echipament
if (isset($_GET['id'])) {
    $id_echipament = mysqli_real_escape_string($conn, $_GET['id']);
} else {
    die("Echipament nespecificat. <a href='index.php'>Înapoi la catalog</a>");
}

// iau detalii echipament (pus aici pt a avea numele în notificare)

$sql_detalii = "SELECT denumire, stoc_disponibil FROM echipamente WHERE id = '$id_echipament'";

$rezultat_detalii = mysqli_query($conn, $sql_detalii);
$detalii = mysqli_fetch_assoc($rezultat_detalii);

if (!$detalii) {
    die("Echipamentul nu există.");
}

// formular de rezervare
if (isset($_POST['confirma_rezervare'])) {
    $id_client = $_SESSION['utilizator_id'];
    $data_start = $_POST['data_start'];
    $data_final = $_POST['data_final'];
  
    if ($detalii['stoc_disponibil'] > 0) {
        $sql_rezervare = "INSERT INTO rezervari (id_client, id_echipament, data_start, data_final, status) 
		VALUES ('$id_client', '$id_echipament', '$data_start', '$data_final', 'activa')";
        
        if (mysqli_query($conn, $sql_rezervare)) {
            $sql_update_stoc = "UPDATE echipamente SET stoc_disponibil = stoc_disponibil - 1 WHERE id = '$id_echipament'";
            mysqli_query($conn, $sql_update_stoc);

            //notificare
            $mesaj_notificare = "Salut! Rezervarea ta pentru '" . $detalii['denumire'] . "' a fost confirmată. Te așteptăm pe data de " . $data_start . ".";
            $mesaj_notificare = mysqli_real_escape_string($conn, $mesaj_notificare);
            
            $sql_notif = "INSERT INTO notificari (id_client, mesaj, status_email) 
                          VALUES ('$id_client', '$mesaj_notificare', 'in_asteptare')";
            mysqli_query($conn, $sql_notif);

            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px; font-family: sans-serif;'>
                    <strong>Succes!</strong> Rezervarea a fost înregistrată. Verifică secțiunea 'Rezervările mele' pentru detalii.
                  </div>";
            echo "<script>setTimeout(function(){ window.location.href = 'profil.php'; }, 3000);</script>";
            exit();
        }
    } else {
        echo "<p style='color:red; padding: 20px;'>Ne pare rău, acest echipament nu mai este disponibil în stoc.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rezervare</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f4f7f6; }
        .container { padding: 30px; max-width: 600px; margin: auto; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 50px; }
        input[type="date"] { padding: 10px; width: 100%; box-sizing: border-box; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; }
        input[type="submit"] { background: #27ae60; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold; }
    </style>
</head>
<body>

<div style="background: #2c3e50; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #3498db;">
    <div>
          <a href="index.php" style="color: white; text-decoration: none; font-size: 20px;"><strong>EquipmentList</strong></a>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <span>Salut, <strong><?php echo htmlspecialchars($_SESSION['utilizator_nume']); ?></strong>!</span>
        <a href="profil.php" style="background: #27ae60; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Rezervările Mele</a>
        <a href="logout.php" style="background: #c0392b; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Rezervare pentru: <span style="color: #3498db;"><?php echo htmlspecialchars($detalii['denumire']); ?></span></h2>
    <hr>
    <form method="post">
        <label>Data Ridicare:</label>
        <input type="date" name="data_start" min="<?php echo date('Y-m-d'); ?>" required>
        
        <label>Data Returnare:</label>
        <input type="date" name="data_final" min="<?php echo date('Y-m-d'); ?>" required>
        
        <input type="submit" name="confirma_rezervare" value="Confirmă Rezervarea">
    </form>
    <br>
    <a href="index.php" style="color: #666; text-decoration: none; display: block; text-align: center;">Anulează și mergi înapoi</a>
</div>

</body>
</html>