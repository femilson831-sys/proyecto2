
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Confirmar acceso | NANOS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            width: min(360px, 90%);
            box-shadow: 0 8px 24px #0001;
        }
        input, button {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-top: 12px;
        }
        button {
            background: #111827;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
        .error { color: #b91c1c; }
    </style>
</head>
<body>
    <main class="card">
        <h2>Seguridad NANOS</h2>
        <p>Confirma tu contraseña para ingresar al panel.</p>

        <form method="POST"
              action="{{ route('seguridad.verificar') }}">
            @csrf

            <input type="hidden"
                   name="panel"
                   value="{{ $panel }}">

            <label for="password">Contraseña</label>

            <input type="password"
                   id="password"
                   name="password"
                   required
                   autofocus
                   autocomplete="current-password">

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">
                Confirmar acceso
            </button>
        </form>
    </main>
</body>
</html>
