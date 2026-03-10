var page = document.getElementById("page");
var max = document.getElementById("max");
var total_records = document.getElementById("total_records");
var page_limit_div = document.getElementById("page_limit");
var pagination_div = document.getElementById("pagination");
var isSearchActive = 0;
var SearchData = "";

window.addEventListener("load", function() {
    if(window.location.protocol == 'file:')
    {
        alert("Please run this project from a web server.");
    }
    else
    {
        getdata(0,1);
    }
});

function left()
{
    if(Number(page.value) != 1)
    {
        page.value = Number(page.value) - 1;
        if(isSearchActive == 1)
        {
            console.log(SearchData);
            getdata(1, page.value, SearchData);
        }
        else
        {
            getdata(0, page.value);
        }
    }
}

function right()
{
    if(Number(page.value) != Number(max.innerHTML))
    {
        page.value = Number(page.value) + 1;
        if(isSearchActive == 1)
        {
            console.log(SearchData);
            getdata(1, page.value, SearchData);
        }
        else
        {
            getdata(0, page.value);
        }
        //getdata(0, Number(page.value));
    }
}

page.addEventListener("change", function() {
    //console.log(page.value);
    if(isSearchActive == 1)
    {
        if(Number(page.value) > Number(max.innerHTML))
        {
            page.value = Number(max.innerHTML);
            alert('Page number cannot be more than ' + max.innerHTML);
        }
        getdata(1, page.value, SearchData);
    }
    else
    {
        if(Number(page.value) > Number(max.innerHTML))
        {
            page.value = Number(max.innerHTML);
            alert('Page number cannot be more than ' + max.innerHTML);
        }
        getdata(0, page.value);
    }
    //getdata(0, page.value, "");
});

function getdata(isSearchActive = 0, pageNumber = 1, SearchData = "")
{
    var xhttp = new XMLHttpRequest();
    
    if(Number(page.value) > Number(max.innerHTML))
    {
        pageNumber = Number(max.innerHTML);
    }
    else if(Number(page.value) < 1)
    {
        pageNumber = 1;
    }
    else
    {
        pageNumber = page.value;
    }

    xhttp.onload = function() {
        //console.log(this.responseText);
        var responseData = JSON.parse(this.responseText);
        if(responseData.totalrows && responseData.totalrows != '0')
        {
            max.innerHTML = Math.ceil(Number(responseData.totalrows) / 10);
            total_records.innerHTML = "Total Records found:- " + responseData.totalrows;
        }
        else
        {
            total_records.innerHTML = "";
            page_limit_div.style.display = "none";
            pagination.style.display = "none";
        }
        
        if(responseData.pagedata && responseData.pagedata != '')
        {
            document.getElementById("data").innerHTML = responseData.pagedata;
        }
        else if(responseData.error)
        {
            document.getElementById("data").innerHTML = responseData.error;
            document.getElementById("data").style.color = "red";
        }
    }
    xhttp.open("GET", 
    "pagination.php?isSearchActive=" + isSearchActive + 
    "&page=" + pageNumber + 
    "&SearchData=" + SearchData, 
    true);
    xhttp.send();
}

function showSearchdiv()
{
    let searchDiv = document.getElementById("filter");
    searchDiv.style.display = "block";
    document.getElementById("search_section").style.display = "none";
}

function closefilter()
{
    let searchDiv = document.getElementById("filter");
    searchDiv.style.display = "none";
    document.getElementById("search_section").style.display = "block";
}

