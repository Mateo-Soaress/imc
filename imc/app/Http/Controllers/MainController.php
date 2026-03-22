<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function Pest\Laravel\post;

class MainController extends Controller
{
    public function index() {
        return view("form");
    }

    public function calcularImc(Request $request) {
        $peso = $request->input("peso");
        $altura = $request->input("altura");

        $resultado = $peso / ($altura * $altura);

        $classificacao = $this->classificar($resultado);

        return view("resultado", compact("resultado", "classificacao"));
    }

    private function classificar($resultado) {
        if ($resultado < 18.5) {
            $classificacao = "Abaixo do peso";
        }
        else if ($resultado <= 24.9) {
            $classificacao = "Normal";
        }
        else if ($resultado <= 29.9) {
            $classificacao = "Sobrepeso";            
        }
        else {
            $classificacao = "Obesidade";
        }
    
        return $classificacao;
    }
}
