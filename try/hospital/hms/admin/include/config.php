<?php
$dbServer = getenv('DB_HOST');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASSWORD');
$dbName = getenv('DB_NAME');

$con = mysqli_connect(
    $dbServer !== false ? $dbServer : 'localhost',
    $dbUser !== false ? $dbUser : 'root',
    $dbPass !== false ? $dbPass : '',
    $dbName !== false ? $dbName : 'hms'
);

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>