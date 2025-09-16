{{-- resources/views/dashboard_operador.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operador</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard_operador.css') }}">
</head>
<body>

    <!-- Navbar -->
    <nav>
        <h1>Panel de Operador</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </nav>

    <!-- Contenido -->
    <div class="container">
        <h2>👋 Bienvenido Operador</h2>
        <p>Este es tu panel de control.</p>

        <div class="cards">
            <div class="card">
                <h3>📊 Reportes</h3>
                <p>Accede a reportes de tu gestión diaria.</p>
            </div>
            <div class="card">
                <h3>⚙️ Configuración</h3>
                <p>Gestiona las opciones de tu cuenta.</p>
            </div>
            <div class="card">
                <h3>📥 Tareas pendientes</h3>
                <p>Revisa y actualiza tus actividades.</p>
            </div>
        </div>
    </div>

</body>
</html>
