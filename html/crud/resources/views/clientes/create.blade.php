@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Novo Cliente</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf
        <label>Nome:</label>
        <input type="text" name="nome" value="{{ old('nome') }}"><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}"><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" value="{{ old('telefone') }}"><br>

        <button type="submit">Salvar</button>
    </form>

    <a href="{{ route('clientes.index') }}">Voltar</a>
</div>
@endsection
