document.addEventListener("DOMContentLoaded", function() {
    var dropdown = document.getElementsByClassName("dropdown-btn");
    
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            // I-toggle ang sunod nga element (ang <ul> sub-menu)
            var subMenu = this.nextElementSibling;
            if (subMenu.style.display === "block") {
                subMenu.style.display = "none";
            } else {
                subMenu.style.display = "block";
            }
        });
    }
});