function searchData()
{
    page.value = 1;
    var error = 0;
    SearchData = "";
    let serialNumber = document.getElementById("serial_number").value.trim();
    if(serialNumber != "")
    {
        if(Math.floor(Number(serialNumber)) < 1 || Math.floor(Number(serialNumber)) > 2844047)
        {
            error = 1;
            alert('Serial Number must be between 1 and 2844047!');
            return;
        }
    }

    let employeeNumber = document.getElementById("employee_number").value.trim();
    if(employeeNumber != "")
    {
        if(Math.floor(Number(employeeNumber)) < 10000 || Math.floor(Number(employeeNumber)) > 499999)
        {
            error = 1;
            alert("Employee Number must be between 10000 and 499999!");
            return;
        }
    }
    
    let salary = document.getElementById("salary").value.trim();
    if(salary != "")
    {
        if(Math.floor(Number(salary)) < 10000 || Math.floor(Number(salary)) > 99999)
        {
            error = 1;
            alert("Salary must be between 10000 and 99999!");
            return;
        }
    }

    let from_date = document.getElementById("from_date").value.trim();
    let to_date = document.getElementById("to_date").value.trim();

    let serial_number_operator = document.getElementById("serial_num_op").value;
    //console.log(serial_number_operator);
    let employee_number_operator = document.getElementById("emp_num_op").value;
    //console.log(employee_number_operator);
    let salary_operator = document.getElementById("sal_op").value;
    //console.log(salary_operator);
    let fromdate_operator = document.getElementById("fromdate_op").value;
    //console.log(fromdate_operator);
    let todate_operator = document.getElementById("todate_op").value;
    //console.log(todate_operator);
    let order = document.querySelector('input[name="order"]:checked').value;
    //console.log(order);
    let orderby = document.getElementById("order_by").value;
    //console.log(orderby);

    if(error == 0)
    {
        if(serialNumber != '' && serial_number_operator == 'equal')
        {
            SearchData += "serial_number_operator=" + serial_number_operator + 
            "&sno=" + serialNumber;
            console.log(SearchData);
            SearchData = encodeURIComponent(SearchData);
            getdata(1,1,SearchData);
            return;
        }
        else if(serialNumber != '')
        {
            SearchData += "serial_number_operator=" + serial_number_operator + 
            "&sno=" + serialNumber;
        }

        if(employeeNumber != '')
        {
            SearchData += "&employee_number_operator=" + employee_number_operator + 
            "&eno=" + employeeNumber;
        }

        if(salary != '')
        {
            SearchData += "&salary_operator=" + salary_operator + 
            "&sal=" + salary;
        }

        if(from_date != '')
        {
            SearchData += "&fromdate_operator=" + fromdate_operator + 
            "&fromdate=" + from_date;
        }

        if(to_date != '')
        {
            SearchData += "&todate_operator=" + todate_operator + 
            "&todate=" + to_date;
        }

        SearchData += "&order=" + order + "&orderby=" + orderby;
        var DefaultSearchData = "";
        DefaultSearchData = "&order=" + order + "&orderby=" + orderby;

        if(SearchData == DefaultSearchData)
        {
            SearchData = "";
            alert('Please provide search data!');
            return;
        }

        SearchData = encodeURIComponent(SearchData);
        console.log(SearchData);
        getdata(1,1,SearchData);
        isSearchActive = 1;
    }
}

function resetData()
{
    let serialNumber = document.getElementById("serial_number");
    serialNumber.value = "";

    let employeeNumber = document.getElementById("employee_number");
    employeeNumber.value = "";

    let salary = document.getElementById("salary");
    salary.value = "";

    let from_date = document.getElementById("from_date");
    from_date.value = "";

    let to_date = document.getElementById("to_date");
    to_date.value = "";

    let serial_number_operator = document.getElementById("serial_num_op");
    serial_number_operator.value = "equal";

    let employee_number_operator = document.getElementById("emp_num_op");
    employee_number_operator.value = "equal";

    let salary_operator = document.getElementById("sal_op");
    salary_operator.value = "equal";

    let fromdate_operator = document.getElementById("fromdate_op");
    fromdate_operator.value = "equal";

    let todate_operator = document.getElementById("todate_op");
    todate_operator.value = "equal";

    let order = document.querySelectorAll('input[name="order"]')[0];
    order.checked = true;

    let orderby = document.getElementById("order_by");
    orderby.value = "employee number";
}
