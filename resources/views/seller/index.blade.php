@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Seller Center</p>
    <h1>Store workspace</h1>
</section>
<section class="panel">
    <div class="admin-tabs">
        <a href="/seller/assets">Assets</a>
        <a href="{{ $assetsUrl }}">Open asset manager</a>
    </div>
    <p>Kelola banner, katalog, dan file pendukung toko dari satu workspace seller.</p>
</section>
@endsection
