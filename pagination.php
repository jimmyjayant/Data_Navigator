<?php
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

                if(isset($result['sno']))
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

                if(isset($result['eno']))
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

                if(isset($result['sal']))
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
                    $result = $conn->query($sql);
                    if($result->num_rows > 0)
                    {
                        ob_start();
                        echo "<table id='table'>";
                        echo "<tr><th>S.No.</th><th>Employee Number</th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
                        $row = $result->fetch_assoc();
                        
                        echo "<tr><td>" . $serial_number . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                        $row['salary'] . "</td><td>" . $row['from_date'] . 
                        "</td><td>" . $row['to_date'] . "</td></tr>";
                        
                        echo "</table>";
                        
                        $data["pagedata"] = ob_get_contents();
                        ob_end_clean();

                        $data["totalrows"] = 1;
                        $data = json_encode($data);
                        echo $data;
                    }
                    else
                    {
                        $data['totalrows'] = 0;
                        $data['error'] = 'No record found!';
                        $data['pagedata'] = '';
                        $data = json_encode($data);
                        echo $data;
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
                        $sql .= " ORDER BY $orderby $order";
                    }

                    //echo json_encode($sql);
                    
                    $result = $conn->query($sql);
                    $data['totalrows'] = $result->num_rows;

                    //echo json_encode($result);

                    if($result->num_rows > 0)
                    {
                        $page = $_GET['page'] ? $_GET['page'] : 1;
                        $i = (($page - 1) * 10) + 1;
                        if(isset($serial_number) && $serial_number_operator == '>')
                        {
                            $start = $serial_number;
                            $i = $start + 1;
                            if($data['totalrows'] > $start)
                            {
                                $data['totalrows'] = $data['totalrows'] - $start;
                            }
                        }
                        else if(isset($serial_number) && $serial_number_operator == '<')
                        {
                            $limit = $serial_number;
                            $start = $i - 1;
                            if($data['totalrows'] > $limit)
                            {
                                $data['totalrows'] = $limit;
                            }
                        }
                        else
                        {
                            $start = $i - 1;
                        }

                        $sql .= " LIMIT $start, 10";

                        $result = $conn->query($sql);

                        if($result->num_rows > 0)
                        {
                            ob_start();
                            echo "<table id='table'>";
                            echo "<tr><th>S.No.</th><th>Employee Number</th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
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
                            echo "</table>";
                            $data["pagedata"] = ob_get_contents();
                            ob_end_clean();
                        }

                        $jsonData = json_encode($data);
                        echo $jsonData;
                    }
                    else
                    {
                        $data['totalrows'] = 0;
                        $data['error'] = 'No record found!';
                        $data['pagedata'] = '';
                        $data = json_encode($data);
                        echo $data;
                    }
                }
            }
        }
        else
        {
            $sql = "SELECT COUNT(*) AS totalrows FROM salaries";
            $result = $conn->query($sql);

            if($result->num_rows > 0)
            {
                $row = $result->fetch_assoc();
                $totalrows = $row['totalrows'];
                $data["totalrows"] = $totalrows;

                //$num_of_pages = ceil($row['NUM_ROWS'] / 10);
                //echo $num_of_pages; // 284405
            }

            $page = $_GET['page'] ? $_GET['page'] : 1;
            $i = (($page - 1) * 10) + 1;
            $start = $i - 1;
            $sql = "SELECT * FROM salaries LIMIT $start, 10";

            $result = $conn->query($sql);

            if($result->num_rows > 0)
            {
                ob_start();
                echo "<table id='table'>";
                echo "<tr><th>S.No.</th><th>Employee Number</th><th>Salary</th><th>From Date</th><th>To Date</th></tr>";
                while($row = $result->fetch_assoc())
                {
                    echo "<tr><td>" . $i . "</td><td>" . $row['emp_no'] . "</td><td>" . 
                    $row['salary'] . "</td><td>" . $row['from_date'] . 
                    "</td><td>" . $row['to_date'] . "</td></tr>";
                    $i++;
                }
                echo "</table>";
                $data["pagedata"] = ob_get_contents();
                ob_end_clean();
            }

            $jsonData = json_encode($data);
            echo $jsonData;
        }
    }
}
catch(Exception $e)
{
    $data['totalrows'] = 0;
    $data['pagedata'] = '';
    $data['error'] = "<p style='color:red;'>Database Connection Failed!</p>";
    $data = json_encode($data);
    echo $data;
}
?>
