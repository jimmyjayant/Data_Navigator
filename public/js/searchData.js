// Import functions from other js scripts
import { getData } from "../js/getData.js";
import { closefilter } from "../js/closeFilter.js";


// Get the element with id='SearchDataBtn'
var SearchDataBtn = document.getElementById("SearchDataBtn");

/* This function searchData() is attached with the 'Search Data' button in Search Box. It gets parameters value, sanitize them, validate them, and put those values in a query string variable named SearchData and provide it as an argument to getData(). */
function searchData()
{
    // Display preloader 
    preloader.style.display = "block";

    // page.value is set to 1 if it is not 1.
    page.value = 1;

    // error variable is initialized to 0.
    var error = 0;

    /* SearchData variable corresponds to the values of given parameters in Search box that is, Search, Sort & Filter div element. Empty String by default. */
    // SearchData variable is set to empty string.
    var SearchData = "";

    /* Input type number element serial_number value is trimmed and assigned to serialNumber. */
    let serialNumber = document.getElementById("serial_number").value.trim();

    if(serialNumber != "")
    {
        /* If serialNumber is not empty string, then if its value is less than 1 or greater than 2844047(total records in salaries table), there is an error and an alert message is shown to the user in web browser and exits the function. */
        if(Math.floor(Number(serialNumber)) < 1 || Math.floor(Number(serialNumber)) > 2844047)
        {
            error = 1;
            alert('Serial Number must be between 1 and 2844047!');
            return;
        }
    }

    /* Input type number element's value employee_number is trimmed and assigned to employeeNumber. */
    let employeeNumber = document.getElementById("employee_number").value.trim();

    if(employeeNumber != "")
    {
        /* If employeeNumber is not empty string, then if its value is less than 10000 or greater than 499999(maximum value of emp_no in salaries table), there is an error and an alert message is shown to the user in web browser and exits the function. */
        if(Math.floor(Number(employeeNumber)) < 10000 || Math.floor(Number(employeeNumber)) > 499999)
        {
            error = 1;
            alert("Employee Number must be between 10000 and 499999!");
            return;
        }
    }

    /* Input type number element's value salary is trimmed and assigned to salary. */
    let salary = document.getElementById("salary").value.trim();
    if(salary != "")
    {
        /* If salary is not empty string, then if its value is less than 10000 or greater than 99999(maximum value of salary in salaries table), there is an error and an alert message is shown to the user in web browser and exits the function. */
        if(Math.floor(Number(salary)) < 10000 || Math.floor(Number(salary)) > 99999)
        {
            error = 1;
            alert("Salary must be between 10000 and 99999!");
            return;
        }
    }

    // Input type date element's value is trimmed and assigned to from_date.
    let from_date = document.getElementById("from_date").value.trim();

    // Input type date element's value is trimmed and assigned to to_date.
    let to_date = document.getElementById("to_date").value.trim();

    // Select element value is assigned to serial_number_operator 
    let serial_number_operator = document.getElementById("serial_num_op").value;
    //console.log(serial_number_operator);

    // Select element value is assigned to employee_number_operator
    let employee_number_operator = document.getElementById("emp_num_op").value;
    //console.log(employee_number_operator);

    // Select element value is assigned to salary_operator
    let salary_operator = document.getElementById("sal_op").value;
    //console.log(salary_operator);

    // Select element value is assigned to fromdate_operator
    let fromdate_operator = document.getElementById("fromdate_op").value;
    //console.log(fromdate_operator);

    // Select element value is assigned to todate_operator
    let todate_operator = document.getElementById("todate_op").value;
    //console.log(todate_operator);

    // Input type radio element's value is assigned to order
    let order = document.querySelector('input[name="order"]:checked').value;
    //console.log(order);

    // Select element value is assigned to orderby
    let orderby = document.getElementById("order_by").value;
    //console.log(orderby);

    // If error is not found, then
    if(error == 0)
    {
        if(serialNumber != '' && serial_number_operator == 'equal')
        {
            /* If serial_number_operator is 'equal', and serialNumber is not an empty string. Then only one record has to be retrieved from the salaries table. And SearchData will contain only two of these. */

            /* Although, there is no 'serial number' field exists in salaries table. When these two elements' values are set, then the corresponding single record is fetched from salaries table regardless of whether the order was ascending or descending. */
            SearchData += "serial_number_operator=" + serial_number_operator + 
            "&sno=" + Math.floor(Number(serialNumber));
            //console.log(SearchData);

            // Encode the SearchData using encodeURIComponent() because SearchData has to traverse between Vanilla JS and PHP
            SearchData = encodeURIComponent(SearchData);
            // isSearchActive is set to 1, pageNumber is set to 1, and SearchData is provided as arguments to getData().
            getData(1,1,SearchData);
            // function is exited
            return;
        }
        else if(serialNumber != '')
        {
            /* If serialNumber is not an empty string, and if serial_number_operator is either < or >, then append them to SearchData string. */
            SearchData += "serial_number_operator=" + serial_number_operator + 
            "&sno=" + Math.floor(Number(serialNumber));
        }

        if(employeeNumber != '')
        {
            /* If employeeNumber is not an empty string, then append it and its employee_number_operator to SearchData string. */
            SearchData += "&employee_number_operator=" + employee_number_operator + 
            "&eno=" + Math.floor(Number(employeeNumber));
        }

        if(salary != '')
        {
            /* If salary is not an empty string, then append it and its salary_operator to SearchData string. */
            SearchData += "&salary_operator=" + salary_operator + 
            "&sal=" + Math.floor(Number(salary));
        }

        if(from_date != '')
        {
            /* If from_date is not an empty string, then append it and its fromdate_operator to SearchData string. */
            SearchData += "&fromdate_operator=" + fromdate_operator + 
            "&fromdate=" + from_date;
        }

        if(to_date != '')
        {
            /* If to_date is not an empty string, then append it and its todate_operator to SearchData string. */
            SearchData += "&todate_operator=" + todate_operator + 
            "&todate=" + to_date;
        }

        /* Append order and orderby variables's values to SearchData string. */
        SearchData += "&order=" + order + "&orderby=" + orderby;

        /* DefaultSearchData variable value is equal to order and orderby variables values. It is used to check if no parameters are being set besides order and orderby variables which already have values set by default. */
        var DefaultSearchData = "&order=" + order + "&orderby=" + orderby;

        // If SearchData is equal to DefaultSearchData, then alert the user and exits the function. 
        if(SearchData == DefaultSearchData)
        {
            SearchData = "";
            alert('Please provide search data!');
            return;
        }

        // Encode the SearchData using encodeURIComponent() function.
        SearchData = encodeURIComponent(SearchData);
        console.log(SearchData);

        // Invoke the getData() function and provide arguments to it.
        getData(1,1,SearchData);

        // Set isSearchActive variable to 1.
        isSearchActive = 1;
    }
}

window.addEventListener("DOMContentLoaded", function() {
    SearchDataBtn.addEventListener("click", function() {
        searchData();
        closefilter();
    });
});
