<h1>{{ $post->title }}</h1>
<p>{{ $post->content }}</p>
<p>{{ $post->publisher }}</p>

<a href="{{ route('post.index') }}">Kembali</a>