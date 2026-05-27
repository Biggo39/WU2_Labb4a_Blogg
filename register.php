<?php
// register.php
require_once 'db.php';
include 'header.php';
include 'menu.php';

$message = "";

// Kolla om formuläret har skickats
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validering av indata
    if (empty($username) || empty($password)) {
        $message = "<div class='error'>Både användarnamn och lösenord måste fyllas i.</div>";
    } elseif (strlen($password) < 6) {
        $message = "<div class='error'>Lösenordet måste vara minst 6 tecken långt.</div>";
    } else {
        // Kolla om användarnamnet redan finns
        // (Förutsätter att din tabell heter 'users' och kolumnen 'username')
        $existing_user = fetch_single_prepared($conn, "SELECT id FROM users WHERE username = ?", "s", [$username]);
        
        if ($existing_user) {
            $message = "<div class='error'>Användarnamnet är redan upptaget.</div>";
        } else {
            // Hasha lösenordet - Mycket viktigt för säkerhetskravet!
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Spara till databasen
            $success = execute_prepared($conn, "INSERT INTO users (username, password) VALUES (?, ?)", "ss", [$username, $hashed_password]);
            
            if ($success) {
                $message = "<div class='success'>Registrering lyckades! Du kan nu logga in.</div>";
            } else {
                $message = "<div class='error'>Något gick fel vid registreringen.</div>";
            }
        }
    }
}
?>

<main>
    <h2>Registrera dig som bloggare</h2>
    <?php echo $message; ?>
    
    <form action="register.php" method="POST">
        <label for="username">Användarnamn:</label>
        <input type="text" id="username" name="username" required>
        
        <label for="password">Lösenord (minst 6 tecken):</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit">Registrera</button>
    </form>
</main>

<?php include 'footer.php'; ?>