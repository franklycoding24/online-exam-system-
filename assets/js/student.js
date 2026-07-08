document.addEventListener(
"DOMContentLoaded",
function(){



const toggle =
document.getElementById(
"studentSidebarToggle"
);



const sidebar =
document.getElementById(
"studentSidebar"
);



if(toggle){


toggle.addEventListener(
"click",
function(){


sidebar.classList.toggle(
"active"
);


});


}



});