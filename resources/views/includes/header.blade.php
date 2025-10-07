<header class="album-header">
    <button class="voltar-home" onclick="window.location.href='{{ route('home') }}'">←</button>

    @isset($titulo)
        <h1>{{ $titulo }}</h1>
    @endisset

    @isset($subtitulo)
        <p class="subtitle">{{ $subtitulo }}</p>
    @endisset
</header>
