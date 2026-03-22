<?php
session_start();
include('conexiune.php');

if (!isset($_SESSION['utilizator_id'])) {
    header("Location: login.php");
    exit();
}
$id_client = $_SESSION['utilizator_id'];
$sql = "SELECT r.*, e.denumire, e.pret_zi 
        FROM rezervari r 
        JOIN echipamente e ON r.id_echipament = e.id 
        WHERE r.id_client = '$id_client' 
        ORDER BY r.data_start DESC";

$rezultat = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Profilul Meu</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        .status-activa { color: orange; font-weight: bold; }
        .status-finalizata { color: green; font-weight: bold; }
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
            <a href="logout.php" style="background: #c0392b; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <h1>Bună, <?php echo $_SESSION['utilizator_nume']; ?>!</h1>
    <p>Aici poți vedea istoricul rezervărilor tale!</p>
    <h2>Rezervările mele</h2>
    <table>
        <thead>
            <tr>
                <th>Echipament</th>
                <th>Data Start</th>
                <th>Data Final</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($rezultat) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($rezultat)): ?>
                    <tr>
                        <td><?php echo $row['denumire']; ?></td>
                        <td><?php echo $row['data_start']; ?></td>
                        <td><?php echo $row['data_final']; ?></td>
                        <td class="status-<?php echo $row['status']; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">Nu ai nicio rezervare efectuată încă.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
	
	<hr style="margin: 40px 0;">

	<section style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Mesaje și Notificări</h2>
    
    <?php
    // NOTIFICARI CLIENTI
    $id_client = $_SESSION['utilizator_id'];
    $sql_notificari = "SELECT * FROM notificari WHERE id_client = '$id_client' ORDER BY data_trimitere DESC";
    $rez_notif = mysqli_query($conn, $sql_notificari);

    if (mysqli_num_rows($rez_notif) > 0):
        while($notif = mysqli_fetch_assoc($rez_notif)): ?>
            <div style="border-left: 4px solid #3498db; background: #f8f9fa; padding: 15px; margin-bottom: 10px; border-radius: 0 5px 5px 0;">
                <small style="color: #7f8c8d;"><?php echo date('d-m-Y H:i', strtotime($notif['data_trimitere'])); ?></small>
                <p style="margin: 5px 0 0; color: #2c3e50;"><?php echo htmlspecialchars($notif['mesaj']); ?></p>
            </div>
        <?php endwhile;
    else: ?>
        <p style="color: #7f8c8d; font-style: italic;">Nu ai nicio notificare momentan.</p>
    <?php endif; ?>
	</section>
</div>

</body>
</html>