<?php
echo "<main>";
// content.php - Dynamisk frontend-hantering (Moment 4)

// FALL 1: Användaren har klickat på ett specifikt blogginlägg
if ($selected_post_id > 0) {
    $query = "SELECT posts.*, users.username FROM posts 
              JOIN users ON posts.user_id = users.id 
              WHERE posts.id = ?";
    $post = fetch_single_prepared($conn, $query, "i", [$selected_post_id]);
        
    if ($post) {
        echo "<article class='blog-post'>";
        echo "<h2>" . htmlspecialchars($post['title']) . "</h2>";
        echo "<p class='post-meta'>Skrivet av: <strong>" . htmlspecialchars($post['username']) . "</strong></p>";
        echo "<div class='post-body'>" . nl2br(htmlspecialchars($post['content'])) . "</div>";
        echo "</article>";
        echo "<br><p><a href='index.php' class='back-link'>&larr; Tillbaka till startsidan</a></p>";
    } else {
        echo "<div class='error'>Inlägget hittades inte.</div>";
    }

// FALL 2: Användaren har klickat på en specifik bloggare (Visar dennes bloggsida)
} elseif ($selected_user_id > 0) {
    $blogger = fetch_single_prepared($conn, "SELECT username FROM users WHERE id = ?", "i", [$selected_user_id]);
    
    if ($blogger) {
        echo "<h2>Blogg tillhörande " . htmlspecialchars($blogger['username']) . "</h2>";
        
        // Hämta alla inlägg som tillhör just denna bloggare
        $blogger_posts = fetch_all_prepared($conn, "SELECT * FROM posts WHERE user_id = ? ORDER BY id DESC", "i", [$selected_user_id]);
        
        if (empty($blogger_posts)) {
            echo "<p>Denna bloggare har inte publicerat några inlägg ännu.</p>";
        } else {
            echo "<ul class='post-list'>";
            foreach ($blogger_posts as $b_post) {
                echo "<li>";
                echo "<a href='index.php?post_id=" . $b_post['id'] . "'>" . htmlspecialchars($b_post['title']) . "</a>";
                echo "</li>";
            }
            echo "</ul>";
        }
        echo "<br><p><a href='index.php' class='back-link'>&larr; Tillbaka till alla bloggare</a></p>";
    } else {
        echo "<div class='error'>Bloggaren hittades inte.</div>";
    }

// FALL 3: Standard Välkomstsida (Visar senaste nyheterna + lista över alla bloggare)
} else {
    echo "<h3>Utforska de senaste inläggen eller välj en specifik bloggare i listan nedan.</h3>";
    
    // Sektion A: Nyheter (Senaste 5 publicerade inläggen från ALLA bloggare)
    echo "<section class='frontend-section'>";
    echo "<h3>Senaste inläggen (Nyheter)</h3>";
    
    $query = "SELECT posts.id, posts.title, users.username FROM posts 
              JOIN users ON posts.user_id = users.id 
              ORDER BY posts.id DESC LIMIT 5";
    $latest_posts = fetch_all_prepared($conn, $query);
        
    if (empty($latest_posts)) {
        echo "<p>Det finns inga publicerade inlägg på portalen än.</p>";
    } else {
        echo "<ul class='post-list'>";
        foreach ($latest_posts as $l_post) {
            echo "<li>";
            echo "<a href='index.php?post_id=" . $l_post['id'] . "'>" . htmlspecialchars($l_post['title']) . "</a> ";
            echo "<span class='author-tag'>av " . htmlspecialchars($l_post['username']) . "</span>";
            echo "</li>";
        }
        echo "</ul>";
    }
    echo "</section>";
    
    echo "<br><hr style='border:0; border-top:1px solid #d4caec; margin:1.5rem 0;'><br>";
    
    // Sektion B: Klickbar lista över bloggare
    echo "<section class='frontend-section'>";
    echo "<h3>Våra bloggare</h3>";
    $all_bloggers = fetch_all_prepared($conn, "SELECT id, username FROM users ORDER BY username ASC");
    
    if (empty($all_bloggers)) {
        echo "<p>Det finns inga registrerade bloggare ännu.</p>";
    } else {
        echo "<ul class='blogger-list'>";
        foreach ($all_bloggers as $blogger) {
            echo "<li>";
            echo "<a href='index.php?user_id=" . $blogger['id'] . "'>" . htmlspecialchars($blogger['username']) . "s blogg</a>";
            echo "</li>";
        }
        echo "</ul>";
    }
    echo "</section>";
}
echo "</main>";
?>