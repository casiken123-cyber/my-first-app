<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StefaShop - Gateway Portal</title>
    <style>
        * { box-sizing: border-box; }

        body {
            background-color: #f0fdf4;
            font-family: system-ui, -apple-system, sans-serif;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Centered single-column login card */
        .gateway-container {
            background: white;
            width: 100%;
            max-width: 420px;
            border-radius: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.08), 0 8px 16px -8px rgba(15, 23, 42, 0.04);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Logo, centered and constrained */
        .logo-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            max-height: 48px;
            margin-bottom: 8px;
        }
        .logo-wrap img,
        .logo-wrap svg {
            max-height: 48px;
            max-width: 100%;
            object-fit: contain;
        }
        .brand {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-align: center;
        }
        .brand-green { color: #10b981; }

        .tagline {
            color: #64748b;
            font-size: 14px;
            text-align: center;
            margin: 8px 0 32px;
            line-height: 1.5;
        }

        /* Tabs */
        .toggle-tabs {
            display: flex;
            background: #f1f5f9;
            padding: 6px;
            border-radius: 12px;
            margin-bottom: 28px;
            width: 100%;
        }
        .tab-btn {
            flex: 1;
            background: none;
            border: none;
            padding: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .tab-btn.active {
            background: white;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .auth-form {
            display: none;
            flex-direction: column;
            width: 100%;
        }
        .auth-form.active { display: flex; }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 18px;
        }
        label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }
        input {
            padding: 13px 16px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            width: 100%;
        }
        input:focus {
            border-color: #10b981;
            background: white;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
        }

        .password-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .forgot-link {
            font-size: 12.5px;
            font-weight: 600;
            color: #10b981;
            text-decoration: none;
        }
        .forgot-link:hover { text-decoration: underline; }

        .submit-btn {
            background: #0f172a;
            color: white;
            width: 100%;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            letter-spacing: 0.02em;
        }
        .submit-btn:hover { background: #1e293b; }

        .guest-row {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
        .guest-row a {
            color: #10b981;
            font-weight: 600;
            text-decoration: none;
        }
        .guest-row a:hover { text-decoration: underline; }

        @media (max-width: 480px) {
            .gateway-container { padding: 36px 24px; border-radius: 20px; }
        }
    </style>
</head>
<body>

    <div class="gateway-container">

        <!-- Centered, proportionally constrained logo -->
        <div class="logo-wrap">
            <div class="brand">S<span class="brand-green">TEFA</span></div>
        </div>
        <p class="tagline">Sign in to browse sneaker lines, smart gear, and lifestyle inventory.</p>

        <!-- Tabs Menu -->
        <div class="toggle-tabs">
            <button class="tab-btn active" onclick="switchForm('login-form', this)">Log In</button>
            <button class="tab-btn" onclick="switchForm('register-form', this)">Sign Up</button>
        </div>

        <!-- Login Form Module -->
        <form id="login-form" class="auth-form active">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" placeholder="stefan@example.com" required>
            </div>
            <div class="form-group">
                <div class="password-row">
                    <label>Password</label>
                    <a href="/forgot-password" class="forgot-link">Forgot password?</a>
                </div>
                <input type="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="submit-btn">Log In</button>
        </form>

        <!-- Registration Form Module -->
        <form id="register-form" class="auth-form">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" placeholder="Stefan Dev" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" placeholder="stefan@example.com" required>
            </div>
            <div class="form-group">
                <label>Choose Password</label>
                <input type="password" placeholder="Minimum 8 characters" required>
            </div>
            <button type="submit" class="submit-btn" style="background: #10b981;">Complete Registration</button>
        </form>

        <div class="guest-row">
            Just looking? <a href="/shop">Browse as guest →</a>
        </div>

    </div>

    <!-- Dynamic State Transition Script -->
    <script>
        function switchForm(formId, button) {
            document.querySelectorAll('.auth-form').forEach(form => form.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(tab => tab.classList.remove('active'));
            document.getElementById(formId).classList.add('active');
            button.classList.add('active');
        }

        // Intercept forms to update state on successful entry
        document.querySelectorAll('.auth-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                // Save user state to memory
                localStorage.setItem('user_authenticated', 'true');

                // Take the user straight to the marketplace, no interstitial alert
                window.location.href = '/shop';
            });
        });
    </script>

</body>
</html>