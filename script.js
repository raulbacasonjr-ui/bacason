document.getElementById("assessmentForm").addEventListener("submit", function (e) {

    let name = document.getElementById("name").value;

    if (name.length < 3) {
        alert("Name must be at least 3 characters!");
        e.preventDefault();
    }

    let numbers = document.querySelectorAll("input[type=number]");
    for (let input of numbers) {
        if (input.value < 1 || input.value > 5) {
            alert("Ratings must be between 1 and 5.");
            e.preventDefault();
        }
    }
});