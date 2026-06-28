@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Admin</p>
    <h1>Blog posts</h1>
</section>
<section class="admin-grid">
    <form method="POST" action="/admin/posts" enctype="multipart/form-data" class="form-panel">
        @csrf
        <h2>New post</h2>
        <label>Title <input name="title" required></label>
        <label>Excerpt <input name="excerpt" required></label>
        <label>Body <textarea name="body" rows="8" required></textarea></label>
        <label>Image <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        <button class="button button-dark">Publish</button>
    </form>
    <div class="panel">
        @foreach($posts as $post)
            <div class="order-row">
                <span>{{ $post->title }}</span>
                <span>{{ optional($post->published_at)->format('d M Y') }}</span>
                <form method="POST" action="/admin/posts/{{ $post->slug }}">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger">Delete</button>
                </form>
            </div>
        @endforeach
        {{ $posts->links() }}
    </div>
</section>
@endsection
