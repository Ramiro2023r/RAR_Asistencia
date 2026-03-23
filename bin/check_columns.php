<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'attendance_schema';

try {
    $mysqli = new mysqli($host, $user, $pass, $db);
    echo "Connected to database '$db'.\n";
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage() . "\n");
}

echo "Columns in 'asistencias' table:\n";
try {
    $result = $mysqli->query("DESCRIBE asistencias");
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} catch (mysqli_sql_exception $e) {
    echo "Error describing table: " . $e->getMessage() . "\n";
}

$mysqli->close();
?>
