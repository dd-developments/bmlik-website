@component('mail::message')
    # Nieuwe reservatieaanvraag — Grote Zaal

    **Aanvrager**: {{ $res->name }} — {{ $res->email }} ({{ $res->phone ?? '—' }})
    **Tijdslot**: {{ $res->start_at?->timezone('Europe/Brussels')->format('d-m-Y H:i') ?? 'n.v.t.' }}
    — {{ $res->end_at?->timezone('Europe/Brussels')->format('d-m-Y H:i') ?? 'n.v.t.' }}

    **Bericht**
    @isset($res->message)
        **Opmerkingen**
        > {!! $res->message !!}
    @endisset

    @component('mail::button', ['url' => route('filament.admin.resources.reservations.index')])
        Open in admin
    @endcomponent
@endcomponent
