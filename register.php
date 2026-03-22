<?php
include('conexiune.php'); 

if (isset($_POST['register'])) {
// Preluare date din formular
    $nume = mysqli_real_escape_string($conn, $_POST['nume']); 
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $parola_simpla = $_POST['parola'];

// Criptarea parolei
    $parola_criptata = password_hash($parola_simpla, PASSWORD_DEFAULT);

    $sql = "INSERT INTO clienti (nume, email, parola, tip_clienti) VALUES ('$nume', '$email', '$parola_criptata', 'client')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Cont creat cu succes! Te poți loga.</p>";
    } else {
        echo "Eroare la creare cont: " . mysqli_error($conn); 
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cont nou</title>
    <style>
        body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            background: #f4f7f6; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;}

        .main-wrapper {flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;}

        .container {width: 100%;
            max-width: 450px; 
            background: white; 
            padding: 40px;
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);}

        h2 {text-align: center; 
            color: #2c3e50; 
            margin-top: 0;
            margin-bottom: 10px;}

        p { text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 30px;}

        label {display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #34495e;
            font-size: 14px;}

        input[type="text"], 
        input[type="email"], 
        input[type="password"] { 
            padding: 12px 15px; 
            width: 100%; 
            box-sizing: border-box; 
            margin-bottom: 20px; 
            border: 1px solid #dcdfe6; 
            border-radius: 6px; 
            font-size: 15px;}

        input[type="text"]:focus, 
        input[type="email"]:focus, 
        input[type="password"]:focus {
            border-color: #3498db;
            outline: none;}

        input[type="submit"] { 
            background: #3498db; 
            color: white; 
            border: none; 
            padding: 14px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-weight: bold; 
            font-size: 16px;
            margin-top: 10px;}

    </style>
</head>
<body>


<div class="main-wrapper">
    <div class="container">
        <h2>Cont Nou</h2>
        
        <form method="post" action="register.php"> 
            <label>Nume</label>
            <input type="text" name="nume" placeholder="Introdu numele tău..." required>

            <label>Email</label>
            <input type="email" name="email" placeholder="exemplu@mail.com" required>

            <label>Parolă</label>
            <input type="password" name="parola" placeholder="Parola" required>

            <input type="submit" name="register" value="Înregistrează-te"> 
        </form>
    </div>
</div>

</body>
</html>
