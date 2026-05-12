<?php
$conn = mysqli_connect('127.0.0.1', 'root', '', 'school_erp', 3306);
if (!$conn) {
    echo "Connection failed: " . mysqli_connect_error();
    exit;
}

$result = mysqli_query($conn, "SHOW TABLES");
if ($result) {
    echo "Tables in school_erp database:\n";
    $count = 0;
    while ($row = mysqli_fetch_row($result)) {
        echo "- " . $row[0] . "\n";
        $count++;
    }
    echo "\nTotal tables: " . $count;
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>
