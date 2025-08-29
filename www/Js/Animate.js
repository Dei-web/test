function togglePassword() {
  const passwordInput = document.getElementById("password");
  const toggleBtn = document.querySelector(".password-toggle");

  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    toggleBtn.textContent = "Hide";
  } else {
    passwordInput.type = "password";
    toggleBtn.textContent = "Show";
  }
}

function socialLogin(provider) {
  alert(
    `${provider.charAt(0).toUpperCase() + provider.slice(1)} login would be implemented here`,
  );
}

document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const loginBtn = document.getElementById("loginBtn");
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  // Add loading state
  loginBtn.textContent = "";
  loginBtn.classList.add("loading");

  // Simulate login process
  setTimeout(() => {
    loginBtn.classList.remove("loading");
    loginBtn.textContent = "Sign In";

    if (email && password) {
      alert("Login successful! (This is a demo)");
    } else {
      alert("Please fill in all fields");
    }
  }, 2000);
});

// Add floating label effect
document.querySelectorAll("input").forEach((input) => {
  input.addEventListener("focus", function () {
    this.parentElement.classList.add("focused");
  });

  input.addEventListener("blur", function () {
    if (!this.value) {
      this.parentElement.classList.remove("focused");
    }
  });
});
