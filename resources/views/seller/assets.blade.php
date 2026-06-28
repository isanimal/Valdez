@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Seller Center</p>
    <h1>Asset manager</h1>
</section>
<section class="panel">
    <p>Asset manager berjalan sebagai service lokal terpisah.</p>
    <a class="button button-dark" href="{{ $assetsUrl }}">Open manager</a>
</section>
@endsection
