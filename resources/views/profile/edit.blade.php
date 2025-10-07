<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil - 404Hz</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="login-container">
    <h2>Editar Perfil</h2>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="form-profile">
        @csrf
        @method('PUT')

        <div class="profile-photo-container">
            <img src="{{ $user->profile_photo_url ?? asset('img/user.png') }}" 
                 alt="Foto do usuário" 
                 class="profile-photo">
        </div>

        <div class="form-group">
            <label>Nova foto:</label>
            <input type="file" name="profile_photo" accept="image/*">
        </div>

        <div class="form-group">
            <input type="text" name="name" value="{{ $user->name }}" placeholder="Nome" required>
        </div>

        <div class="form-group">
            <input type="email" name="email" value="{{ $user->email }}" placeholder="Email" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Nova senha (opcional)">
        </div>

        <div class="form-group">
            <input type="password" name="password_confirmation" placeholder="Confirmar senha">
        </div>

        <button type="submit" class="btn-save">Salvar</button>
    </form>

    <form method="POST" action="{{ route('profile.destroy') }}" class="delete-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-delete">Deletar conta</button>
    </form>
</div>
</body>
</html>
