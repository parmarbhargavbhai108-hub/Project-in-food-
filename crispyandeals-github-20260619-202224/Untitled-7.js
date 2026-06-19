document.addEventListener("DOMContentLoaded", () => {

    const buttons = document.querySelectorAll(".order-btn");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            alert("Order Added Successfully!");
        });
    });

});