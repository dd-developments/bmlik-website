<p><strong>Naam:</strong> {{ $data['name'] }}</p>
<p><strong>E-mail:</strong> {{ $data['email'] }}</p>

@if(!empty($data['subject']))
    <p><strong>Onderwerp:</strong> {{ $data['subject'] }}</p>
@endif

@if(!empty($data['message']))
    <p><strong>Bericht:</strong></p>
    <p>{{ $data['message'] }}</p>
@endif
