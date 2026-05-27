<?php
// admin/index.php
session_start();
require_once '../db.php';

// 1. SKYDD: Kolla om användaren är inloggad
if (!isset($_SESSION['user_id'])) {
    // Är man inte inloggad kastas man tillbaka till inloggningen
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$message = "";

// 2. SKAPA INLÄGG: Hantera formuläret när en bloggare publicerar
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $message = "<div class='error'>Både rubrik och innehåll måste fyllas i.</div>";
    } else {
        // Förutsätter att din post-tabell heter 'posts' med kolumnerna title, content, user_id
        $query = "INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)";
        // "ssi" står för String, String, Integer
        $success = execute_prepared($conn, $query, "ssi", [$title, $content, $user_id]);

        if ($success) {
            $message = "<div class='success'>Inlägget har publicerats!</div>";
        } else {
            $message = "<div class='error'>Något gick fel vid publiceringen.</div>";
        }
    }
}

// 3. HÄMTA INLÄGG: Viktigt säkerhetskrav! 
// Vi hämtar BARA inlägg där user_id matchar inloggad användare
$my_posts = fetch_all_prepared($conn, "SELECT * FROM posts WHERE user_id = ? ORDER BY id DESC", "i", [$user_id]);
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Administrationspanel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Lite snabb styling för textrutan */
        textarea {
            font-family: 'DM Sans', sans-serif;
            padding: 0.65rem 0.9rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--bg);
            color: var(--text);
            font-size: 0.95rem;
            width: 100%;
            outline: none;
            resize: vertical;
        }
        textarea:focus {
            border-color: var(--accent);
        }
    </style>
</head>
<body>
    <header>
        <h1>Kontrollpanel för <?php echo htmlspecialchars($username); ?></h1>
    </header>
    
    <nav>
        <ul>
            <li><a href="../index.php">Till publika startsidan</a></li>
            <li><a href="logout.php">Logga ut</a></li>
        </ul>
    </nav>
    
    <main>
        <h2>Skapa nytt inlägg</h2>
        <?php echo $message; ?>
        
        <form action="index.php" method="POST">
            <input type="hidden" name="create_post" value="1">
            
            <label for="title">Rubrik:</label>
            <input type="text" id="title" name="title" required>
            
            <label for="content">Innehåll:</label>
            <textarea id="content" name="content" rows="6" required></textarea>
            
            <button type="submit">Publicera inlägg</button>
        </form>

        <br><hr style="border: 0; border-top: 1px solid var(--border); margin: 2rem 0;"><br>

        <h2>Mina publicerade inlägg</h2>
        <?php if (empty($my_posts)): ?>
            <p>Du har inte publicerat några inlägg ännu.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Rubrik</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($my_posts as $post): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($post['title']); ?></td>
                            <td>Publicerad</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>