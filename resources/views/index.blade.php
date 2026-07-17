@extends('master')

@section('title', 'Halaman Utama Portal - Kabar Burung')

@section('body')

    <style>
        .container-custom {
            width: 85%;
            margin: auto;
            margin-top: 30px;
        }

        .headline {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            color: #333;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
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

        .card-actions {
            margin-top: 12px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-edit:hover {
            background: #2980b9;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        #a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="container-custom">

        <a href="{{ route('post.create') }}" class="btn btn-edit" style="margin-bottom:20px; display:inline-block;">
            + Tambah Berita
        </a>

        <h1>Portal Kabar Burung</h1>

        @if ($posts->count() > 0)

            {{-- HEADLINE --}}
            <div class="headline">
                <h2>{{ $posts[0]->title }}</h2>
                <p>{{ $posts[0]->content }}</p>
                <div class="date">
                    {{ $posts[0]->publisher ?? '-' }} • {{ $posts[0]->created_at->format('M d, Y') }}
                </div>
            </div>

            {{-- LIST BERITA --}}
            <div class="grid">
                @foreach ($posts->skip(1) as $post)
                    <div class="card">
                        <h3>
                            <a href="{{ route('post.show', $post->id) }}" style="text-decoration:none; color:#0d6efd;">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p>{{ $post->content }}</p>

                        <div class="date">
                            {{ $post->publisher ?? '-' }} • {{ $post->created_at->format('M d, Y') }}
                        </div>

                        <div class="card-actions">
                            <a href="{{ route('post.edit', $post->id) }}" class="btn btn-edit">
                                ✏️ Edit
                            </a>

                            <!-- TOMBOL DELETE -->
                            <button type="button" class="btn btn-delete" data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $post->id }}">
                                🗑 Hapus
                            </button>
                        </div>
                    </div>

                    <!-- 🔥 INI MODALNYA (NO 3) -->
                    <div class="modal fade" id="deleteModal{{ $post->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    Yakin mau hapus berita <b>{{ $post->title }}</b>?
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <form action="{{ route('post.destroy', $post->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">
                                            Ya, Hapus
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p>Tidak ada berita.</p>
        @endif

    </div>

@endsection
