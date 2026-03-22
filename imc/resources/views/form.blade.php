@extends('layouts.main_layout')

@section('title')
    Calculador
@endsection

@section('h1')
    Bem-vindo ao Calculador de IMC
@endsection

@section('content')
    <form action="/calcular" method="post">
        @csrf
        <label for="peso">Peso (kg)</label>
        <input type="number" step="0.01" name="peso" id="peso">

        <label for="altura">Altura (m)</label>
        <input type="number" step="0.01" name="altura" id="altura">

        <br>

        <input type="submit" value="Calcular">
    </form>
@endsection