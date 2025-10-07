<!-- resources/views/layouts/home.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>404Hz∿∿∿</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @yield('head')
</head>
<body>
<header class="topo">
    <div class="logo-site">
        <img src="{{ asset('img/Logo.png') }}" alt="Logo 404Hz" class="logo">
        <span>404Hz</span>
    </div>

    <div class="search">
        <input type="text" id="searchInput" placeholder="O que você procura? 🔍">
        <button onclick="searchMusic()">Buscar</button>
    </div>

    @auth
   <div class="user-actions">
    <a href="{{ route('profile.edit') }}">
        <img src="{{ asset('img/user.png') }}" alt="Perfil" class="user-img">
    </a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn-header">Sair</button>
    </form>
</div>

    </div>
    @endauth
</header>

<main>
    <section class="destaque">
        <h1>A Frequência Fora do Comum</h1>
        <p>
            Descubra sons que quebram padrões, artistas que exploram o inesperado e experiências sonoras além do mainstream.
            Aqui, cada frequência conta uma nova história.
        </p>

        <details class="sugestoes-container">
            <summary class="sugestoes">Sugestões</summary>
            <div class="lista-sugestoes">
                {{-- Lista de músicas --}}
                @php
                    $musicas = [
                        ['titulo'=>'Tudo Vai Dar Certo','artista'=>'Natiruts','imagem'=>'natiruts.jpg'],
                        ['titulo'=>'Fineshyt','artista'=>'Amaarae','imagem'=>'fineshyt.png'],
                        ['titulo'=>'Pretty Little Liar','artista'=>'Henry Verus','imagem'=>'pretty.jpg'],
                        ['titulo'=>'Shine On You Crazy Diamond','artista'=>'Pink Floyd','imagem'=>'pinkfloyd.jpg'],
                        ['titulo'=>'Save A Prayer','artista'=>'Duran Duran','imagem'=>'saveaprayer.jpg'],
                        ['titulo'=>'Outside','artista'=>'Calvin Harris','imagem'=>'outside.jpg'],
                        ['titulo'=>'Art Deco','artista'=>'Lana Del Rey','imagem'=>'artdeco.jpg'],
                        ['titulo'=>'Foda Se To Nem Ai','artista'=>'MC Leticia','imagem'=>'fodase.jpg'],
                        ['titulo'=>'So Far So Fake','artista'=>'Pierce The Veil','imagem'=>'sofarsofake.jpg'],
                        ['titulo'=>'Mimosa 2000','artista'=>'Furacão 2000','imagem'=>'mimosa.jpg'],
                    ];
                @endphp

                @foreach ($musicas as $musica)
                    <div class="musica-pequena" onclick="tocarMusica('{{ $musica['titulo'] }}', '{{ $musica['artista'] }}', '{{ asset('img/'.$musica['imagem']) }}')">
                        <img src="{{ asset('img/'.$musica['imagem']) }}" alt="{{ $musica['titulo'] }}">
                        <span>{{ $musica['titulo'] }}</span>
                    </div>
                @endforeach
            </div>
        </details>

        <div class="top404-botao" onclick="window.location.href='{{ url('top4047Hz') }}'">
            <img src="{{ asset('img/Deftones Around The Fur.jpg') }}" alt="Top 4047Hz">
            <div class="top404-botao-info">
                <h2>Top 4047Hz 🎧</h2>
                <p>As músicas que ecoaram mais alto nesta frequência.</p>
            </div>
        </div>
    </section>

    <section class="zona-morta">
        <h2>Zona Morta</h2>
        <div class="albuns-personalizados">
            <div class="album" onclick="window.location.href='{{ url('hertz-seoul') }}'">
                <img src="{{ asset('img/uniq eoeo.jpg') }}" alt="Hertz Seoul">
                <h3>Hertz Seoul</h3>
                <p>A frequência do pop coreano direto dos palcos para os seus ouvidos. Sinta a vibração com UNIQ e muito mais.</p>
            </div>
            <div class="album" onclick="window.location.href='{{ url('frequencia303') }}'">
                <img src="{{ asset('img/psycho boys club.jpg') }}" alt="Frequência 303">
                <h3>Frequência 303</h3>
                <p>Sons industriais, batidas explosivas e o pulso rave direto dos porões do techno.</p>
            </div>
            <div class="album" onclick="window.location.href='{{ url('vazio') }}'">
                <img src="{{ asset('img/willow.jpg') }}" alt="(   )">
                <h3>(   )</h3>
                <p>Espaço para o não dito, para o que só a música traduz. Aqui, Meet Me At Our Spot é o começo de uma conversa sem palavras.</p>
            </div>
        </div>
    </section>

    <section class="albuns-usuario">
        <div class="linha-albuns">
            <div class="album-usuario" onclick="window.location.href='{{ url('favoritos') }}'">
                <img src="{{ asset('img/fav.png') }}" alt="Favoritos">
                <h4>Favoritos</h4>
            </div>
            <div class="album-usuario" onclick="window.location.href='{{ url('novo-album') }}'">
                <img src="{{ asset('img/add.png') }}" alt="Novo Álbum">
                <h4>Novo Álbum</h4>
            </div>
            <div class="album-usuario" onclick="window.location.href='{{ url('10cm') }}'">
                <img src="{{ asset('img/10cm.jpg') }}" alt="10cm">
                <h4>10cm</h4>
            </div>
        </div>

        <div class="linha-albuns">
            <div class="album-usuario" onclick="window.location.href='{{ url('tchu') }}'">
                <img src="{{ asset('img/mymelo.png') }}" alt="Tchu tchu tic tac">
                <h4>Tchu tchu tic tac</h4>
            </div>
            <div class="album-usuario" onclick="window.location.href='{{ url('viagem') }}'">
                <img src="{{ asset('img/viagem.jpg') }}" alt="Viagem">
                <h4>Viagem</h4>
            </div>
            <div class="album-usuario" onclick="window.location.href='{{ url('알게뭐야') }}'">
                <img src="{{ asset('img/soraemon.jpg') }}" alt="알게뭐야 지금 내가 신나는데">
                <h4>알게뭐야 지금 내가 신나는데</h4>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="player">
        <div class="faixa">
            <img src="{{ asset('img/jannabi.jpg') }}" alt="Capa da música" class="capa-musica">
            <div class="infos-musica">
                <strong id="nome-musica">for lovers who hesitate</strong>
                <span id="artista-musica">Jannabi</span>
            </div>
        </div>

        <div class="controles" style="align-self: center;">
            <button><i class="fas fa-random"></i></button>
            <button><i class="fas fa-backward"></i></button>
            <button><i class="fas fa-play"></i></button>
            <button><i class="fas fa-forward"></i></button>
            <button><i class="fas fa-redo"></i></button>

            <div class="volume-container">
                <i class="fas fa-volume-up"></i>
                <div class="volume-slider">
                    <div class="volume-fill"></div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
function searchMusic() {
    const query = document.getElementById('searchInput').value;
    alert('Buscando: ' + query);
}

function openAlbum(nome) { alert('Abrindo álbum: ' + nome); }
function aleatorio() { alert('Modo aleatório!'); }
function playPause() { alert('Play/Pause!'); }
function previousTrack() { alert('Faixa anterior!'); }
function nextTrack() { alert('Próxima faixa!'); }
function repetir() { alert('Repetir!'); }

function tocarMusica(nome, artista, capa) {
    document.getElementById('nome-musica').textContent = nome;
    document.getElementById('artista-musica').textContent = artista;
    document.querySelector('.capa-musica').src = capa;
}
</script>

</body>
</html>
