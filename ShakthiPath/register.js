function registerUser() {
    const name = document.getElementById("name").value;
    const gender = document.getElementById("gender").value;
    const age = document.getElementById("age").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;
    const disability = document.getElementById("disability").value;

    if(password !== confirmPassword) {
        alert("Passwords do not match.");
        return;
    }

    // Fetch existing users
    let users = JSON.parse(localStorage.getItem("users")) || [];

    // Check for duplicates
    if(users.find(u => u.email === email)) {
        alert("Duplicate entry not accepted.");
        return;
    }

    // Add new user
    users.push({ name, gender, age, email, password, disability });
    localStorage.setItem("users", JSON.stringify(users));

    alert("Registration successful!");
    window.location.href = "index.html"; // Redirect to login page
}
