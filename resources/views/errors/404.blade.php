@extends('layouts.preview')

@section('title', 'Link não encontrado')

@section('content')
    @include('errors.partials.page', [
        'code' => '404',
        'title' => 'Link não encontrado',
        'description' => 'O endereço pode estar incompleto ou o link foi removido.',
        'detail' => 'Verifique a URL ou crie um novo link para compartilhar.',
        'tone' => 'blue',
        'primaryUrl' => route('home'),
        'primaryLabel' => 'Ir para o início',
        'secondaryUrl' => route('register'),
        'secondaryLabel' => 'Criar um link',
    ])
@endsection
