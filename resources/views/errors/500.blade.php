@extends('layouts.preview')

@section('title', 'Algo deu errado')

@section('content')
    @include('errors.partials.page', [
        'code' => '500',
        'title' => 'Algo deu errado',
        'description' => 'Não foi possível concluir esta operação agora.',
        'detail' => 'Tente novamente em instantes. Se o problema continuar, volte ao início.',
        'tone' => 'red',
        'primaryUrl' => route('home'),
        'primaryLabel' => 'Ir para o início',
    ])
@endsection
