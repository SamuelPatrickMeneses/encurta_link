@extends('layouts.preview')

@section('title', 'Este link expirou')

@section('content')
    @include('errors.partials.page', [
        'code' => '410',
        'title' => 'Este link expirou',
        'description' => 'O prazo de validade deste endereço terminou. Ele não redireciona mais para o destino original.',
        'detail' => 'Exemplo de expiração: 12 de novembro de 2026, às 18:30.',
        'tone' => 'amber',
        'primaryUrl' => route('home'),
        'primaryLabel' => 'Ir para o início',
        'secondaryUrl' => route('register'),
        'secondaryLabel' => 'Criar um novo link',
    ])
@endsection
