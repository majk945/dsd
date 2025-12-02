<?php
include("config.php"); // Lokálne nastavenia

// Prijatie vstupných dát z POST požiadavky
$pc = $_POST["pc"];
$nazov = $_POST["nazov"];
$vyrobca = $_POST["vyrobca"];
$popis = $_POST["popis"];
$kusov = $_POST["kusov"];
$cena = $_POST["cena"];
$kod = $_POST["kod"];

// Získanie časovej známky a generovanie ID
$id = date('YmdHis', time());

// ========================================
// 1. ZÁPIS DO LOKÁLNEJ DATABÁZY
// ========================================
$local_conn = new mysqli($servername, $username, $password, $dbname);

if ($local_conn->connect_error) {
    die("Connection failed to local DB: " . $local_conn->connect_error);
}

$local_sql = "INSERT INTO ntovar (id, pc, nazov, vyrobca, popis, kusov, cena, kod) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$local_stmt = $local_conn->prepare($local_sql);

if ($local_stmt === false) {
    die("Local prepare failed: " . $local_conn->error);
}

$local_stmt->bind_param("sssssiis", $id, $pc, $nazov, $vyrobca, $popis, $kusov, $cena, $kod);

if (!$local_stmt->execute()) {
    echo "Local execute failed: " . $local_stmt->error;
}

$local_stmt->close();
$local_conn->close();

echo "Záznam úspešne zapísaný do lokálnej DB.<br>";

// ========================================
// 2. ZÁPIS NA VŠETKY VZDIALENÉ UZLY
// ========================================
$failed_inserts = [];

foreach ($remote_nodes as $node_ip) {
    try {
        $remote_conn = new mysqli($node_ip, "root", "", "ntovar");

        if ($remote_conn->connect_error) {
            throw new Exception("Connection failed to $node_ip: " . $remote_conn->connect_error);
        }

        $remote_sql = "INSERT INTO ntovar (id, pc, nazov, vyrobca, popis, kusov, cena, kod) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $remote_stmt = $remote_conn->prepare($remote_sql);

        if ($remote_stmt === false) {
            throw new Exception("Prepare failed for $node_ip: " . $remote_conn->error);
        }

        $remote_stmt->bind_param("sssssiis", $id, $pc, $nazov, $vyrobca, $popis, $kusov, $cena, $kod);

        if (!$remote_stmt->execute()) {
            throw new Exception("Execute failed for $node_ip: " . $remote_stmt->error);
        }

        $remote_stmt->close();
        $remote_conn->close();

        echo "Záznam úspešne zapísaný na uzol: $node_ip<br>";

    } catch (Exception $e) {
        // Uloženie neúspešného SQL dotazu do súboru
        $failed_sql = "INSERT INTO ntovar (id, pc, nazov, vyrobca, popis, kusov, cena, kod) VALUES ('$id', '$pc', '$nazov', '$vyrobca', '$popis', '$kusov', '$cena', '$kod'); -- NODE: $node_ip" . PHP_EOL;
        file_put_contents('failed_transactions.txt', $failed_sql, FILE_APPEND);
        file_put_contents('failed_transactions2.txt', $failed_sql, FILE_APPEND);

        
        echo "CHYBA pri zápise na uzol $node_ip: " . $e->getMessage() . "<br>";
        $failed_inserts[] = $node_ip;
    }
}

// ========================================
// 3. VÝSLEDOK
// ========================================
if (empty($failed_inserts)) {
    echo "<br><b>✓ Záznam bol úspešne zapísaný do VŠETKÝCH databáz!</b>";
} else {
    echo "<br><b>⚠ Záznam zapísaný lokálne, ale ZLYHAL na uzloch: " . implode(", ", $failed_inserts) . "</b>";
    echo "<br>Neúspešné transakcie boli uložené do failed_transactions.txt pre neskoršiu synchronizáciu.";
}

// Presmerovanie späť na výpis
header('Location: index.php?menu=8');
exit;
?>