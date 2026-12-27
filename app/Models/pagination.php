<?php
    // pagination.php script
    /* 
        The testInput() function is used to check and sanitize data. It accepts a single argument $data. The function trims the data for any extra whitespace, use the stripslashes() and htmlspecialchars() functions to further sanitize data. And then, it casts the data into an integer. And take the floor value of it using the floor() function. And then return the data variable. 
    */

    require_once(dirname(__DIR__) . '/Helpers/testInput.php');

    /* 
        The function testInput() is used to sanitize, validate and check the input data from the user for security reasons. It trims the data for any whitespaces, removes backslashes, that is, unquotes a quoted string, replace special characters to html entities, convert the data to integer, and then take floor value of the data before returning it to the caller. 
    */

    // Opens a new connection to the MySQL Server using MySQLi Object oriented construct
    require_once(dirname(__DIR__) . "/Database/DatabaseConnection.php");
        
    // If Search is Active
    if(isset($_GET['isSearchActive']) && $_GET['isSearchActive'] == 1)
    {
        // Include SearchActive.php file
        require_once(dirname(__DIR__) . "/Models/SearchActive.php");
    }
    else
    {
        // Include DefaultQuery.php file
        require_once(dirname(__DIR__) . "/Models/DefaultQuery.php");
    }
?>
