@extends('master')

@section('title', 'Halaman Utama Portal - Kabar Burung')

@section('body')

<style>
    .container-custom {
        width: 85%;
        margin: auto;
    }

    .headline {
        background: white;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .date {
        font-size: 12px;
        color: gray;
        margin-top: 10px;
    }
</style>

<div class="container-custom">

    <h1>Portal Kabar Burung</h1>

    @if($posts->count() > 0)

        {{-- HEADLINE --}}
        <div class="headline">
            <h2>{{ $posts[0]->title }}</h2>
            <p>{{ $posts[0]->content }}</p>
            <div class="date">
                {{ $posts[0]->publisher }} • {{ $posts[0]->created_at->format('M d, Y') }}
            </div>
        </div>

        {{-- LIST BERITA --}}
        <div class="grid">
            @foreach ($posts->skip(1) as $post)
                <div class="card">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->content }}</p>
                    <div class="date">
                        {{ $post->publisher }} • {{ $post->created_at->format('M d, Y') }}
                    </div>
                </div>
            @endforeach
        </div>

    @else
        <p>Tidak ada berita.</p>
    @endif

</div>

@endsection