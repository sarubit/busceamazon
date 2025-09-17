<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 4px;
            overflow: hidden;
        }

        .header {
            background-color: #024030;
            text-align: center;
            padding: 10px;
        }

        .header img {
            max-width: 300px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .content {
            padding: 20px;
        }

        .content h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .content p {
            color: #555;
            font-size: 14px;
            margin: 5px 0;
        }

        .content .info-title {
            font-weight: bold;
        }

        .footer {
            background-color: #d1d1d1;
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('images/social-media/logo-ceamazon-branca.png') }}" alt="Logo Ceamazon">
        </div>

        <div class="content">
            <h2>Contato via Site</h2>
            <br>
            <p>Recebemos um novo contato enviado via site. Abaixo estão os detalhes do contato:</p>
            <br>
            <p><span class="info-title">Nome:</span> {{ $data['name'] }}</p>
            <p><span class="info-title">Email:</span> {{ $data['email'] }}</p>
            <p><span class="info-title">Telefone:</span> {{ $data['phone'] }}</p>
            <p><span class="info-title">Mensagem:</span> {{ $data['message'] }}</p>
            <br><br>
            <p>Você pode responder por email ou telefone:</p>
            <ul>
                <li>Email: <a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></li>
                <li>Telefone: {{ $data['phone'] }}</li>
            </ul>
        </div>

        <div class="footer">
            <p>&copy; 2025 Ceamazon. Todos os direitos reservados.</p>
        </div>
    </div>
</body>

</html>
