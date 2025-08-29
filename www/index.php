<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/styles_login.css">

</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Please sign in to your account</p>
        </div>

        <form id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="" required>
                <button type="button" class="password-toggle" onclick="togglePassword()">Show</button>
            </div>

            <div class="form-options">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
                <a href="#" class="forgot-password">Forgot password?</a>
            </div>

            <button type="submit" class="login-button" id="loginBtn">
                Sign In
            </button>
        </form>

        <div class="divider">
            <span>or continue with</span>
        </div>

        <div class="social-login">
            <button class="social-button" onclick="socialLogin('google')">
                <span>🌐</span> Google
            </button>
            <button class="social-button" onclick="socialLogin('github')">
                <span>⚡</span> GitHub
            </button>
        </div>

        <div class="signup-link">
            Don't have an account? <a href="#">Sign up here</a>
        </div>
    </div>
  <!-- <scritp src="./Js/Animate.js" ></scritp> -->
    <script>
document.getElementById("loginForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    const response = await fetch("./login.php", {
        method: "POST",
        body: formData
    });

    const result = await response.json();
    if (result.success) {
        alert("✅ " + result.message);
        // Redirigir según rol
        if (result.rol === "admin") {
            window.location.href = "admin_dashboard.php";
        } else {
            window.location.href = "user_dashboard.php";
        }
    } else {
        alert("❌ " + result.message);
    }
});
</script>

</body>
</html>
