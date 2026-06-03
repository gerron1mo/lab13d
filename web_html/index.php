<?php
echo "<h1>LEMP + Docker Secrets</h1>";
echo "<h3>Autor: Oleksandr Perepelytsia</h3>";

$secret_path = '/run/secrets/db_root_password';
if (file_exists($secret_path)) {
    $db_password = trim(file_get_contents($secret_path));

    $conn = new mysqli('mysql_lemp', 'root', $db_password);

    if ($conn->connect_error) {
        echo "<p style='color:red;'>Polaczenie nieudane: " . $conn->connect_error . "</p>";
    } else {
        echo "<p style='color:green;'>Kontener PHP autoryzowal sie w bazie danych</p>";
    }
} else {
    echo "<p style='color:red;'>Plik sekretu nie jest dostępny</p>";
}
?>