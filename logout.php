<?php
// admin/logout.php
session_start();

// Rensa all sessionsdata
session_unset();

// Förstör sessionen helt
session_destroy();

// Skicka tillbaka användaren till startsidan
header("Location: ../index.php");
exit;
?>