<?php

include("config2.php"); // Importuje nastavenia pre vzdialené pripojenie
include("config3.php"); // Importuje nastavenia pre vzdialené pripojenie

// Vytvorenie pripojenia k vzdialenej databáze
@$remote_conn2 = new mysqli($remote_servername2, $remote_username2, $remote_password2, $remote_dbname2);
@$remote_conn3 = new mysqli($remote_servername3, $remote_username3, $remote_password3, $remote_dbname3);
// Kontrola pripojenia k vzdialenej databáze
if ($remote_conn2->connect_error) {
    die("Connection failed to remote DB: " . $remote_conn->connect_error);
}
if ($remote_conn3->connect_error) {
    die("Connection failed to remote DB: " . $remote_conn->connect_error);
}

// Načítanie príkazov zo súboru
@$filename = 'failed_transactions.txt';
if (file_exists($filename) && is_readable($filename)) {
    $queries = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if ($queries) {
        foreach ($queries as $query) {
            // Odstráni koncový bodkočiarku pre konzistenciu
            $query = rtrim($query, ";");
            // Vykonanie príkazu
            if ($remote_conn2->query($query) === TRUE) {
                echo "Query executed successfully: " . $query . "\n";
            } else {
                echo "Error executing query: " . $remote_conn2->error . "\n";
            }
        }
        // Vymazanie obsahu súboru po úspešnej synchronizácii
        file_put_contents($filename, '');
    }
} else {
    echo "The file failed_transactions.txt does not exist or is not readable.\n";
}
@$filename = 'failed_transactions2.txt';
if (file_exists($filename) && is_readable($filename)) {
    $queries = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if ($queries) {
        foreach ($queries as $query) {
            // Odstráni koncový bodkočiarku pre konzistenciu
            $query = rtrim($query, ";");
            // Vykonanie príkazu
            if ($remote_conn3->query($query) === TRUE) {
                echo "Query executed successfully: " . $query . "\n";
            } else {
                echo "Error executing query: " . $remote_conn3->error . "\n";
            }
        }
        // Vymazanie obsahu súboru po úspešnej synchronizácii
        file_put_contents($filename, '');
    }
} else {
    echo "The file failed_transactions.txt does not exist or is not readable.\n";
}

// Zatvorenie pripojenia
$remote_conn2->close();
$remote_conn3->close();
?>
