@extends('layout.client-layout')

@section('title', 'Show')
@section('favicon', asset('images/favicons/register.png'))
@php
    $breadcrumpLink = [
        ['label' => 'Home', 'url' => route('client.home')],
        ['label' => 'Shop', 'url' => route('product.index')],
        ['label' => $product->name],
    ];
@endphp
@section('content')
    <div class="max-w-7xl mx-auto default-padding">
        <x-shared.breadcrumb :items="$breadcrumpLink" />
        @include('client.product.show.detail', ['product' => $product])
        @include('client.product.show.related-product', ['relatedProduct' => $relatedProduct])
    </div>
@endsection