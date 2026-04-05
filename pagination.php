<?php
    // pagination.php script
    /* 
        The test_input() function is used to check and sanitize data. It accepts a single argument $data. The function trims the data for any extra whitespace, use the stripslashes() and htmlspecialchars() functions to further sanitize data. And then, it casts the data into an integer. And take the floor value of it using the floor() function. And then return the data variable. 
    */

    /* 
        The function test_input() is used to sanitize, validate and check the input data from the user for security reasons. It trims the data for any whitespaces, removes backslashes, that is, unquotes a quoted string, replace special characters to html entities, convert the data to integer, and then take floor value of the data before returning it to the caller. 
    */
    function test_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        $data = (int)$data;
        $data = floor($data);
        return $data;
    }

    // All the main code of the pagination.php is put into try-catch block
    try
    {
        // Opens a new connection to the MySQL Server using MySQLi Object oriented construct
        $conn = new mysqli("localhost", "root", "", "employees");
        if($conn->connect_error)
        {
            // If error establishing connection to mysql server database, thrown an error.
            throw new Exception('Database Connection Failed!');
        }
        else
        {
            // If Search is Active
            if(isset($_GET['isSearchActive']) && $_GET['isSearchActive'] == 1)
            {
                // If Search Data is not an empty string 
                if(isset($_GET['SearchData']) && $_GET['SearchData'] != "")
                {
                    // Get the value of 'SearchData' from URL query string
                    $SearchData = $_GET['SearchData'];
                    // Parses the URL query string into an array
                    parse_str($SearchData, $result);
                    //var_dump($result);
                    //var_dump($SearchData); // Contains whole parameters in the form of name=value pairs

                    // If serial number is provided in SearchData
                    if(isset($result['sno']) && test_input($result['sno']) != '')
                    {
                        $serial_number = $result['sno'];

                        // If serial number operator is provided in SearchData
                        if(isset($result['serial_number_operator']))
                        {
                            $serial_number_operator = $result['serial_number_operator'];

                            if($serial_number_operator == 'greater')
                            {
                                $serial_number_operator = '>';
                            }
                            else if($serial_number_operator == 'less')
                            {
                                $serial_number_operator = '<';
                            }
                            else if($serial_number_operator == 'equal')
                            {
                                $serial_number_operator = '=';
                            }
                        }
                    }

                    // If employee number is provided in SearchData
                    if(isset($result['eno']) && test_input($result['eno']) != '')
                    {
                        $employee_number = $result['eno'];

                        // If employee number operator is provided in SearchData
                        if(isset($result['employee_number_operator']))
                        {
                            $employee_number_operator = $result['employee_number_operator'];

                            if($employee_number_operator == 'equal')
                            {
                                $employee_number_operator = '=';
                            }
                            else if($employee_number_operator == 'greater')
                            {
                                $employee_number_operator = '>';
                            }
                            else if($employee_number_operator == 'less')
                            {
                                $employee_number_operator = '<';
                            }
                        }
                    }

                    // If salary is provided in SearchData
                    if(isset($result['sal']) && test_input($result['sal']) != '')
                    {
                        $salary = $result['sal'];

                        // If salary operator is provided in SearchData
                        if(isset($result['salary_operator']))
                        {
                            $salary_operator = $result['salary_operator'];

                            if($salary_operator == 'equal')
                            {
                                $salary_operator = '=';
                            }
                            else if($salary_operator == 'greater')
                            {
                                $salary_operator = '>';
                            }
                            else if($salary_operator == 'less')
                            {
                                $salary_operator = '<';
                            }
                        }
                    }

                    // If fromdate is provided in SearchData
                    if(isset($result['fromdate']))
                    {
                        $fromdate = $result['fromdate'];

                        // If fromdate operator is provided in SearchData
                        if(isset($result['fromdate_operator']))
                        {
                            $fromdate_operator = $result['fromdate_operator'];

                            if($fromdate_operator == 'equal')
                            {
                                $fromdate_operator = '=';
                            }
                            else if($fromdate_operator == 'greater')
                            {
                                $fromdate_operator = '>';
                            }
                            else if($fromdate_operator == 'less')
                            {
                                $fromdate_operator = '<';
                            }
                        }
                    }

                    // If todate is provided in SearchData
                    if(isset($result['todate']))
                    {
                        $todate = $result['todate'];

                        // If todate operator is provided in SearchData
                        if(isset($result['todate_operator']))
                        {
                            $todate_operator = $result['todate_operator'];

                            if($todate_operator == 'equal')
                            {
                                $todate_operator = '=';
                            }
                            else if($todate_operator == 'greater')
                            {
                                $todate_operator = '>';
                            }
                            else if($todate_operator == 'less')
                            {
                                $todate_operator = '<';
                            }
                        }
                    }

                    // If order is provided in SearchData
                    if(isset($result['order']))
                    {
                        $order = $result['order'];

                        if($order == 'ascending')
                        {
                            $order = 'ASC';
                        }
                        else
                        {
                            $order = 'DESC';
                        }
                    }

                    // If orderby is provided in SearchData
                    if(isset($result['orderby']))
                    {
                        $orderby = $result['orderby'];

                        // orderby can be 'emp_no', 'salary', 'from_date', 'to_date' depending on user input
                        if($orderby == 'employee number')
                        {
                            $orderby = 'emp_no';
                        }
                        else if($orderby == 'salary')
                        {
                            $orderby = 'salary';
                        }
                        else if($orderby == 'fromdate')
                        {
                            $orderby = 'from_date';
                        }
                        else if($orderby == 'todate')
                        {
                            $orderby = 'to_date';
                        }
                    }

                    /* If serial number operator = 'equal', then all other parameters are neglected. And a single record is returned to the web browser in the form of table */
                    if(isset($serial_number) && $serial_number != '' && 
                        isset($serial_number_operator) && $serial_number_operator == '=')
                    {
                        // $index is the index of the record in salaries table. Serial number = 1 means index = 0
                        $index = $serial_number - 1;
                        // Get only one record from salaries table
                        $sql = "SELECT * FROM salaries LIMIT $index, 1";
                        
                        // try-catch block
                        try
                        {
                            $result = $conn->query($sql);
                            if(!$result)
                            {
                                // If error fetching data from salaries table, then throw an error
                                throw new Exception("Unable to fetch data from salaries table.");
                            }
                            else
                            {
                                // If query to salaries table returns a row
                                if($result->num_rows > 0)
                                {
                                    // Output buffering Starts
                                    ob_start();
                                    // Data will be sent to the web browser in form of a table having 5 columns and 1 row
                                    echo "<tr><th>S.No.</th><th>Employee Number</th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
                                    $row = $result->fetch_assoc();

                                    echo "<tr><td>" . $serial_number . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                                    $row['salary'] . "</td><td>" . $row['from_date'] . 
                                    "</td><td>" . $row['to_date'] . "</td></tr>";
                                    
                                    // Get contents of output buffer
                                    $data['pagedata'] = ob_get_contents();
                                    // Empty and End the output buffer
                                    ob_end_clean();
                                    $data['status'] = 'success';
                                    $data['totalrows'] = 1;
                                    /* $data associative array will have 3 named keys, status, totalrows and pagedata
                                    And it will be converted to json format before sending it to web browser to be parsed by vanilla js */
                                    // Convert the data to json format
                                    $data = json_encode($data);
                                    // Tell the client that the response is JSON
                                    header('Content-Type:application/json');
                                    // output data to client
                                    echo $data;
                                }
                                else
                                {
                                    // If query is unsuccessful or there is an error
                                    $data['status'] = 'error';
                                    // error message
                                    $data['error'] = "<tr><td style='color:red;'>No record found!</td></tr>";
                                    /* $data associative array will have 2 named keys, status and error. And it will be converted to json format before sending it to web browser to be parsed further by vanilla js. */
                                    // Convert the data to json format
                                    $data = json_encode($data);
                                    // Tell the client that the response is JSON
                                    header('Content-Type:application/json');
                                    // Output data to client
                                    echo $data;
                                }
                            }
                        }
                        catch(Exception $e)
                        {
                            // If an exception is thrown in try block, then it will be caught in catch block
                            $data['status'] = 'error';
                            // error message
                            $data['error'] = "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
                            // Convert the data to json format
                            $data = json_encode($data);
                            // Set the HTTP response header to indicate that the output will be in JSON format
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
                        // If Serial Number Operator is not equal to '=', then
                        // Construct the sql query string according to given parameters in SearchData variable
                        $sql = "SELECT * FROM salaries WHERE";

                        // If employee number is given in SearchData
                        if(isset($employee_number))
                        {
                            // append this to sql query string
                            $sql .= " emp_no $employee_number_operator $employee_number";
                        }

                        // If salary is given in SearchData
                        if(isset($salary))
                        {
                            // If sql query string ends with WHERE
                            if(str_ends_with($sql, 'WHERE'))
                            {
                                // append this to sql query string
                                $sql .= " salary $salary_operator $salary";
                            }
                            else if(str_ends_with($sql, 'AND'))
                            {
                                // If sql query string ends with AND, then append this to sql query string
                                $sql .= " salary $salary_operator $salary";
                            }
                            else
                            {
                                // Else, append this to sql query string
                                $sql .= " AND salary $salary_operator $salary";
                            }
                        }

                        // If fromdate is given in SearchData
                        if(isset($fromdate))
                        {
                            // If sql query string ends with WHERE
                            if(str_ends_with($sql, 'WHERE'))
                            {
                                // append this to sql query string
                                $sql .= " from_date $fromdate_operator '$fromdate'";
                            }
                            else if(str_ends_with($sql, 'AND'))
                            {
                                // If sql query string ends with AND, then append this to sql query string
                                $sql .= " from_date $fromdate_operator '$fromdate'";
                            }
                            else
                            {
                                // Else, append this to sql query string
                                $sql .= " AND from_date $fromdate_operator '$fromdate'";
                            }
                        }

                        // If todate is given in SearchData
                        if(isset($todate))
                        {
                            // If sql query string ends with WHERE
                            if(str_ends_with($sql, 'WHERE'))
                            {
                                // append this to sql query string
                                $sql .= " to_date $todate_operator '$todate'";
                            }
                            else if(str_ends_with($sql, 'AND'))
                            {
                                // If sql query string ends with AND, then append this to sql query string
                                $sql .= " to_date $todate_operator '$todate'";
                            }
                            else
                            {
                                // Else, append this to sql query string
                                $sql .= " AND to_date $todate_operator '$todate'";
                            }
                        }

                        // If order and orderby are provided in SearchData
                        if(isset($order) && isset($orderby))
                        {
                            // If sql query string ends with WHERE then no parameters are provided except order and orderby
                            if(str_ends_with($sql, 'WHERE'))
                            {
                                // remove WHERE from sql query string
                                $sql = substr($sql, 0, -5);
                            }
                            // append this to sql query string
                            $sql .= " ORDER BY $orderby $order";
                        }

                        // try-catch block
                        try
                        {
                            // Execute the sql query and store the result in $result variable
                            $result = $conn->query($sql);
                            if(!$result)
                            {
                                // If error executing the sql query, then throw an error
                                throw new Exception("Unable to fetch data from salaries table.");
                            }
                            else
                            {
                                // Store total rows returned from sql query in $data variable
                                $data['totalrows'] = $result->num_rows;

                                /* This is the main part of pagination feature in website. It shows data in form of pages on a single webpage. The first page contains a table having 10 rows from record 1 to 10. And second page contains records from 11 to 20. */
                                /* Get page parameter from URL query if it exists and not null, otherwise 1 and assign it to page variable */
                                $page = $_GET['page'] ?? 1;
                                // Sanitize the page variable using test_input() function
                                $page = test_input($page);
                                // Serial Number, is 1 for page 1, 11 for page 2 and so on. $i is the serial number here
                                $i = (($page - 1) * 10) + 1;

                                // If serial number is provided in SearchData and serial number operator is equal to '>', then
                                if(isset($serial_number) && $serial_number_operator == '>')
                                {
                                    /* If total records returned by sql query is greater than serial number */
                                    if($data['totalrows'] > $serial_number)
                                    {
                                        // then subtract it from $data['totalrows'] variable
                                        $data['totalrows'] = $data['totalrows'] - $serial_number;
                                        // $i variable is serial number of the record in table in web browser
                                        /* If $i is 1 for page 1 and serial number is 5, then $i will be 6 and on page 1, first entry of table row will be 6 */
                                        $i = $serial_number + $i;
                                    }
                                    else
                                    {
                                        /* If total records returned by sql query is less than or equal to serial number */
                                        // then total rows will be 0, since rows greater than serial number will be returned.
                                        // serial number field does not exist in salaries table, but when shown in web browser, then table contains a field named serial number.
                                        $data['totalrows'] = 0;
                                        // error will be returned
                                        $data['status'] = 'error';
                                        // error message
                                        $data['error'] = "<tr><td style='color:red;'>No record found!</td></tr>";
                                        // convert data to json format
                                        $data = json_encode($data);
                                        // Tell the client that the response is JSON
                                        header('Content-Type:application/json');
                                        // Output data to client
                                        echo $data;
                                        // exit the php script
                                        exit();
                                    }
                                }
                                else if(isset($serial_number) && $serial_number_operator == '<')
                                {
                                    // If serial number is provided in SearchData and serial number operator is equal to '<'
                                    /* If total records returned by sql query is greater than serial number */
                                    if($data['totalrows'] > $serial_number)
                                    {
                                        // Then only records upto serial number will be returned
                                        $data['totalrows'] = $serial_number;
                                        // limit variable is used to halt the rows output process in while loop when serial number is equal to limit variable
                                        $limit = $serial_number;
                                    }
                                }

                                // If sql query containing SearchData parameters yields a result
                                if($data['totalrows'] > 0)
                                {
                                    // $start variable is index of record
                                    $start = $i - 1;
                                    // append this to sql query string to get only atmost 10 records starting from index $start
                                    $sql .= " LIMIT $start, 10";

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
                                        {
                                            // If sql query execution is successful, then 
                                            if($result->num_rows > 0)
                                            {
                                                // Output buffering Starts
                                                ob_start();
                                                // Output data in form of a table
                                                echo "<tr>";
                                                echo "<th>S.No.</th>";
                                                /* If order is ascending and orderby is emp_no, then show a upside solid black triangle in Employee Number heading in table. */
                                                if($order == 'ASC' && $orderby == 'emp_no')
                                                {
                                                    echo "<th>Employee Number<div class='ascending'></div></th>";
                                                }
                                                else if($order == 'DESC' && $orderby == 'emp_no')
                                                {
                                                    /* If order is descending and orderby is emp_no, then show a downside solid black triangle in Employee Number heading in table. */
                                                    echo "<th>Employee Number<div class='descending'></div></th>";
                                                }
                                                else
                                                {
                                                    /* If orderby is not equal to emp_no, then output below. */
                                                    echo "<th>Employee Number</th>";
                                                }

                                                /* If order is ascending and orderby is salary, then show a upside solid black triangle in Salary heading in table. */
                                                if($order == 'ASC' && $orderby == 'salary')
                                                {
                                                    echo "<th>Salary<div class='ascending'></div></th>";
                                                }
                                                else if($order == 'DESC' && $orderby == 'salary')
                                                {
                                                    /* If order is descending and orderby is salary, then show a downside solid black triangle in Salary heading in table. */
                                                    echo "<th>Salary<div class='descending'></div></th>";
                                                }
                                                else
                                                {
                                                    /* If orderby is not equal to salary, then output below. */
                                                    echo "<th>Salary</th>";
                                                }

                                                /* If order is ascending and orderby is from_date, then show a upside solid black triangle in From Date heading in table. */
                                                if($order == 'ASC' && $orderby == 'from_date')
                                                {
                                                    echo "<th>From Date<div class='ascending'></div></th>";
                                                }
                                                else if($order == 'DESC' && $orderby == 'from_date')
                                                {
                                                    /* If order is descending and orderby is from_date, then show a downside solid black triangle in From Date heading in table. */
                                                    echo "<th>From Date<div class='descending'></div></th>";
                                                }
                                                else
                                                {
                                                    /* If orderby is not equal to from_date, then output below. */
                                                    echo "<th>From Date</th>";
                                                }

                                                /* If order is ascending and orderby is to_date, then show a upside solid black triangle in To Date heading in table. */
                                                if($order == 'ASC' && $orderby == 'to_date')
                                                {
                                                    echo "<th>To Date<div class='ascending'></div></th>";
                                                }
                                                else if($order == 'DESC' && $orderby == 'to_date')
                                                {
                                                    /* If order is descending and orderby is to_date, then show a downside solid black triangle in To Date heading in table. */
                                                    echo "<th>To Date<div class='descending'></div></th>";
                                                }
                                                else
                                                {
                                                    /* If orderby is not equal to to_date, then output below. */
                                                    echo "<th>To Date</th>";
                                                }

                                                echo "</tr>";
                                                while($row = $result->fetch_assoc())
                                                {
                                                    // Output row
                                                    echo "<tr><td>" . $i . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                                                    $row['salary'] . "</td><td>" . $row['from_date'] . 
                                                    "</td><td>" . $row['to_date'] . "</td></tr>";
                                                    // increment the serial number of row
                                                    $i++;
                                                    // If limit variable exists and serial number greater than limit variable, then
                                                    if(isset($limit) && ($i > $limit))
                                                    {
                                                        // break the loop, that is, stop outputting row
                                                        break;
                                                    }
                                                }

                                                // Get contents of output buffer
                                                $data["pagedata"] = ob_get_contents();
                                                // Empty and End the output buffer
                                                ob_end_clean();
                                                // status is success
                                                $data['status'] = 'success';
                                                // Convert the data to json format
                                                $jsonData = json_encode($data);
                                                // Output data to client
                                                echo $jsonData;
                                            }
                                        }   
                                    }
                                    catch(Exception $e)
                                    {
                                        // If an exception is thrown in try block, then it will be caught in catch block
                                        // status is error
                                        $data['status'] = 'error';
                                        // error message
                                        $data['error'] = "<tr><td style='color:red;'>Something Went Wrong. Please try again later.</td></tr>";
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
                                    // If sql quey containing SearchData parameters does not yield a result
                                    // status is error
                                    $data['status'] = 'error';
                                    // error message
                                    $data['error'] = "<tr><td style='color:red;'>No record found!</td></tr>";
                                    // Convert data to json format
                                    $data = json_encode($data);
                                    // Tell the client that the response is JSON
                                    header('Content-Type:application/json');
                                    // Output data to client
                                    echo $data;
                                }
                            }
                        }
                        catch(Exception $e)
                        {
                            // status is error
                            $data['status'] = 'error';
                            // error message
                            $data['error'] = "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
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
            }
            else
            {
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
                                // sanitize the page variable using test_input() function 
                                $page = test_input($page);
                                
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
                                        $data['error'] = "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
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
                    $data['error'] = "<tr><td style='color:red;'>Something Went Wrong. Please try again later.</td></tr>";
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
    }
    catch(Exception $e)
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
    }
?>
