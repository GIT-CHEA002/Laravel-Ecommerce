@extends('layout.client-layout')

@section('title', 'Shopping')
@section('favicon', asset('images/favicons/register.png'))
@php
    $breadcrumpLink = [
        ['label' => 'Home', 'url' => route('client.home')],
        ['label' => 'Shop'],
    ];
@endphp
@section('content')
    {{-- empty on purpose: controls elsewhere attach to it via form="product-filters" --}}
    <x-form.form onchange="this.form.submit()" id="product-query" method="GET"
        action="{{ route('product.index') }}"></x-form.form>
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-12 py-4 md:py-6">
        <x-shared.breadcrumb :items="$breadcrumpLink" />
        <div class="block md:flex justify-between  items-center">
            <div class="flex-1 py-2">
                <x-shared.section-header class="my-2">Explore your Collections</x-shared.section-header>
                <x-shared.intro-text>
                    The entire application is structured to be compatible with Vue.js and the DummyJSON
                    API,
                    featuring responsive layouts and a consistent component library. Every screen is now live on your canvas
                    for review.
                </x-shared.intro-text>
            </div>
            {{-- search and filter section --}}
            {{-- <div class="flex flex-col md:flex-row md:items-end gap-4">
                <div class="flex-1">
                    <x-form.field form="product-query" name="search" label="Search" placeholder="Search product..." />
                </div>

                <div class="flex items-end gap-4">
                    <div class="w-40">
                        <x-form.select form="product-query" onchange="this.form.submit()" name="sort" label="Sort by"
                            :options="['category' => 'Category', 'price' => 'Price', 'trending' => 'Trending']" />
                    </div>
                    <div class="w-40">
                        <x-form.select form="product-query" onchange="this.form.submit()" name="order" label="Order"
                            :options="['asc' => 'Ascending', 'desc' => 'Descending']" />
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-auto">
            {{-- Sidebar filters --}}
            @include('client.product.index.sidebar', ['categories' => $categories])
            {{-- Product listing --}}
            @include('client.product.index.product-listing', ['products' => $products])
        </div>
    </div>
@endsection