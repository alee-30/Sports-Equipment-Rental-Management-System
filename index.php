<?php
session_start();
include('conexiune.php');

// Preluare filtru
$filtru_categorie = isset($_GET['categorie']) ? mysqli_real_escape_string($conn, $_GET['categorie']) : '';

$sql = "SELECT e.*, c.nume_categorie, b.nume_brand 
        FROM echipamente e
        JOIN categorii c ON e.id_categorie = c.id
        JOIN brand b ON e.id_brand = b.id";

// Dacă utilizatorul a ales o categorie, adăugăm filtrul
if ($filtru_categorie != '') {
    $sql .= " WHERE c.nume_categorie = '$filtru_categorie'";}

$sql .= " ORDER BY e.denumire ASC"; 
$resursa = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Catalog Echipamente</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .header { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

<div style="background: #2c3e50; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #3498db;">
    <div>
        <a href="index.php" style="color: white; text-decoration: none; font-size: 20px;"><strong>EquipmentList</strong></a>
    </div>
    
    <div style="display: flex; gap: 15px; align-items: center;">
        <?php if(isset($_SESSION['utilizator_id'])): ?>
            <span>Salut, <strong><?php echo htmlspecialchars($_SESSION['utilizator_nume']); ?></strong>!</span>

            <?php if($_SESSION['tip'] == 'admin'): ?>
                <a href="admin.php" style="background: #e67e22; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 14px;">Panou Administrativ</a>
                <a href="rapoarte.php" style="background: #9b59b6; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 14px;">Rapoarte</a>
            <?php else: ?>
                <a href="profil.php" style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 14px;">Rezervările Mele</a>
            <?php endif; ?>

            <a href="logout.php" style="background: #c0392b; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 14px;">Logout</a>
            
        <?php else: ?>
            <a href="login.php" style="color: white; text-decoration: none;">Logare</a>
            <a href="register.php" style="background: #3498db; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none;">Cont Nou</a>
        <?php endif; ?>
    </div>
</div>

    <hr>

    <form method="get" action="index.php">
        <label>Filtrează după categorie:</label>
        <select name="categorie">
            <option value="">Toate categoriile</option>
            <?php
    // Luăm dinamic categoriile din bază pentru dropdown 
            $sql_cat = "SELECT nume_categorie FROM categorii";
            $res_cat = mysqli_query($conn, $sql_cat);
            while($cat = mysqli_fetch_assoc($res_cat)) {
                $selected = ($filtru_categorie == $cat['nume_categorie']) ? 'selected' : '';
                echo "<option value='".$cat['nume_categorie']."' $selected>".$cat['nume_categorie']."</option>";
            }
            ?>
        </select>
        <input type="submit" value="Aplică filtrul">
    </form>

    <br>

    <table>
        <thead>
            <tr>
                <th>Denumire Echipament</th>
                <th>Categorie</th>
                <th>Brand</th>
                <th>Mărime</th>
                <th>Preț/Zi</th>
                <th>Stoc</th>
                <th>Acțiune</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($resursa) > 0) {
                while($row = mysqli_fetch_assoc($resursa)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['denumire']) . "</td>";
                    echo "<td>" . $row['nume_categorie'] . "</td>";
                    echo "<td>" . $row['nume_brand'] . "</td>";
                    echo "<td>" . $row['marime'] . "</td>";
                    echo "<td>" . $row['pret_zi'] . " lei</td>";
                    echo "<td>" . ($row['stoc_disponibil'] > 0 ? $row['stoc_disponibil'] : "Epuizat") . "</td>";
                    echo "<td>";
                    if($row['stoc_disponibil'] > 0) {
                        echo "<a href='rezervare.php?id=" . $row['id'] . "'>Rezervă acum</a>";
                    } else {
                        echo "Indisponibil";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Nu s-au găsit echipamente.</td></tr>";
            }
            ?>
        </tbody>
    </table>
	
	<section style="margin-top: 50px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h3 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Punctele noastre de lucru</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
        <?php
        $locatii = mysqli_query($conn, "SELECT * FROM locatii");
        while($l = mysqli_fetch_assoc($locatii)): ?>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-top: 3px solid #3498db;">
                <strong style="display: block; color: #2c3e50;"><?php echo htmlspecialchars($l['nume_locatie']); ?></strong>
                <small style="color: #7f8c8d;"><?php echo htmlspecialchars($l['adresa']); ?> | <?php echo htmlspecialchars($l['telefon']); ?></small>
            </div>
        <?php endwhile; ?>
    </div>
</section>

</body>
</html>
