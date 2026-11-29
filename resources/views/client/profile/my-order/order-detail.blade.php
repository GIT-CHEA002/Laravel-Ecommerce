@extends('layout.client-profile-layout')

@section('title', 'Profile - My orders')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <div>
    {{ $order }}
  </div>
@endsection