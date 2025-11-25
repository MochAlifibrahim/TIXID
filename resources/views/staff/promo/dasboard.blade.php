@extends('template.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h5>Dasboard Petugas</h5>
    </div>
@endsection