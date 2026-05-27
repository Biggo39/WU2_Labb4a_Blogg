<?php
// admin/login.php
session_start(); // Måste alltid ligga högst upp när vi jobbar med inloggning

// Eftersom denna fil ligger i en undermapp, måste vi stega ut ett steg (../) för att hitta db.php
require_once '../db.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "<div class='error'>Ej angivet användarnamn eller lösenord.</div>";
    } else {
        // Hämta användaren från databasen
        $user = fetch_single_prepared($conn, "SELECT * FROM users WHERE username = ?", "s", [$username]);
        
        // Verifiera att användaren finns OCH att lösenordet stämmer
        if ($user && password_verify($password, $user['password'])) {
            // Skapa sessioner för att minnas användaren
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Skicka vidare till administrationssidan (som vi bygger sen)
            header("Location: index.php"); 
            exit;
        } else {
            // Samma felmeddelande oavsett om namnet eller lösenordet är fel (säkerhetspraxis)
            $message = "<div class='error'>Fel användarnamn eller lösenord.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Logga in - Backend</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Backend Inloggning</h1>
    </header>
    
    <main>
        <h2>Logga in för att hantera dina inlägg</h2>
        <?php echo $message; ?>
        
        <form action="login.php" method="POST">
            <label for="username">Användarnamn:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Lösenord:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">Logga in</button>
        </form>
        <br>
        <a href="../index.php">&larr; Tillbaka till startsidan</a>
    </main>
</body>
</html>