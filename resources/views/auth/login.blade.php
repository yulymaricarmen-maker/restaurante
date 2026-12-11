<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión | Restaurante La Familia</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #171717, #292929);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.35);
        }

        .logo {
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #171717;
            color: #d4af37;
            border-radius: 50%;
            font-size: 27px;
            font-weight: bold;
            border: 3px solid #d4af37;
        }

        h1 {
            text-align: center;
            color: #222222;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333333;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #dddddd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #c49b25;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: #555555;
            font-size: 13px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #c49b25;
            color: #171717;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-login:hover {
            background: #d4af37;
        }

        .error {
            background: #fde8e8;
            color: #a12626;
            padding: 11px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #888888;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="login-container">

        <div class="logo">LF</div>

        <h1>LA FAMILIA</h1>
        <p class="subtitle">Sistema de gestión del restaurante</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Ingrese su correo"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required
                >
            </div>

            <div class="remember">
                <input type="checkbox" name="remember" id="remember" value="1">
                <label for="remember">Recordar mi sesión</label>
            </div>

            <button type="submit" class="btn-login">
                INICIAR SESIÓN
            </button>
        </form>

        <div class="footer">
            © {{ date('Y') }} Restaurante La Familia
            <br>Todos los derechos reservados
        </div>

    </div>

</body>
</html>
