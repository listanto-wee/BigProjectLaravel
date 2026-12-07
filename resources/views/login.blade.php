
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - U-Sewa</title>

    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            box-sizing: border-box;
        }

        body {
            background-color: #f5f5f5;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        main {
            width: 100%;
            padding: 20px;
        }

        .login-container {
            width: 380px;
            max-width: 100%;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: auto;
        }

        .top-bar {
            height: 8px;
            background: #a3a3a3;
        }

        .login-content {
            padding: 25px;
        }

        h2 {
            margin: 0;
            font-size: 22px;
            color: #222;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
            margin: 8px 0 20px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #333;
            margin-top: 10px;
        }

        .input-group {
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
        }

        .input-group input:focus {
            outline: none;
            border-color: #5b94ff;
        }

        .forgot {
            text-align: right;
            font-size: 13px;
            margin-top: 5px;
        }

        .forgot a {
            color: #e53935;
            text-decoration: none;
        }

        .button-login {
            width: 100%;
            padding: 12px;
            background: #5b94ff;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 20px;
        }

        .button-login:hover {
            background: #255fd1;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 12px;
        }
    </style>
</head>

<body>
    <main>
        <section class="login-container">

            <div class="top-bar"></div>

            <div class="login-content">

                <h2>Masuk ke Akun</h2>
                <p class="subtitle">Silakan masukkan akun Anda</p>

                <!-- Form Login -->
                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    <div class="form-group">
                        <label>Email</label>

                        <div class="input-group">
                            <input
                                type="text"
                                name="email"
                                placeholder="Masukkan email Anda"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>

                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                required
                            >
                        </div>
                    </div>

                    <!-- Pesan error -->
                    @if ($errors->any())
                        <p class="error">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    <button class="button-login" type="submit">
                        Masuk
                    </button>

                </form>

            </div>
        </section>
    </main>
</body>
</html>
