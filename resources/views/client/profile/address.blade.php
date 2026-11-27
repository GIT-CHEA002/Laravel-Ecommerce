@extends('layout.client-profile-layout')

@section('title', 'Profile')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  {{ $addresses }}
@endsection