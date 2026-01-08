console.log("Signup JS loaded");
const signupForm = document.getElementById("signupForm");
const errorMsg = document.getElementById("errorMsg");
const successMsg = document.getElementById("successMsg");

signupForm.addEventListener("submit", function(e) {
    e.preventDefault();
    
    // Hide previous messages
    errorMsg.style.display = "none";
    successMsg.style.display = "none";
    
    const formData = new FormData(signupForm);

    fetch("php/register.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log("Signup response:", data);
        if (data.success) {
            successMsg.textContent = "Account created successfully! Redirecting to login...";
            successMsg.style.display = "block";
            
            // Redirect to login page after 2 seconds
            setTimeout(() => {
                window.location.href = "index.html";
            }, 2000);
        } else {
            errorMsg.textContent = data.message || "Signup failed";
            errorMsg.style.display = "block";
        }
    })
    .catch(err => {
        console.error("Signup error:", err);
        errorMsg.textContent = "Connection error";
        errorMsg.style.display = "block";
    });
});
