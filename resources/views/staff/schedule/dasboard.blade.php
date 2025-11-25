@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('succes'))
        <div class="alert alert-succes">{{ Session::get('succes')}}</div>   
        @endif
        <h5>Dasboard petugas</h5>
    </div>
@endsection