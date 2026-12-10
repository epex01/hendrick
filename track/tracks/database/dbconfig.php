
<?php

$server_name = getenv("DB_HOST") ?: "db.fr-roub1.bengt.wasmernet.com";
$db_username = getenv("DB_USERNAME") ?: "hendrick_db";
$db_password = getenv("DB_PASSWORD") ?: "pw_6Do76iNIHxnNVHZkWIdP6CzEMH4qTYCy";
$db_name = getenv("DB_NAME") ?: "user_3b5a59be";
$db_port = (int) (getenv("DB_PORT") ?: 20184);

$connection = mysqli_connect(
    $server_name,
    $db_username,
    $db_password,
    $db_name,
    $db_port
);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($connection, "utf8mb4");

?>
