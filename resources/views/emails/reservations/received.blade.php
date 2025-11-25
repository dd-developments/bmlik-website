@component('mail::message')
    # Bedankt voor je aanvraag

    We hebben je reservatieaanvraag voor de **Grote Zaal** ontvangen.
    Je krijgt nog een definitieve bevestiging zodra we alles hebben nagekeken.

    **Gevraagd tijdslot**
    - Van: {{ $res->start_at?->timezone('Europe/Brussels')->format('d-m-Y H:i') ?? 'n.v.t.' }}
    - Tot: {{ $res->end_at?->timezone('Europe/Brussels')->format('d-m-Y H:i') ?? 'n.v.t.' }}

    **Jouw gegevens**
    - Naam: {{ $res->name }}
    - E-mail: {{ $res->email }}
    - Tel: {{ $res->phone ?? '—' }}

    @isset($res->message)
        **Opmerkingen**
        > {!! $res->message !!}
    @endisset

    @component('mail::button', ['url' => route('zaal.index')])
        Bekijk zaalpagina
    @endcomponent

    Met vriendelijke groeten,
    **BMLIK**
@endcomponent
