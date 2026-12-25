/* The function resetData() is attached with Reset data button in Search Box. It is used to reset the parameters' values to their default values. */
function resetData()
{
    // Set serialNumber = empty string
    let serialNumber = document.getElementById("serial_number");
    serialNumber.value = "";

    // Set employeeNumber = empty string
    let employeeNumber = document.getElementById("employee_number");
    employeeNumber.value = "";

    // Set salary = empty string
    let salary = document.getElementById("salary");
    salary.value = "";

    // Set from_date = empty string
    let from_date = document.getElementById("from_date");
    from_date.value = "";

    // Set to_date = empty string
    let to_date = document.getElementById("to_date");
    to_date.value = "";

    // Set serial_number_operator = equal
    let serial_number_operator = document.getElementById("serial_num_op");
    serial_number_operator.value = "equal";

    // Set employee_number_operator = equal
    let employee_number_operator = document.getElementById("emp_num_op");
    employee_number_operator.value = "equal";

    // Set salary_operator = equal
    let salary_operator = document.getElementById("sal_op");
    salary_operator.value = "equal";

    // Set fromdate_operator = equal
    let fromdate_operator = document.getElementById("fromdate_op");
    fromdate_operator.value = "equal";

    // Set todate_operator = equal
    let todate_operator = document.getElementById("todate_op");
    todate_operator.value = "equal";

    // Set order = ascending(Ascending Order checked) 
    let order = document.querySelectorAll('input[name="order"]')[0];
    order.checked = true;

    // Set orderby = employee number. That is, first value got selected.
    let orderby = document.getElementById("order_by");
    orderby.value = "employee number";
}
