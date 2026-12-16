@extends('layouts.app')

@section('title', 'Upravit akci')

@section('content')
<a class="back-link" href="{{ route('admin.events.index') }}">← Zpět na správu</a>
<div class="page-heading"><div><h1>Upravit akci</h1><p class="muted">{{ $event->title }} · {{ $event->registrations_count }} registrací</p></div></div>

<section class="panel form-panel">
    {{-- Metoda PUT odpovídá aktualizaci existující akce. --}}
    <form method="POST" action="{{ route('events.update', $event) }}" class="stack-form">
        @csrf
        @method('PUT')
        @include('events.form')
    </form>
</section>
@endsection
