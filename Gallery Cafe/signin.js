document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('container');
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');

    signUpButton.addEventListener('click', () => {
        container.classList.add('right-panel-active');
    });

    signInButton.addEventListener('click', () => {
        container.classList.remove('right-panel-active');
    });
});

function validateRegisterForm() {
    var fname = document.getElementById("firstname").value;
    var lname = document.getElementById("lastname").value;
    var gender = document.getElementById("gender").value;
    var date = document.getElementById("date").value;
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;
    var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    

    var isValid = true;

    // Email validation
    if (!emailRegex.test(email)) {
        alert("Please Enter a Valid Email Address");
        isValid = false;
    }

    // Password validation
    if (password.trim() === "") {
        document.getElementById('passwordError').innerText = "Password is required";
        isValid = false;
    } else if (password.length < 6) {
        document.getElementById('passwordError').innerText = "Password must have at least 6 characters";
        isValid = false;
    } else {
        document.getElementById('passwordError').innerText = "";
    }

    if (isValid) {
        alert("Registration Successful! Thank you for staying with us.");
    }

    return isValid;
}

function validateLoginForm() {
    clearValidationMessage("username");
    clearValidationMessage("password");

    var username = document.getElementById("login").value;
    var password = document.getElementById("password").value;
    var isValid = true;

    if (username.trim() === "") {
        displayValidationMessage("username", "Please Enter your Email for Username");
        isValid = false;
    }

    if (password.trim() === "") {
        displayValidationMessage("password", "Please enter your Password.");
        isValid = false;
    }

    return isValid;
}

function displayValidationMessage(id, message) {
    document.getElementById(id + 'Error').innerText = message;
}

function clearValidationMessage(id) {
    document.getElementById(id + 'Error').innerText = "";
}
