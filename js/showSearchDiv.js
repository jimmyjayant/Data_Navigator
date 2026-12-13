/* 
The function showSearchdiv() attached with the Search button below the header of website is used to show the Search Box which is hidden by default. It shows the Search Box and hides the Search button. 
*/
function showSearchdiv()
{
    let searchDiv = document.getElementById("filter");
    searchDiv.style.display = "block";
    document.getElementById("search_section").style.display = "none";
}
