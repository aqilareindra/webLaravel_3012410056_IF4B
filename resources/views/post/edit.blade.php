<style>
    .form-container {
    width: 60%;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.form-group {
    margin-bottom: 15px;
}

.form-control {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ddd;
}

textarea.form-control {
    height: 120px;
}

.btn-submit {
    background: #2ecc71;
    color: white;
}
</style>

<div class="form-container">
    <h2>Edit Berita</h2>

    <form action="{{ route('post.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <input type="text" name="title" class="form-control" value="{{ $post->title }}">
        </div>

        <div class="form-group">
            <input type="text" name="publisher" class="form-control" value="{{ $post->publisher }}">
        </div>

        <div class="form-group">
            <textarea name="content" class="form-control">{{ $post->content }}</textarea>
        </div>

        <button type="submit" class="btn btn-submit">Update</button>
    </form>
</div>