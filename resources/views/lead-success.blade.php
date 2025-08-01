{{-- resources/views/lead-success.blade.php --}}
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Obrigado!</title>
    <style>body{font-family:sans-serif;background-color:#f4f4f9;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;text-align:center}.container{background:white;padding:3rem;border-radius:8px;box-shadow:0 4px 8px rgba(0,0,0,0.1);width:100%;max-width:400px}h1{color:#28a745}p{color:#333;font-size:1.1rem}a{color:#007bff;text-decoration:none;font-weight:bold}</style>
</head>
<body>
    <div class="container">
        <h1>Cadastro Realizado com Sucesso!</h1>
        <p>Obrigado por se inscrever na nossa newsletter.</p>
        <p><a href="{{ route('home') }}">Voltar para a página inicial</a></p>
    </div>
</body>
</html>