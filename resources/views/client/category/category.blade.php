@extends('layout.client-layout')

@section('title', 'Category')
@section('favicon', asset('images/favicons/register.png'))
@php
  $breadcrumpLink = [
    ['label' => 'Home', 'url' => route('client.home')],
    ['label' => 'Category'],
  ];
@endphp
@section('content')
  <div class=" default-padding">
    <x-shared.breadcrumb :items="$breadcrumpLink" />
    <div>
      <div class="flex justify-between items-end py-4 border-b-2 mb-4">
        <div class="flex-1">
          <x-shared.section-header>Shop by Category</x-shared.section-header>
          <x-shared.intro-text>
            Explore our catalog of premium enterprise hardware, workspace tools, precision optics, and
            everyday accessories.
          </x-shared.intro-text>
        </div>
        <div class="flex-1 grid place-items-end">
          <x-shared.featured-icon-text icon="check" iconColor="text-indigo-700">
            Guaranteed In-Stock & Direct-Shipped
          </x-shared.featured-icon-text>
        </div>
      </div>

      {{-- categories tag --}}
      @include('client.category.category-tag', ['categories' => $categories])
      {{-- featured categories --}}
      @include('client.category.featured-product-category', ['products' => $products])
    </div>
  </div>
@endsection