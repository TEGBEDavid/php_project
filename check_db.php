<?php
$conn = new mysqli('localhost', 'root', '', 'logement_platform');
if ($conn->connect_error) {
    die('CONNECT ERROR: ' . $conn->connect_error);
}

$result = $conn->query('SHOW TABLES');
if (!$result) {
    die('QUERY ERROR: ' . $conn->error);
}

$tables = [];
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

if (!in_array('users', $tables)) {
    echo 'Table users does not exist. Creating it...<br>';
    $create_sql = 'CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        role ENUM("locataire", "proprietaire") DEFAULT "locataire",
        photo VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )';
    if ($conn->query($create_sql)) {
        echo 'Table users created successfully.<br>';
    } else {
        echo 'Error creating table: ' . $conn->error . '<br>';
    }
} else {
    echo 'Table users exists. Checking columns...<br>';
    $result = $conn->query('DESCRIBE users');
    if ($result) {
        echo 'Columns: <br>';
        while ($row = $result->fetch_assoc()) {
            echo $row['Field'] . ': ' . $row['Type'] . '<br>';
        }
    } else {
        echo 'Error describing table: ' . $conn->error . '<br>';
    }
}

$conn->close();
?>