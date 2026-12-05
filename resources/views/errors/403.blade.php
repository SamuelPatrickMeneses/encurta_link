@extends('layouts.preview')

@section('title', 'Sem permissão')

@section('content')
    @include('errors.partials.page', [
        'code' => '403',
        'title' => 'Sem permissão',
        'description' => 'Sua conta não tem acesso a este recurso.',
        'detail' => 'Se você acredita que isso é um engano, volte ao dashboard e verifique os links disponíveis.',
        'tone' => 'red',
        'primaryUrl' => route('dashboard'),
        'primaryLabel' => 'Voltar ao dashboard',
        'secondaryUrl' => route('home'),
        'secondaryLabel' => 'Ir para o início',
    ])
@endsection
