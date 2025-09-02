<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contáctanos</title>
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
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        form label i {
            color: #00fff7;
            /* color turquesa neón */
            font-size: 16px;
            text-shadow: 0 0 6px #00fff7, 0 0 12px #00adb5;
            transition: text-shadow 0.3s ease;
        }

        form input,
        form textarea {
            padding: 12px;
            border: 1px solid #333;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            color: #f5f5f5;
            background: #2a2a2a;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        form input:focus,
        form textarea:focus {
            border-color: #00adb5;
            box-shadow: 0 0 6px rgba(0, 255, 247, 0.8), 0 0 12px rgba(0, 173, 181, 0.6);
        }

        /* Botón con efecto neón */
        form button {
            background: #00adb5;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease, opacity 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 0 8px #00fff7, 0 0 16px #00adb5;
        }

        form button i {
            font-size: 16px;
            text-shadow: 0 0 6px #00fff7, 0 0 12px #00adb5;
        }

        form button:hover {
            opacity: 1;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 0 12px #00fff7, 0 0 24px #00adb5, 0 0 36px #00fff7;
        }
    </style>
</head>

<body>
    <h2>Contáctanos</h2>
    <p>Déjanos tu mensaje y nos pondremos en conctacto</p>
    <form action="{{ route('contacto.store') }}" method="POST">
        @csrf

        <label for="name"> Nombre </label>
        <input type="text" name="name" id=""> <br>
        <label for="email"> Email </label>
        <input type="email" email="email" id=""> <br>
        <label for="mensaje"> Dejanos tu mensaje </label>
        <textarea name="mensaje" id=""> </textarea> <br>
        <button type="submit">Enviar</button>
</body>

</html>
