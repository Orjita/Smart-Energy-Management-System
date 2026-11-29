document.addEventListener("DOMContentLoaded", function() {

    const getStarted = document.querySelector(".header-buttons a:last-child");

    getStarted.addEventListener("click", function() {
        alert("Welcome to Voltora Smart Energy System!");
    });

    const exploreButton = document.querySelector(".hero-content a:first-of-type");

    exploreButton.addEventListener("click", function() {
        document.getElementById("dashboard").scrollIntoView({
            behavior: "smooth"
        });
    });

    const learnButton = document.querySelector(".hero-content a:last-of-type");

    learnButton.addEventListener("click", function() {
        document.getElementById("features").scrollIntoView({
            behavior: "smooth"
        });
    });

});