{{-- resources/views/home.blade.php --}}
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo! Cadastre-se</title>
    <style>body{font-family:sans-serif;background-color:#f4f4f9;display:flex;justify-content:center;align-items:center;height:100vh;margin:0}.container{background:white;padding:2rem;border-radius:8px;box-shadow:0 4px 8px rgba(0,0,0,0.1);width:100%;max-width:400px}h1{color:#333;text-align:center}.form-group{margin-bottom:1rem}label{display:block;margin-bottom:.5rem;color:#555}input{width:100%;padding:.5rem;border:1px solid #ccc;border-radius:4px;box-sizing:border-box}button{width:100%;padding:.75rem;background-color:#007bff;color:white;border:none;border-radius:4px;font-size:1rem;cursor:pointer}.error-message{color:#dc3545;font-size:.875em;margin-top:.25rem}</style>
</head>
<body>
    <div class="container">
        <h1>Inscreva-se na Nossa Newsletter</h1>

        <form action="{{ route('lead.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nome:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="error-message">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="error-message">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="phone">Telefone:</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                @error('phone') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            
            @if ($errors->has('g-recaptcha-response') || $errors->has('captcha'))
                <div class="error-message">
                    {{ $errors->first('g-recaptcha-response') ?: $errors->first('captcha') }}
                </div>
            @endif

            <button type="submit">Inscrever-se</button>
        </form>

        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    </div>
</body>
</html>