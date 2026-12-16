@extends('layouts.app')

@section('title', $event->title)

@section('content')
<a class="back-link" href="{{ route('events.index') }}">← Zpět na katalog</a>

<div class="detail-title">
    <p class="kicker">Detail akce</p>
    <h1>{{ $event->title }}</h1>
    <p class="muted">{{ $event->location }} · {{ $event->starts_at->format('d. m. Y, H:i') }}</p>
</div>

<div class="detail-grid">
    <section class="panel">
        <h2>Informace o akci</h2>
        <dl class="facts">
            <div><dt>Místo konání</dt><dd>{{ $event->location }}</dd></div>
            <div><dt>Datum a čas</dt><dd>{{ $event->starts_at->format('d. m. Y, H:i') }}</dd></div>
            <div><dt>Celková kapacita</dt><dd>{{ $event->capacity }}</dd></div>
            <div><dt>Registrováno</dt><dd>{{ $event->registrations_count }}</dd></div>
        </dl>

        <div class="availability">
            <strong>{{ $event->remainingCapacity() }}</strong>
            <span>zbývajících míst</span>
        </div>
        <div class="progress" role="progressbar" aria-label="Obsazenost" aria-valuenow="{{ round($event->registrations_count / $event->capacity * 100) }}" aria-valuemin="0" aria-valuemax="100">
            <span @class(['progress-fill', 'is-full' => $event->remainingCapacity() === 0]) style="width: {{ round($event->registrations_count / $event->capacity * 100) }}%"></span>
        </div>
    </section>

    <section class="panel registration-panel">
        {{-- Plná akce zůstane v katalogu, ale nelze se na ni registrovat. --}}
        @if ($event->remainingCapacity() > 0)
            <h2>Registrace návštěvníka</h2>
            <p class="muted">Vyplňte jméno a e-mail a rezervujte si místo.</p>
            <form method="POST" action="{{ route('registrations.store', $event) }}" class="stack-form">
                @csrf
                <div class="field">
                    <label for="name">Jméno a příjmení</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                </div>
                <div class="field">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                </div>
                <button class="button button-primary" type="submit">Registrovat se</button>
            </form>
        @else
            <span class="pill full">Obsazeno</span>
            <h2>Registrace uzavřena</h2>
            <p class="muted">Všechna místa na této akci jsou již obsazena.</p>
            <a class="button button-outline" href="{{ route('events.index') }}">Prohlédnout další akce</a>
        @endif
    </section>
</div>
@endsection
