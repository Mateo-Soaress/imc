@extends('layouts.main_layout')

@section('title')
    Resultado
@endsection

@section('h1')
    Resultado do IMC
@endsection

@section('content')
    <p>Resultado: {{ round($resultado, 2) }} kg/m²</p>

    <h2>Classificação</h2>
    <p>{{ $classificacao }}</p>
@endsection
