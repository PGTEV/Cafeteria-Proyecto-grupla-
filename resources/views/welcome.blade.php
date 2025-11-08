<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Mi Cafetería</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: rgb(255, 255, 255);
            text-align: center;
        }
        .container {
            background-color: rgba(139, 69, 19, 0.9);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 90%;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #fff;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #f0f0f0;
        }
        .auth-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
        }
        .btn {
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            text-align: center;
            transition: all 0.3s ease;
            display: block;
        }
        .btn-primary {
            background-color: #D2691E;
            color: white;
            border: 2px solid #D2691E;
        }
        .btn-primary:hover {
            background-color: #A0522D;
            border-color: #A0522D;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-secondary:hover {
            background-color: white;
            color: #8B4513;
            transform: translateY(-2px);
        }
        .logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .user-info {
            margin-top: 2rem;
            padding: 1rem;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">☕</div>
        <h1>Bienvenido a Amyra chocolate</h1>
        <p>Disfruta del mejor café en un ambiente acogedor</p>
        
        <div class="auth-buttons">
            @auth
                <div class="user-info">
                    <p>Hola, <strong>{{ Auth::user()->name }}</strong>!</p>
                    <p>Ya estás autenticado en el sistema.</p>
                </div>
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                    Ir al Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="width: 100%;">
                        Cerrar Sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Iniciar Sesión
                </a>
                <a href="{{ route('register') }}" class="btn btn-secondary">
                    Crear Cuenta
                </a>
            @endauth
        </div>
    </div>
</body>
</html>