<?php
session_start(); 
include('conexiune.php');

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $parola_introdusa = $_POST['parola'];

    // Cautam utilizatorul dupa email
    $sql = "SELECT * FROM clienti WHERE email = '$email'";
    $rezultat = mysqli_query($conn, $sql);

    if (mysqli_num_rows($rezultat) == 1) {
        $utilizator = mysqli_fetch_assoc($rezultat);
        
        // Verific daca parola introdusa corespunde cu cea criptata 
        if (password_verify($parola_introdusa, $utilizator['parola'])) {
            
            //Verific daca este blocat
            if ($utilizator['status_cont'] == 'blocat') {
                echo "<p style='color:red;'>Ne pare rău, contul tău a fost blocat de administrator!</p>";
            } else {
                // Autentificare reusita - salvez datele
                $_SESSION['utilizator_id'] = $utilizator['id'];
                $_SESSION['utilizator_nume'] = $utilizator['nume'];
                $_SESSION['tip'] = $utilizator['tip_clienti'];

                echo "<p style='color:green;'>Autentificare reușită! Bine ai venit, " . htmlspecialchars($utilizator['nume']) . ".</p>";
                echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 2000);</script>";
            }
        } else {
            echo "<p style='color:red;'>Parolă incorectă!</p>";
        }
    } else {
        echo "<p style='color:red;'>Nu există un cont cu acest email!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Logare</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            background: #f4f7f6; 
            display: flex;
            flex-direction: column;
            min-height: 100vh; }

        .main-wrapper {
			flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;   }

        .container {  
			width: 100%;
            max-width: 400px; 
            background: white; 
            padding: 40px;
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);}

        h2 { 
            text-align: center; 
            color: #2c3e50; 
            margin-top: 0;
            margin-bottom: 10px;}

        p {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 30px; }

        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #34495e;
            font-size: 14px; }

        input[type="email"], 
        input[type="password"] { 
            padding: 12px 15px; 
            width: 100%; 
            box-sizing: border-box; 
            margin-bottom: 20px; 
            border: 1px solid #dcdfe6; 
            border-radius: 6px; 
            font-size: 15px;}

        input[type="email"]:focus, 
        input[type="password"]:focus {
            border-color: #3498db;
            outline: none; }

        input[type="submit"] { 
            background: #27ae60; 
            color: white; 
            border: none; 
            padding: 14px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-weight: bold; 
            font-size: 16px;
            margin-top: 10px;
            transition: background 0.3s;}

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #7f8c8d; }

    </style>
</head>
<body>

<div class="main-wrapper">
    <div class="container">
        <h2>Bun venit înapoi</h2>

        <form method="post" action="login.php"> 
            <label>Email</label>
            <input type="email" name="email" placeholder="Introdu email-ul" required>

            <label>Parolă</label>
            <input type="password" name="parola" placeholder="Introdu parola" required>

            <input type="submit" name="login" value="Conectare"> 
        </form>

        <div class="footer-link">
            Nu ai cont? <a href="register.php">Creează unul!</a>
        </div>
    </div>
</div>

</body>
</html>