<?php

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = (int)$data;
    $data = floor($data);
    return $data;
}

try
{
    $conn = new mysqli("localhost", "root", "", "employees");
    if($conn->connect_error)
    {
        throw new Exception('Database Connection Failed!');
    }
    else
    {
        if(isset($_GET['isSearchActive']) && $_GET['isSearchActive'] == 1)
        {
            if(isset($_GET['SearchData']) && $_GET['SearchData'] != "")
            {
                $SearchData = $_GET['SearchData'];
                // Parses the URL query string into an array
                parse_str($SearchData, $result);
                //var_dump($result);
                //var_dump($SearchData); // Contains whole parameters in the form of name=value pairs

                if(isset($result['sno']) && test_input($result['sno']) != '')
                {
                    $serial_number = $result['sno'];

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

                if(isset($result['eno']) && test_input($result['eno']) != '')
                {
                    $employee_number = $result['eno'];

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

                if(isset($result['sal']) && test_input($result['sal']) != '')
                {
                    $salary = $result['sal'];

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

                if(isset($result['fromdate']))
                {
                    $fromdate = $result['fromdate'];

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

                if(isset($result['todate']))
                {
                    $todate = $result['todate'];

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

                if(isset($result['orderby']))
                {
                    $orderby = $result['orderby'];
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
                    $index = $serial_number - 1;
                    $sql = "SELECT * FROM salaries LIMIT $index, 1";
                    
                    try
                    {
                        $result = $conn->query($sql);
                        if(!$result)
                        {
                            throw new Exception("Unable to fetch data from salaries table.");
                        }
                        else
                        {
                            if($result->num_rows > 0)
                            {
                                ob_start(); // Output buffering Starts 
                                echo "<tr><th>S.No.</th><th>Employee Number</th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
                                $row = $result->fetch_assoc();

                                echo "<tr><td>" . $serial_number . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                                $row['salary'] . "</td><td>" . $row['from_date'] . 
                                "</td><td>" . $row['to_date'] . "</td></tr>";
                                
                                $data['pagedata'] = ob_get_contents(); // Get contents of output buffer
                                ob_end_clean(); // Empty and End the output buffer 
                                $data['status'] = 'success';
                                $data['totalrows'] = 1;
                                $data = json_encode($data); // Convert the data to json format 
                                echo $data;
                            }
                            else
                            {
                                $data['status'] = 'error';
                                $data['error'] = "<tr><td style='color:red;'>No record found!</td></tr>";
                                $data = json_encode($data); // Convert the data to json format 
                                echo $data;
                            }
                        }
                    }
                    catch(Exception $e)
                    {
                        $data['status'] = 'error';
                        $data['error'] = "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
                        $data = json_encode($data);
                        header('Content-Type:application/json');
                        echo $data;
                        exit();
                    }
                }
                else
                {
                    $sql = "SELECT * FROM salaries WHERE";

                    if(isset($employee_number))
                    {
                        $sql .= " emp_no $employee_number_operator $employee_number";
                    }

                    if(isset($salary))
                    {
                        if(str_ends_with($sql, 'WHERE'))
                        {
                            $sql .= " salary $salary_operator $salary";
                        }
                        else if(str_ends_with($sql, 'AND'))
                        {
                            $sql .= " salary $salary_operator $salary";
                        }
                        else
                        {
                            $sql .= " AND salary $salary_operator $salary";
                        }
                    }

                    if(isset($fromdate))
                    {
                        if(str_ends_with($sql, 'WHERE'))
                        {
                            $sql .= " from_date $fromdate_operator '$fromdate'";
                        }
                        else if(str_ends_with($sql, 'AND'))
                        {
                            $sql .= " from_date $fromdate_operator '$fromdate'";
                        }
                        else
                        {
                            $sql .= " AND from_date $fromdate_operator '$fromdate'";
                        }
                    }

                    if(isset($todate))
                    {
                        if(str_ends_with($sql, 'WHERE'))
                        {
                            $sql .= " to_date $todate_operator '$todate'";
                        }
                        else if(str_ends_with($sql, 'AND'))
                        {
                            $sql .= " to_date $todate_operator '$todate'";
                        }
                        else
                        {
                            $sql .= " AND to_date $todate_operator '$todate'";
                        }
                    }

                    if(isset($order) && isset($orderby))
                    {
                        if(str_ends_with($sql, 'WHERE'))
                        {
                            $sql = substr($sql, 0, -5);
                        }
                        $sql .= " ORDER BY $orderby $order";
                    }

                    try
                    {
                        $result = $conn->query($sql);
                        if(!$result)
                        {
                            throw new Exception("Unable to fetch data from salaries table.");
                        }
                        else
                        {
                            $data['totalrows'] = $result->num_rows;

                            $page = $_GET['page'] ? $_GET['page'] : 1;
                            $i = (($page - 1) * 10) + 1; // Serial Number, is 1 for page 1, 11 for page 2 and so on.

                            if(isset($serial_number) && $serial_number_operator == '>')
                            {
                                if($data['totalrows'] > $serial_number)
                                {
                                    $data['totalrows'] = $data['totalrows'] - $serial_number;
                                    $i = $serial_number + $i; // $i variable is serial number of the record in table in web browser
                                }
                                else
                                {
                                    $data['totalrows'] = 0;
                                    $data['status'] = 'error';
                                    $data['error'] = "<tr><td style='color:red;'>No record found!</td></tr>";
                                    $data = json_encode($data);
                                    echo $data;
                                    exit();
                                }
                            }
                            else if(isset($serial_number) && $serial_number_operator == '<')
                            {
                                if($data['totalrows'] > $serial_number)
                                {
                                    $data['totalrows'] = $serial_number;
                                    $limit = $serial_number;
                                }
                            }

                            if($data['totalrows'] > 0)
                            {
                                // $start variable is index of record
                                $start = $i - 1;

                                $sql .= " LIMIT $start, 10";

                                try
                                {
                                    $result = $conn->query($sql);

                                    if(!$result)
                                    {
                                        throw new Exception("Something Went Wrong. Please try again later.");
                                    }
                                    else
                                    {
                                        if($result->num_rows > 0)
                                        {
                                            ob_start(); // Output buffering Starts 
                                            echo "<tr>";
                                            echo "<th>S.No.</th>";
                                            if($order == 'ASC' && $orderby == 'emp_no')
                                            {
                                                echo "<th>Employee Number<div class='ascending'></div></th>";
                                            }
                                            else if($order == 'DESC' && $orderby == 'emp_no')
                                            {
                                                echo "<th>Employee Number<div class='descending'></div></th>";
                                            }
                                            else
                                            {
                                                echo "<th>Employee Number</th>";
                                            }

                                            if($order == 'ASC' && $orderby == 'salary')
                                            {
                                                echo "<th>Salary<div class='ascending'></div></th>";
                                            }
                                            else if($order == 'DESC' && $orderby == 'salary')
                                            {
                                                echo "<th>Salary<div class='descending'></div></th>";
                                            }
                                            else
                                            {
                                                echo "<th>Salary</th>";
                                            }

                                            if($order == 'ASC' && $orderby == 'from_date')
                                            {
                                                echo "<th>From Date<div class='ascending'></div></th>";
                                            }
                                            else if($order == 'DESC' && $orderby == 'from_date')
                                            {
                                                echo "<th>From Date<div class='descending'></div></th>";
                                            }
                                            else
                                            {
                                                echo "<th>From Date</th>";
                                            }

                                            if($order == 'ASC' && $orderby == 'to_date')
                                            {
                                                echo "<th>To Date<div class='ascending'></div></th>";
                                            }
                                            else if($order == 'DESC' && $orderby == 'to_date')
                                            {
                                                echo "<th>To Date<div class='descending'></div></th>";
                                            }
                                            else
                                            {
                                                echo "<th>To Date</th>";
                                            }

                                            echo "</tr>";
                                            while($row = $result->fetch_assoc())
                                            {
                                                echo "<tr><td>" . $i . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                                                $row['salary'] . "</td><td>" . $row['from_date'] . 
                                                "</td><td>" . $row['to_date'] . "</td></tr>";
                                                $i++;
                                                if(isset($limit) && ($i > $limit))
                                                {
                                                    break;
                                                }
                                            }

                                            $data["pagedata"] = ob_get_contents(); // Get contents of output buffer
                                            ob_end_clean(); // Empty and End the output buffer
                                            $data['status'] = 'success';
                                            $jsonData = json_encode($data);
                                            echo $jsonData;
                                        }
                                    }   
                                }
                                catch(Exception $e)
                                {
                                    $data['status'] = 'error';
                                    $data['error'] = "<tr><td style='color:red;'>Something Went Wrong. Please try again later.</td></tr>";
                                    $data = json_encode($data);
                                    header('Content-Type:application/json');
                                    echo $data;
                                    exit();
                                }        
                            }
                            else
                            {
                                $data['status'] = 'error';
                                $data['error'] = "<tr><td style='color:red;'>No record found!</td></tr>";
                                $data = json_encode($data);
                                echo $data;
                            }
                        }
                    }
                    catch(Exception $e)
                    {
                        $data['status'] = 'error';
                        $data['error'] = "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
                        $data = json_encode($data);
                        header('Content-Type:application/json');
                        echo $data;
                        exit();
                    }
                }
            }
        }
        else
        {
            $sql = "SELECT COUNT(*) AS totalrows FROM salaries";
            try
            {
                $result = $conn->query($sql);
                if(!$result)
                {
                    throw new Exception("Something Went Wrong. Please try again later.");
                }
                else
                {   
                    if($result->num_rows > 0)
                    {
                        $row = $result->fetch_assoc();
                        $data['totalrows'] = $row['totalrows'];
                        
                        try
                        {
                            // If $_GET['page'] exists and is not null, then $page = $_GET['page'] else $page = 1
                            $page = $_GET['page'] ?? 1;
                            $page = test_input($page);
                            
                            if($page < 0 || $page > 2844047)
                            {
                                throw new Exception("Page Number must be between 1-2844047!");
                            }
                            else
                            {
                                $i = (($page - 1) * 10) + 1; // Serial Number, is 1 for page 1, 11 for page 2 and so on.
                                // $start variable is the index of record of salaries table, 0 for 1st record, 1 for 2nd and so on.
                                $start = $i - 1;
                                // Fetch first 10 records starting from index $start
                                $sql = "SELECT * FROM salaries LIMIT $start, 10";

                                try
                                {
                                    $result = $conn->query($sql);
                                    if(!$result)
                                    {
                                        throw new Exception("Unable to fetch data from salaries table.");
                                    }
                                    else
                                    {
                                        if($result->num_rows > 0)
                                        {
                                            ob_start(); // Output buffering Starts 
                                            echo "<tr><th>S.No.</th><th>Employee Number<div class='ascending'></div></th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
                                            while($row = $result->fetch_assoc())
                                            {
                                                echo "<tr><td>" . $i . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                                                $row['salary'] . "</td><td>" . $row['from_date'] . 
                                                "</td><td>" . $row['to_date'] . "</td></tr>";
                                                $i++;
                                            }

                                            $data['pagedata'] = ob_get_contents();
                                            ob_end_clean();

                                            $data['status'] = 'success';
                                            $jsonData = json_encode($data);
                                            echo $jsonData;
                                        }
                                    }
                                }
                                catch(Exception $e)
                                {
                                    $data['status'] = 'error';
                                    $data['error'] = "<tr><td style='color:red;'>Unable to fetch data from salaries table.</td></tr>";
                                    $data = json_encode($data);
                                    header('Content-Type:application/json');
                                    echo $data;
                                    exit();
                                }
                            }
                        }
                        catch(Exception $e)
                        {
                            $data['status'] = 'error';
                            $data['error'] = "<tr><td style='color:red;'>Page Number must be between 1-2844047!</td></tr>";
                            $data = json_encode($data);
                            header('Content-Type:application/json');
                            echo $data;
                            exit();
                        }
                    }
                    else
                    {
                        $data['status'] = 'error';
                        $data['error'] = "<tr><td style='color:red;'>No data exist in salaries table.</td></tr>";
                        $data = json_encode($data);
                        header('Content-Type:application/json');
                        echo $data;
                        exit();
                    }
                }
            }
            catch(Exception $e)
            {
                $data['status'] = 'error';
                $data['error'] = "<tr><td style='color:red;'>Something Went Wrong. Please try again later.</td></tr>";
                $data = json_encode($data);
                header('Content-Type:application/json');
                echo $data;
                exit();
            }
        }
    }
}
catch(Exception $e)
{
    $data['status'] = 'error';
    $data['error'] = "<tr><td style='color:red;'>Database Connection Failed!</td></tr>";
    $data = json_encode($data);
    header('Content-Type:application/json');
    echo $data;
}
?>
