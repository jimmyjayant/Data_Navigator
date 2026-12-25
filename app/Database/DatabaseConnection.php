<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employees";

try
{
    $conn = new mysqli($servername, $username, $password, $dbname);
    return $conn;
}
catch(mysqli_sql_exception $e)
{
    // status is error
    $data['status'] = 'error';
    // error message
    $data['error'] = "<tr><td style='color:red;'>Database Connection Failed!</td></tr>";
    // Convert data to json format
    $data = json_encode($data);
    // Tell the client that the response is JSON
    header('Content-Type:application/json');
    // Output data to client
    echo $data;
    exit();
}
?>
