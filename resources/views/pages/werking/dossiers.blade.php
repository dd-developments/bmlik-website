@php
 $dossiers = [
     [
         'href'    => 'dossiers/methodiek.pdf',
         'img'     => 'logo_bmlik.png',
         'imgAlt'  => 'BMLIK',
         'title'   => 'De methodiek van de dialoog inzake armoedebestrijding',
         'excerpt' => 'Continu proces: isolement doorbreken, ervaringen delen, voorstellen verwoorden en samen opkomen voor rechten.',
     ],
     [
         'href'    => 'dossiers/gewoon_mens.pdf',
         'img'     => 'nta.jpg',
         'imgAlt'  => 'Netwerk tegen Armoede',
         'title'   => 'Gewoon mens mogen zijn!',
         'excerpt' => 'Een samenleving waarin iedereen tot zijn recht komt en in zijn waardigheid erkend wordt.',
     ],
     [
         'href'    => 'dossiers/digitalisering.pdf',
         'img'     => 'nta.jpg',
         'imgAlt'  => 'Netwerk tegen Armoede',
         'title'   => 'Digitalisering & impact van de digitale kloof op grondrechten',
         'excerpt' => 'Digitalisering is alomtegenwoordig; de digitale kloof kan uitsluiting versterken. Samengevatte aanbevelingen per thema.',
     ],
     [
         'href'    => 'dossiers/standpunt.pdf',
         'img'     => 'nta.jpg',
         'imgAlt'  => 'Netwerk tegen Armoede',
         'title'   => 'Netwerk tegen Armoede: standpunt digitalisering',
         'excerpt' => 'Waarom en hoe digitalisering zonder uitsluiting? Kernpunten en aanbevelingen.',
     ],
     [
         'href'    => 'dossiers/onbetaalde_schoolfacturen.pdf',
         'img'     => 'nta.jpg',
         'imgAlt'  => 'Netwerk tegen Armoede',
         'title'   => 'Onbetaalde schoolfacturen. Wat nu?',
         'excerpt' => 'Aandachtspunten richting structureel kostenbeheersend beleid; het geheel van maatregelen maakt het verschil.',
     ],
 ];
@endphp
<x-site.layout>
<x-site.doc-list
    :items="$dossiers"
    title="Dossiers"
    intro="Een selectie van onze visieteksten en nota’s. Klik op een item om de PDF te openen."
/>
</x-site.layout>
