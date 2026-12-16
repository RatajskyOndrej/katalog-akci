{{-- Sdílený formulář pro vytvoření i úpravu akce. --}}
<div class="field">
    <label for="title">Název akce</label>
    <input id="title" name="title" value="{{ old('title', $event->title) }}" maxlength="255" required placeholder="Např. Workshop webového designu">
</div>
<div class="field">
    <label for="location">Místo konání</label>
    <input id="location" name="location" value="{{ old('location', $event->location) }}" maxlength="255" required placeholder="Např. Zlín">
</div>
<div class="form-columns">
    <div class="field">
        <label for="starts_at">Datum a čas konání</label>
        <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required>
    </div>
    <div class="field">
        <label for="capacity">Kapacita</label>
        <input id="capacity" type="number" name="capacity" min="{{ max(1, $event->registrations_count ?? 0) }}" max="2147483647" step="1" value="{{ old('capacity', $event->capacity) }}" required>
    </div>
</div>

{{-- Skryté pole zajistí odeslání hodnoty 0 při nezaškrtnutém checkboxu. --}}
<div class="check-panel">
    <input type="hidden" name="published" value="0">
    <input id="published" name="published" type="checkbox" value="1" @checked(old('published', $event->published))>
    <label for="published"><strong>Publikovat akci</strong><small>Budoucí publikovaná akce se zobrazí ve veřejném katalogu.</small></label>
</div>

<div class="form-actions">
    <button class="button button-primary" type="submit">Uložit akci</button>
    <a class="button button-outline" href="{{ route('admin.events.index') }}">Zrušit</a>
</div>
