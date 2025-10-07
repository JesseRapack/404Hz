@extends('layouts.app')

@section('title', 'Login - 404Hz')

@section('content')
<div class="login-container">
    <div class="logo">
        <img src="{{ asset('img/Logo.png') }}" alt="Logo 404Hz">
        <h1>404Hz</h1>
    </div>

    <form class="login-form" method="POST" action="{{ route('login.post') }}">
        @csrf
        <h2>Bem-vindo 🎶</h2>

        <input type="email" name="email" placeholder="Seu e-mail" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Sua senha" required>

        <button type="submit">Entrar</button>

        <p class="cadastro">
            Ainda não tem conta?
            <a href="{{ route('register') }}">Cadastre-se</a>
        </p>

        @if ($errors->any())
            <div class="errors" style="color:red; margin-top:10px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
</div>
@endsection
