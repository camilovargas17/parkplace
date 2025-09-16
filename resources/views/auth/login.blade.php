<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ParkPlace</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-logo">P</div>
        <h1>ParkPlace</h1>
        <p>Sistema de gestión de parqueadero</p>

        {{-- Mensajes de error globales --}}
        @if ($errors->any())
            <div class="alert alert-danger" style="color: red; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input 
                type="email" 
                name="email" 
                placeholder="Correo electrónico" 
                value="{{ old('email') }}" 
                required 
                autofocus
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Contraseña" 
                required
            >

            <button type="submit">Ingresar</button>
        </form>

        <div class="login-footer">
            © {{ date('Y') }} ParkPlace. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>
