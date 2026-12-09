<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - The Village</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
        }

        .auth-page {
            position: relative;
            display: grid;
            min-height: 100vh;
            place-items: center;
            overflow: hidden;
            padding: 32px 18px;
            background: #e94e0b;
        }

        .auth-page::before {
            position: absolute;
            top: 50%;
            left: 50%;
            width: min(90vw, 900px);
            aspect-ratio: 1;
            border: 18px solid rgba(255, 195, 151, 0.48);
            border-radius: 50%;
            content: "";
            transform: translate(-50%, -50%);
        }

        .auth-page::after {
            position: absolute;
            top: 50%;
            left: 50%;
            color: rgba(255, 195, 151, 0.25);
            content: "THE VILLAGE";
            font-size: clamp(56px, 13vw, 170px);
            font-weight: 800;
            white-space: nowrap;
            transform: translate(-50%, -50%);
        }

        .auth-card {
            position: relative;
            z-index: 1;
            width: min(100%, 420px);
            padding: 38px;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 18px 55px rgba(74, 24, 0, 0.16);
        }

        .brand {
            display: grid;
            width: 104px;
            height: 62px;
            margin: 0 auto 22px;
            place-items: center;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #e94e0b;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
            text-align: center;
        }

        .brand small {
            display: block;
            font-size: 7px;
            letter-spacing: 1px;
        }

        h1 {
            margin: 0 0 8px;
            color: #e94e0b;
            font-size: 22px;
            text-align: center;
        }

        .intro {
            margin: 0 auto 27px;
            color: #bd7657;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 13px;
            font-weight: 600;
        }

        input {
            width: 100%;
            min-height: 46px;
            padding: 0 14px;
            border: 1px solid #e8e8e8;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
        }

        input:focus {
            border-color: #e94e0b;
            box-shadow: 0 0 0 3px rgba(233, 78, 11, 0.1);
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 58px;
        }

        .show-password {
            position: absolute;
            top: 50%;
            right: 13px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #e94e0b;
            cursor: pointer;
            font-size: 12px;
            transform: translateY(-50%);
        }

        .forgot {
            margin: -5px 0 18px;
            color: #e94e0b;
            font-size: 11px;
            text-align: right;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            border: 0;
            border-radius: 25px;
            background: #e94e0b;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
        }

        .submit-button:hover {
            background: #cf4105;
        }

        .switch-page {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 22px;
            color: #888;
            font-size: 12px;
        }

        .switch-page a {
            color: #e94e0b;
            font-weight: 700;
            text-decoration: none;
        }

        .error {
            margin-top: 6px;
            color: #c62828;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 30px 24px;
            }
        }
    </style>
</head>
<body>
    <main class="auth-page">
        <section class="auth-card">
            <div class="brand">
                <span><small>THE</small>VILLAGE</span>
            </div>

            @yield('content')
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);

                if (!input) {
                    return;
                }

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.textContent = isPassword ? 'Tutup' : 'Lihat';
            });
        });
    </script>
</body>
</html>