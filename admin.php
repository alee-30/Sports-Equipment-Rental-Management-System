<?php
session_start();
include('conexiune.php');

if (!isset($_SESSION['tip']) || $_SESSION['tip'] !== 'admin') {
    die("Acces interzis!");
}

//edit
$edit_data = null;
if (isset($_GET['editeaza'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['editeaza']);
    $res_edit = mysqli_query($conn, "SELECT * FROM echipamente WHERE id = '$id_edit'");
    $edit_data = mysqli_fetch_assoc($res_edit);
}

if (isset($_POST['salveaza_echipament'])) {
    $nume = mysqli_real_escape_string($conn, $_POST['nume']);
    $cat = $_POST['id_categorie'];
    $brand = $_POST['id_brand'];
    $marime = $_POST['marime'];
    $pret = $_POST['pret'];
    $stoc = $_POST['stoc'];

    if (isset($_POST['id_existent']) && !empty($_POST['id_existent'])) {
        // modificari
        $id_ex = $_POST['id_existent'];
        $sql = "UPDATE echipamente SET denumire='$nume', id_categorie='$cat', id_brand='$brand', 
                marime='$marime', pret_zi='$pret', stoc_disponibil='$stoc' WHERE id='$id_ex'";
    } else {
        // adaugari
        $sql = "INSERT INTO echipamente (denumire, id_categorie, id_brand, marime, pret_zi, stoc_disponibil) 
                VALUES ('$nume', '$cat', '$brand', '$marime', '$pret', '$stoc')";
    }
    mysqli_query($conn, $sql);
    header("Location: admin.php"); 
}

// stergere 
if (isset($_GET['sterge'])) {
    $id_sterge = mysqli_real_escape_string($conn, $_GET['sterge']);
    mysqli_query($conn, "DELETE FROM echipamente WHERE id = '$id_sterge'");
}
//rezervari
if (isset($_GET['status_rezervare']) && isset($_GET['id_r'])) {
    $id_r = $_GET['id_r'];
    $nou_status = $_GET['status_rezervare'];
    mysqli_query($conn, "UPDATE rezervari SET status = '$nou_status' WHERE id = '$id_r'");
}
//status clienti
if (isset($_GET['schimba_status_user']) && isset($_GET['id_u'])) {
    $id_u = $_GET['id_u'];
    $nou_status_u = $_GET['schimba_status_user'];
    mysqli_query($conn, "UPDATE clienti SET status_cont = '$nou_status_u' WHERE id = '$id_u'");
}
// Preluare date
$echipamente = mysqli_query($conn, "SELECT e.*, c.nume_categorie FROM echipamente e JOIN categorii c ON e.id_categorie = c.id");
$rezervari = mysqli_query($conn, "SELECT r.*, cl.nume AS nume_client, ec.denumire FROM rezervari r 
                                  JOIN clienti cl ON r.id_client = cl.id 
                                  JOIN echipamente ec ON r.id_echipament = ec.id");
$utilizatori = mysqli_query($conn, "SELECT * FROM clienti WHERE tip_clienti = 'client'");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Administrare</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f4f7f6; line-height: 1.6; }
        .admin-container { padding: 20px; max-width: 1200px; margin: auto; }
        section { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h1, h2 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #34495e; color: white; }
        .form-edit { background: #ebf5fb; padding: 20px; border: 1px solid #aed6f1; margin-bottom: 15px; border-radius: 5px; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; display: inline-block; font-weight: bold; }
        .btn-edit { background: #f1c40f; color: black; }
        .btn-del { background: #e74c3c; color: white; }
        .btn-save { background: #27ae60; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; font-weight: bold; }
        .status-blocat { color: red; font-weight: bold; }
        .status-activ { color: green; font-weight: bold; }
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
            <a href="rapoarte.php" style="background: #9b59b6; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Rapoarte</a>
            <a href="logout.php" style="background: #c0392b; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="admin-container">
    <h1>Panou administrativ</h1>

    <section>
        <h2>Gestiune catalog echipamente</h2>
        <div class="form-edit">
            <h4>
				<?php 
					echo $edit_data ? "Editează echipament (ID: ".$edit_data['id'].")" : "Adaugă echipament nou"; 
				?>
			</h4>
            <form method="post">
                <input type="hidden" name="id_existent" value="<?php echo $edit_data['id'] ?? ''; ?>">
                <input type="text" name="nume" placeholder="Nume Echipament" value="<?php echo $edit_data['denumire'] ?? ''; ?>" required style="padding: 8px;">
                <input type="number" name="id_categorie" placeholder="IdCat" value="<?php echo $edit_data['id_categorie'] ?? ''; ?>" style="width:70px; padding: 8px;">
                <input type="number" name="id_brand" placeholder="IdBrand" value="<?php echo $edit_data['id_brand'] ?? ''; ?>" style="width:80px; padding: 8px;">
                <input type="text" name="marime" placeholder="Mărime/Dim" value="<?php echo $edit_data['marime'] ?? ''; ?>" style="width:70px; padding: 8px;">
                <input type="number" step="0.01" name="pret" placeholder="Preț/zi" value="<?php echo $edit_data['pret_zi'] ?? ''; ?>" style="width:80px; padding: 8px;">
                <input type="number" name="stoc" placeholder="Stoc" value="<?php echo $edit_data['stoc_disponibil'] ?? ''; ?>" style="width:60px; padding: 8px;">
                <input type="submit" name="salveaza_echipament" value="Salvează" class="btn-save">
				
                <?php 
					if($edit_data): 
				?> 
				<a href="admin.php" style="margin-left:10px; color:#666;">Anulează</a> 
				<?php 
					endif; 
				?>
            </form>
        </div>

        <table>
            <tr>
				<th>Nume</th>
				<th>Categorie</th>
				<th>Stoc</th>
				<th>Acțiuni</th>
			</tr>
            <?php 
				while($e = mysqli_fetch_assoc($echipamente)): 
			?>
            <tr>
                <td><?php echo $e['denumire']; ?></td>
                <td><?php echo $e['nume_categorie']; ?></td>
                <td><?php echo $e['stoc_disponibil']; ?></td>
                <td>
                    <a href="admin.php?editeaza=<?php echo $e['id']; ?>" class="btn btn-edit">Editează</a>
                    <a href="admin.php?sterge=<?php echo $e['id']; ?>" class="btn btn-del" onclick="return confirm('Sigur dorești să ștergi acest produs?')">Șterge</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </section>

    <section>
        <h2>Gestionare rezervări</h2>
        <table>
            <tr>
				<th>Client</th>
				<th>Echipament</th>
				<th>Status</th>
				<th>Acțiuni</th>
			</tr>
            <?php 
				while($r = mysqli_fetch_assoc($rezervari)): 
			?>
            <tr>
                <td><?php echo $r['nume_client']; ?></td>
                <td><?php echo $r['denumire']; ?></td>
                <td><strong><?php echo strtoupper($r['status']); ?></strong></td>
                <td>
                    <a href="admin.php?id_r=<?php echo $r['id']; ?>&status_rezervare=finalizata" class="btn" style="background:#3498db; color:white;">Finalizează</a>
                    <a href="admin.php?id_r=<?php echo $r['id']; ?>&status_rezervare=anulata" class="btn btn-del">Anulează</a>
                </td>
            </tr>
            <?php 
				endwhile; 
			?>
        </table>
    </section>

    <section>
        <h2>Gestionare clienți</h2>
        <table>
            <tr>
				<th>Nume</th>
				<th>Email</th>
				<th>Status</th>
				<th>Acțiune</th>
			</tr>
            <?php 
				while($u = mysqli_fetch_assoc($utilizatori)): 
			?>
            <tr>
                <td><?php echo $u['nume']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td class="<?php echo ($u['status_cont'] == 'blocat') ? 'status-blocat' : 'status-activ'; ?>">
                    <?php 
						echo strtoupper($u['status_cont']); 
					?>
                </td>
                <td>
                    <a href="admin.php?id_u=<?php echo $u['id']; ?>&schimba_status_user=<?php echo ($u['status_cont'] == 'activ' ? 'blocat' : 'activ'); ?>">
                        <?php 
							echo ($u['status_cont'] == 'activ' ? 'Blochează cont' : 'Deblochează cont'); 
						?>
                    </a>
                </td>
            </tr>
            <?php 
				endwhile; 
			?>
        </table>
    </section>
</div>

</body>
</html>