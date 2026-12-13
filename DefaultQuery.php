<?php
// If Search is InActive
// sql query to count total number of records of salaries table
$sql = "SELECT COUNT(*) AS totalrows FROM salaries";
// try-catch block
try
{
    // Execute the sql query
    $result = $conn->query($sql);
    if(!$result)
    {
        // If error occurs, then throw an exception 
        throw new Exception("Something Went Wrong. Please try again later.");
    }
    else
    {   // If sql query is successful
        if($result->num_rows > 0)
        {
            $row = $result->fetch_assoc();
            // Put total number of records in $data['totalrows']
            $data['totalrows'] = $row['totalrows'];
            
            // try-catch block
            try
            {
                // If $_GET['page'] exists and is not null, then $page = $_GET['page'] else $page = 1
                $page = $_GET['page'] ?? 1;
                // sanitize the page variable using testInput() function 
                $page = testInput($page);
                
                // If page variable is less than 0 or greater than 2844047, then
                if($page < 0 || $page > 2844047)
                {
                    // thrown an exception about page number
                    throw new Exception("Page Number must be between 1-2844047!");
                }
                else
                {
                    // If page number is between 1- 2844047
                    // i variable is Serial Number, is 1 for page 1, 11 for page 2 and so on.
                    $i = (($page - 1) * 10) + 1; 
                    // start variable is the index of record of salaries table, 0 for 1st record, 1 for 2nd and so on.
                    $start = $i - 1;
                    // Fetch first 10 records starting from index $start
                    $sql = "SELECT * FROM salaries LIMIT $start, 10";

                    // try-catch block
                    try
                    {
                        // Execute the sql query
                        $result = $conn->query($sql);
                        if(!$result)
                        {
                            // If error occurs, then throw an exception
                            throw new Exception("Unable to fetch data from salaries table.");
                        }
                        else
                        {
                            // If sql query is successful
                            if($result->num_rows > 0)
                            {
                                // If sql query returned records 
                                // Output buffering Starts
                                ob_start();
                                // Output data in form of table
                                echo "<tr><th>S.No.</th><th>Employee Number<div class='ascending'></div></th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
                                while($row = $result->fetch_assoc())
                                {
                                    echo "<tr><td>" . $i . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                                    $row['salary'] . "</td><td>" . $row['from_date'] . 
                                    "</td><td>" . $row['to_date'] . "</td></tr>";
                                    $i++;
                                }

                                // Get the contents of output buffer
                                $data['pagedata'] = ob_get_contents();
                                // Empty and end the output buffer
                                ob_end_clean();

                                // status is success
                                $data['status'] = 'success';
                                // Convert data to json format
                                $jsonData = json_encode($data);
                                // Tell the client that the response is JSON
                                header('Content-Type:application/json');
                                // Output data to client
                                echo $jsonData;
                            }
                        }
                    }
                    catch(Exception $e)
                    {
                        // status is error
                        $data['status'] = 'error';
                        // error message
                        $data['error'] = 
                        "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
                        // Convert data to json format
                        $data = json_encode($data);
                        // Tell the client that the response is JSON
                        header('Content-Type:application/json');
                        // Output data to client
                        echo $data;
                        // exit the php script
                        exit();
                    }
                }
            }
            catch(Exception $e)
            {
                // status is error
                $data['status'] = 'error';
                // error message
                $data['error'] = "<tr><td style='color:red;'>Page Number must be between 1-2844047!</td></tr>";
                // Convert data to json format
                $data = json_encode($data);
                // Tell the client that the response is JSON
                header('Content-Type:application/json');
                // Output data to client
                echo $data;
                // exit the php script
                exit();
            }
        }
        else
        {
            // If sql query is unsuccessful
            // status is error
            $data['status'] = 'error';
            // error message
            $data['error'] = "<tr><td style='color:red;'>No data exist in salaries table.</td></tr>";
            // Convert data to json format
            $data = json_encode($data);
            // Tell the client that the response is JSON
            header('Content-Type:application/json');
            // Output data to client
            echo $data;
            // exit the php script
            exit();
        }
    }
}
catch(Exception $e)
{
    // status is error
    $data['status'] = 'error';
    // error message
    $data['error'] = 
    "<tr><td style='color:red;'>Something Went Wrong. Please try again later.</td></tr>";
    // Convert data to json format
    $data = json_encode($data);
    // Tell the client that the response is JSON
    header('Content-Type:application/json');
    // Output data to client
    echo $data;
    // exit the php script
    exit();
}
?>
