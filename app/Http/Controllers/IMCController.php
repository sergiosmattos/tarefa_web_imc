<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IMCController extends Controller
{
    public function calcularFaixa(float $imc) : String {
        
        $faixa = "Não Identificado.";

        if ( $imc < 18.5 ) {
            $faixa = "Magreza";
        }
        elseif ($imc >= 18.5 && $imc < 25) {
            $faixa = "Saudável";
        }
        elseif ($imc >= 25 && $imc < 30) {
            $faixa = "Sobrepeso";
        }
        elseif ($imc >= 30 && $imc < 35) {
            $faixa = "Obesidade °1";
        }
        elseif ($imc >= 35 && $imc < 40) {
            $faixa = "Obesidade °2";
        }
        elseif ($imc >= 40 ) {
            $faixa = "Obesidade °3";
        }

        return $faixa;

    }

    public function mostrarForm() {
        return view('imc');
    }

    public function mostrarResultado(Request $request) {

        $peso = $request->peso;
        $altura = $request->altura;
        $imc = $peso / $altura * $altura;

        $faixa = $this->calcularFaixa($imc);

        return view('resultado', compact('imc', 'faixa'));
    }

}
