<?php
// Create a MySQL database connection
$conn = require_once "config.php";

// Query the database for data
$sql = "SELECT * FROM table_name";
$result = mysqli_query($conn, $sql);

// Output the data to a CSV file
$filename = "data.csv";
header('Content-Type: application/csv');
header('Content-Disposition: attachment; filename="' . $filename . '";');

// Open the file handle
$output = fopen('php://output', 'w');

// Write the column headers to the file
fputcsv($output, array('Column 1', 'Column 2', 'Column 3'));

// Loop through the query results and write each row to the file
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

// Close the file handle
fclose($output);

// Close the database connection
mysqli_close($conn);
?>

