<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tareas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #121212;
            margin: 0;
            padding: 0;
        }

        h2 {
            color: #ffffff;
            text-align: center;
            margin-bottom: 8px;
            font-size: 26px;
            text-shadow: 0 0 8px rgba(0, 173, 181, 0.7);
        }

        p {
            text-align: center;
            color: #b0b0b0;
            font-size: 15px;
            margin-bottom: 20px;
        }

        form {
            max-width: 420px;
            margin: 0 auto;
            background: #1e1e1e;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        form label {
            font-size: 14px;
            color: #e0e0e0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        form input {
            padding: 12px;
            border: 1px solid #333;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            color: #f5f5f5;
            background: #2a2a2a;
        }

        form button {
            background: #00adb5;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 0 8px #00fff7, 0 0 16px #00adb5;
        }

        ul {
            max-width: 420px;
            margin: 20px auto;
            padding: 0;
            list-style: none;
        }

        ul li {
            background: #1e1e1e;
            color: #fff;
            margin: 8px 0;
            padding: 12px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
        }

        ul li form {
            margin: 0;
            padding: 0;
            display: inline;
        }

        .delete-btn {
            background: #ff4b5c;
            border: none;
            padding: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            color: #fff;
            box-shadow: 0 0 8px #ff4b5c;
        }

        .delete-btn:hover {
            background: #ff1e3c;
        }
    </style>
</head>

<body>
    <h2>Lista de Tareas</h2>
    <form method="POST" action="{{ route('lista.agregar') }}">
        @csrf
        <input type="text" name="tarea" placeholder="Nueva tarea..." autocomplete="off" required>
        <button type="submit">Agregar</button>
    </form>
    <ul>
        @forelse($tareas as $i => $tarea)
            <li>
                <span>{{ $tarea }}</span>
                <form method="POST" action="{{ route('lista.eliminar') }}" style="margin:0;">
                    @csrf
                    <input type="hidden" name="indice" value="{{ $i }}">
                    <button type="submit" class="btn-eliminar" title="Eliminar">&#10005;</button>
                </form>
            </li>
        @empty
            <div class="empty">No hay tareas aún.</div>
        @endforelse
        
    </ul>
</body>

</html>
