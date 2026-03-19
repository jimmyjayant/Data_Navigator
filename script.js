// Get element with id='preloader'
var preloader = document.getElementById("preloader");

// Get element with id='page'
var page = document.getElementById("page");

// Get element with id='max'
var max = document.getElementById("max");

// Get element with id='total_records'
var total_records = document.getElementById("total_records");

// Get element with id='page_limit'
var page_limit_div = document.getElementById("page_limit");

// Get element with id='pagination'
var pagination_div = document.getElementById("pagination");

/* isSearchActive is 0 by default. Search Box is hidden by default. When, SearchData is sent to backend php script by clicking on the Search Data button in search box, then the isSearchActive is set to 1. */
var isSearchActive = 0;

/* SearchData variable corresponds to the values of given parameters in Search box that is, Search, Sort & Filter div element. Empty String by default. */
var SearchData = "";

// The below Event listener activates when the webpage loads.
window.addEventListener("load", function() {
    if(window.location.protocol == 'file:')
    {
        // If webpage (index.html) is opened directly, then an alert message appears in web browser.
        alert("Please run this project from a web server.");
    }
    else
    {
        // Else, getdata() function is being called with isSearchActive = 0, and page number = 1.
        getdata(0,1);
    }
});

/* The function left() is being called by clicking on the < button present before the number type input element in the div id='pagination' element. The left() function is used to view previous records of salaries table in form of a table with 10 rows atmost. Upon calling, the value in number type input element will be decremented by 1 everytime unless 1 is present. */
function left()
{
    // If number type input element (id='page') value is 1, then its value will not be decremented further.
    if(Number(page.value) != 1)
    {
        preloader.style.display = "block";
        // Decrement the value of number type input element by 1, and assign it to page.value
        page.value = Math.floor(Number(page.value)) - 1;
        // If Search happens through search box by clicking on the 'Search Data' button and SearchData != ""
        if(isSearchActive == 1)
        {
            //console.log(SearchData);
            getdata(1, page.value, SearchData);
        }
        else
        {
            // If no search happens, then page.value is provided as second argument to getdata() function.
            getdata(0, page.value);
        }
    }
}

/* The function right() is being called by clicking on the > button present after the number type input element in the div id='pagination' element. The right() function is used to view further records of salaries table in form of a table with 10 rows atmost. Upon calling, the value in number type input element will be incremented by 1 everytime unless it matches the value of max.innerHTML. */
function right()
{
    // If page.value is equal to max.innerHTML then it will not be incremented further.
    if(Number(page.value) != Number(max.innerHTML))
    {
        preloader.style.display = "block";
        // Increment the value of page.value by 1, and assign it to page.value 
        page.value = Math.floor(Number(page.value)) + 1;
        // If Search happens through search box by clicking on the 'Search Data' button and SearchData != ""
        if(isSearchActive == 1)
        {
            //console.log(SearchData);
            getdata(1, page.value, SearchData);
        }
        else
        {
            // If no search happens, then page.value is provided as second argument to getdata() function.
            getdata(0, page.value);
        }
    }
}

/* This change event listener is on number type input element with id='page' and it calls the getdata() function whenever a page number is entered manually in the input element. */
page.addEventListener("change", function() {
    // Display preloader 
    preloader.style.display = "block";

    if(Number(page.value) > Number(max.innerHTML))
    {
        // If entered value is greater than max.innerHTML, then it is set to max.innerHTML value
        page.value = Math.floor(Number(max.innerHTML));
        // An alert message is shown in web browser.
        alert('Page number cannot be more than ' + max.innerHTML);        
    }
    else if(Number(page.value) < 1)
    {
        // If entered value is less than 1, then it is set to 1
        page.value = 1;
        // An alert message is shown in web browser.
        alert('Page number cannot be less than 1');
    }
    else
    {
        // If the entered value is greater than or equal to 1 and less than or equal to max.innerHTML
        page.value = Math.floor(Number(page.value));
    }

    if(isSearchActive == 1)
    {
        // If search is active, then corresponding page.value and SearchData are provided as arguments to getdata() function.
        getdata(1, page.value, SearchData);
        console.log(SearchData);
    }
    else
    {
        // If search is inactive, then corresponding page.value is provided as argument to getdata() function. 
        getdata(0, page.value);
    }
});

