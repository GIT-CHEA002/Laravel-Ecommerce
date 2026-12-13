@extends('layout.client-layout')
@section('title', 'Checkout')
@section('favicon', asset('images/favicons/register.png'))
@php
    $breadcrumpLink = [
        ['label' => 'Cart', 'url' => route('cart.index')],
        ['label' => 'Checkout'],
    ];
    $payments = [
        [
            'id' => 'card',
            'label' => 'Credit/Debit Card',
            'icon' => 'credit-card'
        ],
        [
            'id' => 'khqr',
            'label' => 'Bakong KHQR',
            'icon' => 'qr-code'
        ],
    ];
    $deliveries = [
        [
            'id' => 'standard',
            'title' => 'Standard Free',
            'price' => 'Free',
            'desc' => '5–7 business days'
        ],
        [
            'id' => 'express',
            'title' => 'Express 2-Day',
            'price' => '$14.99',
            'desc' => 'Guaranteed 2 business days'
        ],
    ];

@endphp
@section('content')
    <div class="h-fit max-w-7xl mx-auto px-4 sm:px-8 md:px-12 py-4 md:py-6">
        <x-shared.breadcrumb :items="$breadcrumpLink" />
        <div class="">
            <h1 class="capitalize">complete your order detail belows </h1>
        </div>
        <x-form.form action="{{route('checkout.store')}}" method="POST">
            <div class="grid grid-cols-3 gap-6 pt-6">
                <div class=" col-span-2 space-y-6 ">
                    {{-- address --}}
                    @include('client.checkout.delivery-address')
                    @include('client.checkout.delivery-method')
                    @include('client.checkout.payment-method')
                </div>
                <div class=" col-span-1 space-y-6">
                    @include('client.checkout.order-summary')
                </div>
            </div>
        </x-form.form>

    </div>
@endsection