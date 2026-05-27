<?php
// Ladda in databasanslutningen
require_once 'db.php';

// Om vi kommer till den här raden utan att skriptet har stoppats av db.php, 
// betyder det att anslutningen fungerar felfritt!
echo "<h1>Tja bror! Databasanslutningen fungerar utmärkt! 🚀</h1>";

// (Valfritt) Testa om vi kan prata med databasen
// Byt ut 'users' mot namnet på en tabell som du vet finns i din d0019e_blog-databas
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "<p>Hittade följande tabeller i databasen:</p><ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
}
?>