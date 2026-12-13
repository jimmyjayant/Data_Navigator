<?php
// Function testInput()

function testInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = (int)$data;
    $data = floor($data);
    return $data;
}
?>
