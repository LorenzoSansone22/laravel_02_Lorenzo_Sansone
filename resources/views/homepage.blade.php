<h1>📽️ CineBlog - I miei film preferiti</h1>
<ul>
    @foreach($movies as $movie)
        <li>
            <strong>{{ $movie['title'] }}</strong> 
            <a href="{{ route('film.detail', ['id' => $movie['id']]) }}">Leggi la trama</a>
        </li>
    @endforeach
</ul>

<hr>
<nav>
    <a href="{{ route('chi.siamo') }}">Chi Siamo</a> | 
    <a href="{{ route('servizi') }}">Servizi</a>
</nav>