@extends('layout.client-profile-layout')

@section('title', 'Profile')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <h1>Wish list</h1>
  <h2>
    {{ $wishlist }}
  </h2>
@endsection