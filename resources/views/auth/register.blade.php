@extends('layouts.app')

@section('title', 'Cadastro - 404Hz')

@section('content')
<div class="login-container">
    <div class="logo">
        <img src="{{ asset('img/Logo.png') }}" alt="Logo 404Hz">
        <h1>404Hz</h1>
    </div>

    <form class="login-form" method="POST" action="{{ route('register.post') }}">
        @csrf
        <h2>Cadastro 🎵</h2>

        <input type="text" name="name" placeholder="Seu nome" required value="{{ old('name') }}">
        <input type="email" name="email" placeholder="Seu e-mail" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Senha" required>
        <input type="password" name="password_confirmation" placeholder="Confirmar senha" required>

        <button type="submit">Cadastrar</button>

        <p class="cadastro">
            Já tem conta?
            <a href="{{ route('login') }}">Entre</a>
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
