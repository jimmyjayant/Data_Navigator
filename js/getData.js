/* 
This function getData() is used to fetch data from the salaries table from mysql database 'employees' in the form of a table having 10 rows atmost. It accepts three arguments, isSearchActive, pageNumber, and SearchData. If not provided, then the default values of those arguments is accepted. It uses AJAX to send request to php script via GET method. 
*/

export function getData(isSearchActive = 0, pageNumber = 1, SearchData = "")
{
    var xhttp = new XMLHttpRequest();

    // Get element with id='page_limit'
    var page_limit_div = document.getElementById("page_limit");
    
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
    "./pagination.php?isSearchActive=" + isSearchActive + 
    "&page=" + pageNumber + 
    "&SearchData=" + SearchData, 
    true);
    xhttp.send();
}
