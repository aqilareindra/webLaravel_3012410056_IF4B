@extends('master')

@section('title', $post->title)

@section('body')

<style>
    .detail-container {
        width: 70%;
        margin: 40px auto;
    }

    .detail-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .detail-title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .detail-meta {
        font-size: 13px;
        color: gray;
        margin-bottom: 20px;
    }

    .detail-content {
        font-size: 16px;
        line-height: 1.7;
        color: #333;
    }

    .detail-actions {
        margin-top: 25px;
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 13px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-back {
        background: #95a5a6;
        color: white;
    }

    .btn-edit {
        background: #3498db;
        color: white;
    }

    .btn-back:hover {
        background: #7f8c8d;
    }

    .btn-edit:hover {
        background: #2980b9;
    }
</style>

<div class="detail-container">
    <h2>Detail Berita</h2>

    <div class="detail-card">

        <div class="detail-title">
            {{ $post->title }}
        </div>

        <div class="detail-meta">
            {{ $post->publisher ?? 'Anonim' }} • {{ $post->created_at->format('M d, Y') }}
        </div>

        <div class="detail-content">
            {{ $post->content }}
        </div>

        <div class="detail-actions">
            <a href="{{ route('post.index') }}" class="btn btn-back">
                ⬅ Kembali
            </a>

            <a href="{{ route('post.edit', $post->id) }}" class="btn btn-edit">
                ✏️ Edit
            </a>
        </div>

    </div>
</div>

@endsection