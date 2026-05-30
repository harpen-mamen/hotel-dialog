const loginForm = document.getElementById("loginForm");
const formMessage = document.getElementById("formMessage");
const lostPasswordLink = document.getElementById("lostPasswordLink");

if (loginForm) {
    loginForm.addEventListener("submit", (event) => {
        event.preventDefault();

        const formData = new FormData(loginForm);
        const username = String(formData.get("username") || "").trim();
        const password = String(formData.get("password") || "").trim();

        formMessage.className = "form-message";

        if (!username || !password) {
            formMessage.textContent = "Please enter your username and password.";
            formMessage.classList.add("is-error");
            return;
        }

        formMessage.textContent = "Login demo submitted.";
        formMessage.classList.add("is-success");
    });
}

if (lostPasswordLink) {
    lostPasswordLink.addEventListener("click", (event) => {
        event.preventDefault();
        formMessage.className = "form-message";
        formMessage.textContent = "Redirect this link to your password recovery page.";
    });
}
