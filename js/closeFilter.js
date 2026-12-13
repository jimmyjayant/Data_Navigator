/* The function closefilter() attached with the close button in Search Box is used to hide the Search Box and shows the Search button. */
function closefilter()
{
    let searchDiv = document.getElementById("filter");
    searchDiv.style.display = "none";
    document.getElementById("search_section").style.display = "block";
}
