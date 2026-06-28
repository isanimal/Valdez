@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Journal</p>
    <h1>Skin care notes</h1>
</section>
<section class="content-section">
    <div class="blog-grid">
        @foreach($posts as $post)
            <article class="blog-card">
                <img src="{{ $post->image_path ? asset('storage/'.$post->image_path) : 'https://images.unsplash.com/photo-1612817288484-6f916006741a?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $post->title }}">
                <h3><a href="/blog/{{ $post->slug }}">{{ $post->title }}</a></h3>
                <p>{{ $post->excerpt }}</p>
            </article>
        @endforeach
    </div>
    {{ $posts->links() }}
</section>
@endsection
