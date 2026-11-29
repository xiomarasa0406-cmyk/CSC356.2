// Check if the employee entered their login information
function validateLogin() {

    let userid = document.getElementById("userid").value;
    let password = document.getElementById("password").value;

    // Check for empty inputs
    if (userid.trim() === "" || password.trim() === "") {
        alert("Please enter your employee ID and password.");
        return false;
    }

    // Allow the form to submit
    return true;
}