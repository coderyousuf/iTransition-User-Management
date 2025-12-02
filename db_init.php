<?php
// db_init.php (optional helper - run via CLI or browser once)
require_once 'config.php';
$mysqli = db_connect();
$sql = file_get_contents(__DIR__ . '/init_db.sql');
if (!$mysqli->multi_query($sql)) {
    echo "Error: " . $mysqli->error;
} else {
    echo "Executed init SQL. Check DB.";
}
?>
