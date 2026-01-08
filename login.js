console.log("Login JS loaded");
const loginForm = document.getElementById("loginForm");
const errorMsg = document.getElementById("errorMsg");

loginForm.addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(loginForm);

    fetch("php/login.php", {
        method: "POST",
        credentials: 'same-origin',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log("Login response:", data);
        if (data.success) {
            // Redirect based on role
            if (data.role === 'admin') {
                window.location.href = "main.html"; // Admin panel
            } else {
                window.location.href = "home.html"; // Regular user home
            }
        } else {
            errorMsg.textContent = data.message || "Login failed";
            errorMsg.style.display = "block";
        }
    })
    .catch(err => {
        console.error("Login error:", err);
        errorMsg.textContent = "Connection error";
        errorMsg.style.display = "block";
    });
});
