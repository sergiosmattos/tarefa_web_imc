@extends('layouts.form')

@section('conteudo')

<form action="/imc/calcularIMC", method="post">
    
  <div class="mb-3">
    <label for="peso" class="form-label">Peso</label>
    <input type="number" class="form-control" name="peso" id="peso">
  </div>

  <div class="mb-3">
    <label for="altura" class="form-label">Altura</label>
    <input type="number" class="form-control" name="altura" id="altura">
  </div>
  
  <button type="submit" class="btn btn-primary">Calcular IMC</button>
</form>

@endsection