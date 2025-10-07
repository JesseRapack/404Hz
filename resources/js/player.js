@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const capaPlayer = document.querySelector('footer .capa-musica');
    const nomeMusica = document.getElementById('nome-musica');
    const artistaMusica = document.getElementById('artista-musica');

    window.tocarMusica = function(nome, artista, capa) {
        nomeMusica.textContent = nome;
        artistaMusica.textContent = artista;
        capaPlayer.src = capa;
        capaPlayer.alt = `${nome} - ${artista}`;
    }

    window.toggleFavorito = function(event, musicaId) {
        event.stopPropagation();
        const heart = event.currentTarget;
        const isFavorito = heart.classList.contains('fa-solid');

        if (!isFavorito) {
            heart.classList.remove('fa-regular');
            heart.classList.add('fa-solid');
            heart.style.color = '#fc667f';

            fetch(`/musicas/${musicaId}/favoritar`, { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } 
            });
        } else {
            heart.classList.remove('fa-solid');
            heart.classList.add('fa-regular');
            heart.style.color = '#ccc';

            fetch(`/musicas/${musicaId}/desfavoritar`, { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } 
            });
        }
    }

    window.aleatorio = () => alert('Modo aleatório!');
    window.playPause = () => alert('Play/Pause!');
    window.previousTrack = () => alert('Faixa anterior!');
    window.nextTrack = () => alert('Próxima faixa!');
    window.repetir = () => alert('Repetir!');
});
</script>
@endsection
