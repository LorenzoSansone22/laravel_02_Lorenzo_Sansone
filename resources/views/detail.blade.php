<h1>{{ $movie['title'] }}</h1>
<p><strong>Regia:</strong> {{ $movie['director'] }}</p>
<p><strong>Anno:</strong> {{ $movie['year'] }}</p>
<p><strong>Trama:</strong> {{ $movie['plot'] }}</p>

<hr>
<a href="{{ route('home') }}">⬅️ Torna alla lista</a>