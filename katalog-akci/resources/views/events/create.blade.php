@extends('layouts.app')

@section('title', 'Nová akce')

@section('content')
<a class="back-link" href="{{ route('admin.events.index') }}">← Zpět na správu</a>
<div class="page-heading"><div><h1>Nová akce</h1><p class="muted">Vyplňte základní informace o akci.</p></div></div>

<section class="panel form-panel">
    {{-- POST je požadavek na vytvoření nového záznamu. --}}
    <form method="POST" action="{{ route('events.store') }}" class="stack-form">
        @csrf
        @include('events.form')
    </form>
</section>
@endsection
