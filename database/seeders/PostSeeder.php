<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId   = 1;
        $categoryId = 1; // pas aan indien nodig
        $now = now();

        $posts = [
            // ------------------------------------------------------------------
            // ID 2–6: JOUW BLOKKEN (laatste versie)
            // ------------------------------------------------------------------

            [
                'id'    => 2,
                'title' => "Bureelruimtes te huur",
                'slug'  => 'bureelruimtes-te-huur',
                'excerpt' => "BMLIK vzw verhuurt twee ruime bureelruimtes in Gent-centrum, ideaal voor middenveldorganisaties die een rustige en betaalbare werkplek zoeken.",
                'content' => $this->wrapHtml([
                    "BMLIK vzw verhuurt twee ruime bureelruimtes in haar gebouw in Gent-centrum. Ideaal voor middenveldorganisaties die een toegankelijke, rustige én betaalbare werkplek zoeken met een sociale insteek.",
                    "<strong>Praktische info</strong>",
                    $this->ul([
                        "Locatie: Nieuwebosstraat 3, 9000 Gent (vlak bij Sint-Anna, op wandelafstand van Gent Zuid).",
                        "Beschikbaar vanaf: juni 2025.",
                        "Ruimtes: zowel het 1e als 2e verdiep kunnen apart gehuurd worden.",
                        "Faciliteiten: lichte, ruime burelen in een gedeeld gebouw met een sociale organisatie. Meer concrete info en foto’s bezorgen we graag op aanvraag.",
                        "Prijs: op aanvraag.",
                        "Bereikbaarheid: vlot bereikbaar met het openbaar vervoer (in de buurt van Gent Zuid). Geen (private) parkeerplaatsen aan het gebouw.",
                    ]),
                    "BMLIK vzw hecht veel belang aan een warme, solidaire sfeer in het gebouw en staat open voor samenwerking met huurders.",
                    "Ken je een organisatie of initiatief dat op zoek is naar een werkplek? Deel deze info gerust.",
                    "<strong>Contact</strong>",
                    "Voor meer info of een bezichtiging:<br>📧 frederik.mortier@bmlik.be<br>📞 0484 94 07 65",
                ]),
                'published_at' => $now->copy()->subDays(5),
            ],

            [
                'id'    => 3,
                'title' => "Werkgroep Onderwijs – samen voor armoedebewuste scholen in Gent",
                'slug'  => 'werkgroep-onderwijs-samen-voor-armoedebewuste-scholen-in-gent',
                'excerpt' => "De werkgroep Onderwijs van BMLIK vzw vertrekt vanuit ervaringen van gezinnen in (kans)armoede en bouwt bruggen tussen ouders, scholen en beleid.",
                'content' => $this->wrapHtml([
                    "In Gent groeit niet elk kind op met dezelfde kansen. De werkgroep Onderwijs van BMLIK vzw vertrekt vanuit de ervaringen van gezinnen in (kans)armoede. De werkgroep maakt drempels zichtbaar, zoekt haalbare oplossingen en bouwt bruggen tussen ouders, scholen en beleid.",

                    "<strong>Waarom een werkgroep?</strong>",
                    $this->ul([
                        "<strong>Gelijke kansen starten op school.</strong> Toch botsen gezinnen op kosten, complexe communicatie en weinig tijd of vertrouwen.",
                        "<strong>Ervaringen tellen.</strong> Ouders en jongeren weten het best wat werkt. Hun signalen vormen de basis.",
                        "<strong>Samen sterker.</strong> Door ouders, leerkrachten, brugfiguren, CLB en lokale partners rond de tafel te brengen, versnellen we verandering.",
                    ]),

                    "<strong>Wat is onze focus?</strong>",
                    $this->ul([
                        "<strong>Drempels verlagen</strong> — Heldere brieven, tolken/vertaling, laagdrempelige onthaalmomenten, één vast aanspreekpunt, duidelijke privacyafspraken.",
                        "<strong>Betaalbaar naar school</strong> — Transparante schoolkosten, betaalplannen op maat, benutten van rechten en fondsen, alternatief aanbod bij uitstappen en materiaal.",
                        "<strong>Welbevinden & vertrouwen</strong> — Warm onthaal, discreet gesprek, kind- en oudervriendelijke ruimte, respectvolle samenwerking met een vertrouwenspersoon.",
                        "<strong>Meedoen en meepraten</strong> — Ouderparticipatie die werkt (op tijden en plekken die passen), ervaringsdeskundigheid, delen van good practices tussen scholen.",
                        "<strong>Van signalen naar beleid</strong> — Vaststellingen bundelen in duidelijke signalen en voorleggen aan Stad Gent en partners. Zo groeit structurele verbetering.",
                        "<strong>Dialoogtafels</strong> — Gesprekken starten tussen mensen die in armoede leven, lokale beleidswerkers, vertegenwoordigers van scholen, professionals, … om samen voor gedragen oplossingen te gaan.",
                    ]),

                    "<strong>Inzichten uit Gentse scholen</strong>",
                    "In september–oktober 2024 organiseerde BMLIK een online bevraging bij Gentse scholen over hun armoedebeleid, drempels en good practices. De resultaten werden gebundeld en gedeeld met scholen en Stad Gent om samen concrete verbeteringen door te voeren.",

                    $this->downloadLink(3, "Armoededetectie in Gentse scholen.pdf", "Download: Armoededetectie in Gentse scholen"),
                ]),
                'published_at' => $now->copy()->subDays(8),
            ],

            [
                'id'    => 4,
                'title' => "Award- en rapportuitreiking op 17/10",
                'slug'  => 'award-en-rapportuitreiking-op-17-10',
                'excerpt' => "Op 17 oktober 2025 zetten we opnieuw het armoedebeleid van Stad Gent in de kijker tijdens een award- en rapportuitreiking.",
                'content' => $this->wrapHtml([
                    "Op 17 oktober 2025, internationale Dag van Verzet tegen Armoede, zetten we opnieuw het werk van het stadsbestuur in de kijker. Op welke manier zorgt de stad voor àlle burgers? Welk beleid zorgt voor het terugdringen van armoede en de gevolgen daarvan? Neemt de stad beslissingen mét mensen in kwetsbare situaties?",
                    "Het Gents Collectief tegen Armoede en het partnerschap Ieders Stem Telt organiseren dit keer samen een award- én rapportuitreiking. Vorig jaar werd de beleidskeuze om outreachend en vindplaatsgericht te werken als goede praktijk beloond.",
                    "Wie krijgt dit jaar de Ieder1Gent-award? En voor welk beleid reiken we dit keer de ‘Doe er iets aan-award’ uit? Daarnaast geven we met Ieders Stem Telt ook een tussentijds rapport mee op basis van onze 21 eisen.",
                    "<strong>Wil jij ons mee steunen in onze strijd voor een rechtvaardig en sociaal beleid?!</strong>",
                    "Afspraak om 13u stipt aan de rode loper van het Filmfestival (Ter Platen 12) voor de prijsuitreiking! (einde voorzien rond 13u45)",
                ]),
                'published_at' => $now->copy()->subDays(12),
            ],

            [
                'id'    => 5,
                'title' => "Ligo: cursus 'Samen sterker communiceren'",
                'slug'  => 'ligo-cursus-samen-sterker-communiceren',
                'excerpt' => "Cursusreeks in 8 lessen: leer helder communiceren, individuele en collectieve verhalen onderscheiden en actief luisteren.",
                'content' => $this->wrapHtml([
                    "Je leert:",
                    $this->ul([
                        "een boodschap duidelijk over te brengen",
                        "het verschil kennen tussen een individueel en collectief verhaal",
                        "het verschil kennen tussen een feit, gevoel, mening, …",
                        "begrijpend luisteren en reageren op het verhaal van anderen",
                    ]),
                    "<strong>Praktische info</strong>",
                    $this->ul([
                        "8 lessen op maandagen van 13:30u tot 16:00u",
                        "Intake op 8 september 2025",
                        "Les van 22 september tot 24 november 2025",
                        "Geen les op 27 oktober en 10 november 2025",
                    ]),
                ]),
                'published_at' => $now->copy()->subDays(15),
            ],

            [
                'id'    => 6,
                'title' => "17 oktober: Dag van verzet tegen armoede",
                'slug'  => '17-oktober-dag-van-verzet-tegen-armoede',
                'excerpt' => "Hang een wit laken met knoop uit op 17 oktober als symbool van verzet tegen armoede en uitsluiting.",
                'content' => $this->wrapHtml([
                    "Ik hang mijn geknoopt laken uit als symbool van verzet tegen armoede!",
                    "Op 17 oktober staan mensen wereldwijd stil bij armoede, honger en uitsluiting als een schending van de mensenrechten. Het symbool van deze dag is een wit laken met een knoop: het laken staat voor ontsnappen uit armoede, de knoop voor de oproep om samen de strijd aan te binden.",
                    "Hang op 17 oktober dit symbool zichtbaar uit en toon je solidariteit.",
                ]),
                'published_at' => $now->copy()->subDays(18),
            ],

            // ------------------------------------------------------------------
            // ID 7–10: vorige versie (zoals je ze hier gaf)
            // ------------------------------------------------------------------

            [
                'id' => 7,
                'title' => "Werelddag van verzet tegen armoede",
                'slug' => "werelddag-van-verzet-tegen-armoede",
                'excerpt' => "BMLIK staat stil bij de Werelddag van Verzet tegen Armoede met acties en ontmoeting.",
                'content' => <<<HTML
<p>Op de Werelddag van Verzet tegen Armoede vragen we extra aandacht voor uitsluiting en ongelijkheid. We doen dit samen met mensen in armoede, vrijwilligers en partners.</p>
<p>Meer info volgt via onze kanalen.</p>
HTML,
                // geen published_at -> fallback pakt dit op
            ],
            [
                'id' => 8,
                'title' => "Vacature: projectmedewerker",
                'slug' => "vacature-projectmedewerker",
                'excerpt' => "BMLIK zoekt een projectmedewerker om mee te bouwen aan onze werking.",
                'content' => <<<HTML
<p>We zoeken een gemotiveerde projectmedewerker die mee vorm geeft aan onze werking, activiteiten en partnerschappen.</p>
<p>Geïnteresseerd? Mail je kandidatuur naar info@bmlik.be.</p>
HTML,
            ],
            [
                'id' => 9,
                'title' => "Vacature: voorzitter raad van bestuur",
                'slug' => "vacature-voorzitter-raad-van-bestuur",
                'excerpt' => "BMLIK zoekt een nieuwe voorzitter voor de raad van bestuur.",
                'content' => <<<HTML
<p>Ben jij iemand met engagement en visie, en wil je mee richting geven aan BMLIK? Dan horen we graag van je.</p>
<p>Contacteer ons via info@bmlik.be voor een gesprek.</p>
HTML,
            ],
            [
                'id' => 10,
                'title' => "Zwarte rook boven Gent",
                'slug' => "zwarte-rook-boven-gent",
                'excerpt' => "Gents middenveld vraagt transparantie en duidelijke communicatie van het stadsbestuur.",
                'content' => <<<HTML
<p>Het Gents middenveld vraagt meer transparantie over het wegwerken van armoede en uitsluiting. Heldere communicatie en participatie zijn essentieel.</p>
<p>Lees en deel ons standpunt, en ga mee in gesprek.</p>
HTML,
            ],
        ];

        foreach ($posts as $index => $p) {

            // ✅ fallback published_at als het ontbreekt
            $publishedAt = $p['published_at']
                ?? $now->copy()->subDays(20 + $index); // kies zelf je offset

            DB::table('posts')->updateOrInsert(
                ['id' => $p['id']],
                [
                    'author_id'    => $authorId,
                    'category_id'  => $categoryId,

                    'title'        => $p['title'],
                    'slug'         => $p['slug'],
                    'excerpt'      => $p['excerpt'],
                    'content'      => $p['content'],

                    'published'    => true,
                    'published_at' => $publishedAt,

                    'views'        => 0,
                    'likes_count'  => 0,

                    // jij zei: alles png
                    'cover_image'  => 'png',

                    // ✅ created_at ook op dezelfde datum
                    'created_at'   => $publishedAt,
                    'updated_at'   => $now,
                ]
            );
        }
    }

    // ---------------- helpers ----------------

    private function wrapHtml(array $blocks): string
    {
        return collect($blocks)->map(function ($b) {
            $trim = trim($b);

            if (Str::startsWith($trim, ['<ul', '<ol', '<figure', '<div', '<p', '<strong', '<a '])) {
                return $trim;
            }

            return "<p>{$trim}</p>";
        })->implode("\n\n");
    }

    private function ul(array $items): string
    {
        $li = collect($items)->map(fn ($i) => "<li>{$i}</li>")->implode("\n");
        return "<ul>{$li}</ul>";
    }

    private function downloadLink(int $postId, string $filename, string $label = 'Download'): string
    {
        $safeFile = str_replace("'", "\\'", $filename);

        return <<<HTML
<div class="not-prose my-6">
    <a href="/files/posts/{$postId}/{$safeFile}" download
       class="inline-flex items-center gap-2 rounded-xl bg-brand-900 px-4 py-2 text-sm font-medium text-white ring-2 ring-brand-200 hover:bg-brand-800 transition">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"/>
        </svg>
        {$label}
    </a>
</div>
HTML;
    }
}
