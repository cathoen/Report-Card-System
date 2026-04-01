@extends('layout.main')

@section('head')
    <style>
        .container {
            margin-top: 40px;
        }
    </style>
@endsection

@section('content')
    <div class="container py-5 d-flex flex-column justify-content-center align-items-center">
        <h1 class="">Selamat Datang, {{ $nama }}</h1>
    </div>
@endsection

@section('script')

@endsection
