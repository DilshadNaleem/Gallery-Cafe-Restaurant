function validateRegisterForm() {
    var isValid = true;
    var fname = document.getElementById("firstname").value.trim();
    var lname = document.getElementById("lastname").value.trim();
    var gender = document.getElementById("gender").value;
    var date = document.getElementById("date").value;
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value.trim();
    var repassword = document.getElementById("repassword").value.trim();
    var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    // Clear previous error messages
    clearValidationMessages();

    if (fname === "") {
        displayValidationMessage("firstname-error", "First Name is required");
        isValid = false;
    }

    if (lname === "") {
        displayValidationMessage("lastname-error", "Last Name is required");
        isValid = false;
    }

    if (gender === "") {
        displayValidationMessage("gender-error", "Gender is required");
        isValid = false;
    }

    if (date === "") {
        displayValidationMessage("date-error", "Date of Birth is required");
        isValid = false;
    }

    if (!emailRegex.test(email)) {
        displayValidationMessage("email-error", "Please enter a valid email address");
        isValid = false;
    }

    if (password === "") {
        displayValidationMessage("password-error", "Password is required");
        isValid = false;
    } else if (password.length < 6) {
        displayValidationMessage("password-error", "Password must have at least 6 characters");
        isValid = false;
    }

    if (repassword === "") {
        displayValidationMessage("repassword-error", "Please re-enter your password");
        isValid = false;
    } else if (password !== repassword) {
        displayValidationMessage("repassword-error", "Passwords do not match");
        isValid = false;
    }

    if (isValid) {
        alert("Registration Successful! Thank you for staying with us.");
    }

    return isValid;
}

function clearValidationMessages() {
    var errorMessages = document.getElementsByClassName("error-message");
    for (var i = 0; i < errorMessages.length; i++) {
        errorMessages[i].innerText = "";
    }
}

function displayValidationMessage(elementId, message) {
    document.getElementById(elementId).innerText = message;
}

function validateLoginForm() {
    clearValidationMessages();

    var username = document.getElementById("login").value.trim();
    var password = document.getElementById("password").value.trim();

    var isValid = true;

    if (username === "") {
        displayValidationMessage("username-error", "Please enter your email for username");
        isValid = false;
    }

    if (password === "") {
        displayValidationMessage("password-error", "Please enter your password");
        isValid = false;
    }

    return isValid;
}
