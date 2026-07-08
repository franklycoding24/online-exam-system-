document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("sidebar");

    const button = document.getElementById("menu-toggle");

    button.addEventListener("click", function () {

        sidebar.classList.toggle("collapsed");

    });

});