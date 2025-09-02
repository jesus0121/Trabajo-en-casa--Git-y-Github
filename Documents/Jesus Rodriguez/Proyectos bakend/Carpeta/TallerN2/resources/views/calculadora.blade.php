<?php
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Calculadora Simple</title>

    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        <?php
        echo "
                body {
                    font-family: Arial, sans-serif;
                    background: #111;
                    color: #fff;
                    text-align: center;
                    padding: 20px;
                }
        
                h2 {
                    color: #f1c40f;
                }
        
                .input-group {
                    margin: 10px auto;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #222;
                    border-radius: 8px;
                    padding: 8px 12px;
                    width: 250px;
                }
        
                .input-group i {
                    margin-right: 10px;
                    color: #f1c40f;
                    text-shadow: 0 0 8px #f1c40f;
                }
        
                input {
                    padding: 10px;
                    border: none;
                    outline: none;
                    width: 100%;
                    background: transparent;
                    color: #fff;
                    font-size: 16px;
                }
        
                button {
                    padding: 10px 15px;
                    margin: 8px;
                    border: none;
                    background: #f1c40f;
                    color: #111;
                    border-radius: 8px;
                    cursor: pointer;
                    font-size: 15px;
                    font-weight: bold;
                    transition: 0.3s;
                    box-shadow: 0 0 10px #f1c40f;
                }
        
                button i {
                    margin-right: 6px;
                }
        
                button:hover {
                    background: #ffd700;
                    transform: scale(1.05);
                }
        
                #resultado {
                    margin-top: 20px;
                    font-size: 20px;
                    font-weight: bold;
                    color: #0f0;
                    text-shadow: 0 0 10px #0f0;
                }
                ";
        ?>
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
