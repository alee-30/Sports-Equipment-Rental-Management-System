<?php
session_start();
include('conexiune.php');

if (!isset($_SESSION['tip']) || $_SESSION['tip'] !== 'admin') {
    die("Acces refuzat! Doar administratorii pot vedea rapoartele. <a href='index.php'>Înapoi la catalog</a>");
}

// nr. echipamente disponibile
$sql_disponibile = "SELECT COUNT(*) AS total_disponibile FROM echipamente WHERE stoc_disponibil > 0";
$res_disponibile = mysqli_query($conn, $sql_disponibile);
$date_disponibile = mysqli_fetch_assoc($res_disponibile);

// nr. rezervări active
$sql_active = "SELECT COUNT(*) AS total_active FROM rezervari WHERE status = 'activa'";
$res_active = mysqli_query($conn, $sql_active);
$date_active = mysqli_fetch_assoc($res_active);

// incasari totale 
$sql_venit = "SELECT SUM(suma) AS total_incasat FROM plati";
$res_venit = mysqli_query($conn, $sql_venit);
$date_venit = mysqli_fetch_assoc($res_venit);

// 3 cele mai cerute echipamente 
$sql_populare = "SELECT e.denumire, COUNT(r.id) AS numar_rezervari 
                 FROM echipamente e
                 LEFT JOIN rezervari r ON e.id = r.id_echipament
                 GROUP BY e.id
                 ORDER BY numar_rezervari DESC
                 LIMIT 3";
$res_populare = mysqli_query($conn, $sql_populare);

// nr. clienti unici
$sql_clienti = "SELECT COUNT(DISTINCT id_client) AS clienti_activi FROM rezervari";
$res_clienti = mysqli_query($conn, $sql_clienti);
$date_clienti = mysqli_fetch_assoc($res_clienti);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapoarte</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.6; background-color: #f4f4f4; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .card { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-left: 5px solid #2c3e50; background: #f9f9f9; }
        h2 { color: #2c3e50; margin-top: 0; }
        .valoare { font-size: 20px; font-weight: bold; color: #27ae60; }
        .label-albastru { color: #2980b9; }
        .label-portocaliu { color: #e67e22; }
    </style>
</head>
<body>

<div style="background: #2c3e50; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #3498db;">
    <div>
        <a href="index.php" style="color: white; text-decoration: none; font-size: 20px;"><strong>EquipmentList</strong></a>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <?php if(isset($_SESSION['utilizator_id'])): ?>
            <span style="margin-right: 10px;">Salut, <strong><?php echo htmlspecialchars($_SESSION['utilizator_nume']); ?></strong>!</span>
            <a href="admin.php" style="background: #e67e22; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Panou administrativ</a>
            <a href="logout.php" style="background: #c0392b; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <h1>Statistici Gestiune</h1>

    <div class="card">
        <h2>Încasări totale</h2>
        <p>Total încasări din plăți: <span class="valoare"><?php echo number_format($date_venit['total_incasat'] ?? 0, 2); ?> lei</span></p>
    </div>

    <div class="card">
        <h2>Gestiune Inventar</h2>
        <p>Tipuri de echipamente cu <span class="label-albastru">stoc disponibil</span>: 
           <span class="valoare"><?php echo $date_disponibile['total_disponibile']; ?></span></p>
    </div>

    <div class="card">
        <h2>Rezervări active</h2>
        <p>Număr total de <span class="label-portocaliu">rezervări active</span> în sistem: 
           <span class="valoare"><?php echo $date_active['total_active']; ?></span></p>
    </div>

    <div class="card">
        <h2>Cele mai cerute echipamente</h2>
        <ul>
            <?php while($row = mysqli_fetch_assoc($res_populare)): ?>
                <li><strong><?php echo $row['denumire']; ?></strong>: <?php echo $row['numar_rezervari']; ?> rezervări efectuate</li>
            <?php endwhile; ?>
        </ul>
    </div>

    <div class="card">
        <h2>Activitate clienți</h2>
        <p>Avem un număr de <span class="valoare"><?php echo $date_clienti['clienti_activi']; ?></span> clienți unici care au utilizat serviciile noastre.</p>
    </div>
	
	<div class="card" style="border-left-color: #9b59b6;">
    <h2>Stocuri aproape epuizate</h2>
    <p>Următoarele produse necesită reaprovizionare:</p>
    <ul>
        <?php
        // procedura stocată pentru stoc aproape epuizat
        $res_proc = mysqli_query($conn, "CALL StatisticaStoc()");
        
        if (mysqli_num_rows($res_proc) > 0) {
            while($stoc_critic = mysqli_fetch_assoc($res_proc)) {
                echo "<li><strong>" . $stoc_critic['denumire'] . "</strong> - Stoc: " . $stoc_critic['stoc_disponibil'] . "</li>";
            }
        } else {
            echo "<li>Toate produsele au stoc suficient.</li>";
        }
        ?>
    </ul>
	</div>
</div>

</body>
</html>