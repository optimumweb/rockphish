{{--
    Simulated Microsoft sign-in page for authorised phishing-awareness testing.

    This page mimics the Microsoft login UX so the test is realistic. When the
    form is submitted it POSTs to the application's own `phish.submitted` route,
    which records ONLY that the target was willing to submit credentials. The
    password the target types is never stored by the application: the server
    handler ignores the posted fields entirely (see PhishController::submitted).
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in to your account</title>
    <link rel="icon" href="https://www.microsoft.com/favicon.ico" type="image/x-icon">
    <style>
        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            font-family: "Segoe UI", "Segoe UI Web (West European)", -apple-system,
                BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            color: #1b1b1b;
            background: #fff;
        }
        .bg {
            position: fixed; inset: 0;
            background: url("https://aadcdn.msftauth.net/shared/1.0/content/images/backgrounds/2_bc3d32a696895f78c19df6c717586a5d.svg") no-repeat center center fixed;
            background-size: cover;
            background-color: #e8eef4;
            z-index: 0;
        }
        .wrap {
            position: relative; z-index: 1;
            min-height: 100%;
            display: flex; align-items: flex-start; justify-content: center;
            padding: 48px 16px;
        }
        .card {
            width: 440px; max-width: 100%;
            background: #fff;
            padding: 44px;
            box-shadow: 0 2px 6px rgba(0,0,0,.2);
        }
        @media (max-width: 480px) {
            .card { padding: 24px; box-shadow: none; }
            .bg { background-image: none; }
        }
        .logo { height: 24px; margin-bottom: 16px; }
        h1 { font-size: 24px; font-weight: 600; margin: 12px 0 0; }
        .subtitle { font-size: 15px; margin: 4px 0 0; }
        .back {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 15px; margin-bottom: 4px; color: #1b1b1b;
        }
        .back .pill {
            width: 28px; height: 28px; border-radius: 50%;
            background: #e6e6e6; display: inline-flex; align-items: center; justify-content: center;
            font-size: 13px; color: #666;
        }
        input[type=email], input[type=text], input[type=password] {
            width: 100%; border: none; border-bottom: 1px solid #666;
            padding: 6px 0 8px; font-size: 15px; margin-top: 20px;
            outline: none; background: transparent;
        }
        input:focus { border-bottom: 2px solid #0067b8; }
        .links { margin-top: 16px; font-size: 13px; }
        .links a { color: #0067b8; text-decoration: none; display: inline-block; }
        .links a:hover { text-decoration: underline; }
        .row { display: flex; justify-content: flex-end; margin-top: 24px; }
        button.primary {
            background: #0067b8; color: #fff; border: none;
            min-width: 108px; height: 32px; font-size: 15px; cursor: pointer;
        }
        button.primary:hover { background: #005da6; }
        .checkbox { margin-top: 16px; font-size: 13px; display: flex; align-items: center; gap: 8px; }
        .hidden { display: none; }
        .footer {
            position: fixed; bottom: 0; right: 0; z-index: 1;
            font-size: 12px; color: #666; padding: 10px 16px;
        }
        .footer a { color: #666; text-decoration: none; margin-left: 16px; }
    </style>
</head>
<body>
    <div class="bg"></div>

    <div class="wrap">
        <div class="card">
            <svg class="logo" viewBox="0 0 108 24" xmlns="http://www.w3.org/2000/svg" aria-label="Microsoft">
                <rect x="0" y="0" width="11" height="11" fill="#f25022"/>
                <rect x="12" y="0" width="11" height="11" fill="#7fba00"/>
                <rect x="0" y="12" width="11" height="11" fill="#00a4ef"/>
                <rect x="12" y="12" width="11" height="11" fill="#ffb900"/>
                <text x="30" y="17" font-family="Segoe UI, sans-serif" font-size="16" fill="#737373">Microsoft</text>
            </svg>

            <form method="POST" action="{{ $submitUrl }}" autocomplete="off" novalidate>
                @csrf

                {{-- Step 1: email / account --}}
                <div id="step-email">
                    <h1>Sign in</h1>
                    <input
                        type="email"
                        name="username"
                        id="username"
                        value="{{ $email->target }}"
                        placeholder="Email, phone, or Skype"
                        aria-label="Email, phone, or Skype"
                    />
                    <div class="links">
                        <a href="#" onclick="return false;">No account? Create one!</a><br>
                        <a href="#" onclick="return false;">Can&rsquo;t access your account?</a>
                    </div>
                    <div class="row">
                        <button type="button" class="primary" id="next-btn">Next</button>
                    </div>
                </div>

                {{-- Step 2: password --}}
                <div id="step-password" class="hidden">
                    <div class="back">
                        <span class="pill" id="back-btn" role="button" aria-label="Back">&larr;</span>
                        <span id="account-label">{{ $email->target }}</span>
                    </div>
                    <h1>Enter password</h1>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Password"
                        aria-label="Password"
                    />
                    <div class="links">
                        <a href="#" onclick="return false;">Forgot password?</a>
                    </div>
                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1"> Keep me signed in
                    </label>
                    <div class="row">
                        <button type="submit" class="primary" id="signin-btn">Sign in</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        <a href="#" onclick="return false;">Terms of use</a>
        <a href="#" onclick="return false;">Privacy &amp; cookies</a>
    </div>

    <script>
        (function () {
            var stepEmail = document.getElementById('step-email');
            var stepPassword = document.getElementById('step-password');
            var username = document.getElementById('username');
            var accountLabel = document.getElementById('account-label');
            var password = document.getElementById('password');

            function toPassword() {
                accountLabel.textContent = username.value || accountLabel.textContent;
                stepEmail.classList.add('hidden');
                stepPassword.classList.remove('hidden');
                password.focus();
            }
            function toEmail() {
                stepPassword.classList.add('hidden');
                stepEmail.classList.remove('hidden');
            }

            document.getElementById('next-btn').addEventListener('click', toPassword);
            document.getElementById('back-btn').addEventListener('click', toEmail);

            // Pressing Enter on the email field advances to the password step
            // rather than submitting the form prematurely.
            username.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); toPassword(); }
            });
        })();
    </script>
</body>
</html>
