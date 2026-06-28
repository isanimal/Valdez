@extends('layouts.app')

@section('content')
<article class="article">
    <p class="eyebrow">{{ optional($post->published_at)->format('d M Y') }} by {{ $post->user->name }}</p>
    <h1>{{ $post->title }}</h1>
    <img src="{{ $post->image_path ? asset('storage/'.$post->image_path) : 'https://images.unsplash.com/photo-1612817288484-6f916006741a?auto=format&fit=crop&w=1200&q=85' }}" alt="{{ $post->title }}">
    <p class="lead">{{ $post->excerpt }}</p>
    <div class="prose">{!! nl2br(e($post->body)) !!}</div>
</article>
@endsection
