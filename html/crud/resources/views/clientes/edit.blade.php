@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Cliente</h1>

    @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome:</label>
        <input type="text" name="nome" value="{{ old('nome', $cliente->nome) }}"><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $cliente->email) }}"><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" value="{{ old('telefone', $cliente->telefone) }}"><br>

        <button type="submit">Atualizar</button>
    </form>

    <a href="{{ route('clientes.index') }}">Voltar</a>
</div>
@endsection