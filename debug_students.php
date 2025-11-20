<?php
// Simple script to check student data

$host = 'localhost';
$dbname = 'laraveldita';
$username = 'root';  // adjust if different
$password = '';      // adjust if different

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT id, nama, email FROM students LIMIT 5");
    $stmt->execute();
    
    echo "=== STUDENT DATA ===\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . "\n";
        echo "Nama: " . $row['nama'] . "\n";
        echo "Email: " . $row['email'] . "\n";
        echo "Nama bytes: " . bin2hex($row['nama']) . "\n";
        echo "---\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>