// Import functions from other js scripts
import { getData } from "../js/getData.js";
import { closefilter } from "../js/closeFilter.js";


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

// Get the left button with id='leftBtn'
var leftBtn = document.getElementById("leftBtn");

// Get the right button with id='rightBtn'
var rightBtn = document.getElementById("rightBtn");

// Get the element with id='searchIconBtn'
var searchIconBtn = document.getElementById("searchIconBtn");

// Get the element with id='closebutton'
var closeBtn = document.getElementById("closebutton");


// The below Event listener activates when the webpage loads.
window.addEventListener("load", function() {
    if(window.location.protocol == 'file:')
    {
        // If webpage (index.html) is opened directly, then an alert message appears in web browser.
        alert("Please run this project from a web server.");
    }
    else
    {
        // Else, getData() function is being called with isSearchActive = 0, and page number = 1.
        getData(0,1);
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
            getData(1, page.value, SearchData);
        }
        else
        {
            // If no search happens, then page.value is provided as second argument to getData() function.
            getData(0, page.value);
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
            getData(1, page.value, SearchData);
        }
        else
        {
            // If no search happens, then page.value is provided as second argument to getData() function.
            getData(0, page.value);
        }
    }
}



window.addEventListener("DOMContentLoaded", function() {
    leftBtn.addEventListener("click", left);
    rightBtn.addEventListener("click", right);

    searchIconBtn.addEventListener("click", function() {
        let searchDiv = document.getElementById("searchbox");
        searchDiv.style.display = "block";
    });

    closeBtn.addEventListener("click", closefilter);
});




/* This change event listener is on number type input element with id='page' and it calls the getData() function whenever a page number is entered manually in the input element. */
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
        // If search is active, then corresponding page.value and SearchData are provided as arguments to getData() function.
        getData(1, page.value, SearchData);
        console.log(SearchData);
    }
    else
    {
        // If search is inactive, then corresponding page.value is provided as argument to getData() function. 
        getData(0, page.value);
    }
});
