<?php
// db.php

// Hämta inloggningsuppgifterna
require_once 'db_credentials.php';

// Skapa anslutningen via mysqli
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Kontrollera om anslutningen fungerar
if ($conn->connect_error) {
    die("Databasanslutning misslyckades: " . $conn->connect_error);
}

// Sätt teckenkodning för att hantera å, ä, ö och emojis korrekt
$conn->set_charset("utf8mb4");

/**
 * Funktion för att hämta FLERA rader (t.ex. alla nyheter eller en lista på bloggare)
 * * Användningsexempel: 
 * $anvandare = fetch_all_prepared($conn, "SELECT * FROM users WHERE role = ?", "s", ["blogger"]);
 */
function fetch_all_prepared($conn, $query, $types = "", $params = []) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Förberedelse av SQL misslyckades: " . $conn->error);
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $data;
}

/**
 * Funktion för att hämta EN rad (t.ex. hämta en specifik användare vid inloggning)
 */
function fetch_single_prepared($conn, $query, $types = "", $params = []) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Förberedelse av SQL misslyckades: " . $conn->error);
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    return $data;
}

/**
 * Funktion för att lägga till (INSERT), uppdatera (UPDATE) eller ta bort (DELETE)
 * Returnerar true om det lyckades, annars false.
 */
function execute_prepared($conn, $query, $types, $params) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Förberedelse av SQL misslyckades: " . $conn->error);
    }
    
    $stmt->bind_param($types, ...$params);
    $success = $stmt->execute();
    $stmt->close();
    
    return $success;
}
?>