/* This function getdata() is used to fetch data from the salaries table from mysql database 'employees' in the form of a table having 10 rows atmost. It accepts three arguments, isSearchActive, pageNumber, and SearchData. If not provided, then the default values of those arguments is accepted. It uses AJAX to send request to php script via GET method. */
function getdata(isSearchActive = 0, pageNumber = 1, SearchData = "")
{
    var xhttp = new XMLHttpRequest();
    /*
    if(Number(page.value) > Number(max.innerHTML))
    {
        // If provided pageNumber value is greater than max.innerHTML, then pageNumber value = max.innerHTML.
        pageNumber = Number(max.innerHTML);
    }
    else if(Number(page.value) < 1)
    {
        // If provided pageNumber value is less than 1, then pageNumber value = 1.
        pageNumber = 1;
    }
    else
    {
        // If provided pageNumber value is between 1 and max.innerHTML, then pageNumber = page.value.
        pageNumber = Math.floor(Number(page.value));
    }
    */
    xhttp.onload = function() {
        //console.log(this.responseText);
        var responseData = JSON.parse(this.responseText);
        if(responseData.status == 'success')
        {
            // hide preloader
            preloader.style.display = "none";
            // totalrows will be stored in total_records.innerHTML 
            total_records.innerHTML = "Total Records found:- " + responseData.totalrows;
            /* On success, the ceil value of totalrows/10 will be stored in max.innerHTML. */
            max.innerHTML = Math.ceil(Number(responseData.totalrows) / 10);
            // page_limit_div display = block if it is none. Because on error, it will be display none.
            page_limit_div.style.display = "block";
            // pagination div display = flex if it is none. Because on error, it will be display none.
            pagination.style.display = "flex";
            // pagedata will be shown in data div innerHTML.
            document.getElementById("table").innerHTML = responseData.pagedata;
        }
        else
        {
            // hide preloader
            preloader.style.display = "none";
            // 'No records found!' or 'Database Connection Failed!' error will be shown in data div innerHTML
            document.getElementById("table").innerHTML = responseData.error;
            // On error, total_records.innerHTML = ""
            total_records.innerHTML = "";
            // page_limit_div display = none on error
            page_limit_div.style.display = "none";
            // pagination display = none on error 
            pagination.style.display = "none";
        }
    }

    // Data is sent to pagination.php script via GET method through AJAX 
    xhttp.open("GET", 
    "pagination.php?isSearchActive=" + isSearchActive + 
    "&page=" + pageNumber + 
    "&SearchData=" + SearchData, 
    true);
    xhttp.send();
}

/* The function showSearchdiv() attached with the Search button below the header of website is used to show the Search Box which is hidden by default. It shows the Search Box and hides the Search button. */
function showSearchdiv()
{
    let searchDiv = document.getElementById("filter");
    searchDiv.style.display = "block";
    document.getElementById("search_section").style.display = "none";
}

/* The function closefilter() attached with the close button in Search Box is used to hide the Search Box and shows the Search button. */
function closefilter()
{
    let searchDiv = document.getElementById("filter");
    searchDiv.style.display = "none";
    document.getElementById("search_section").style.display = "block";
}

/* This function searchData() is attached with the 'Search Data' button in Search Box. It gets parameters value, sanitize them, validate them, and put those values in a query string variable named SearchData and provide it as an argument to getdata(). */
function searchData()
{
    // Display preloader 
    preloader.style.display = "block";

    // page.value is set to 1 if it is not 1.
    page.value = 1;

    // error variable is initialized to 0.
    var error = 0;

    // SearchData variable is set to empty string.
    SearchData = "";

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
            // isSearchActive is set to 1, pageNumber is set to 1, and SearchData is provided as arguments to getdata().
            getdata(1,1,SearchData);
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

        // Invoke the getdata() function and provide arguments to it.
        getdata(1,1,SearchData);

        // Set isSearchActive variable to 1.
        isSearchActive = 1;
    }
}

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
