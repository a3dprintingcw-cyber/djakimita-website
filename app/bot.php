<?php
// The website helper bot (free, no AI): buttons with ready answers, plus a search over these answers
// and the partners. Answers use live data where it matters (prices, partners, points).
// Used by public/bot.php. Texts in English, Dutch and Papiamento.

/** Ready answers. 'kw' = words people may type (any language). */
function bot_faq(): array
{
    return [
        'how' => [
            'kw' => 'how work works scan qr code use account app werkt gebruik kon ta funshona usa skan',
            'en' => ['How does it work?', "1. Get an account on the website.\n2. Open the Dj'aki mi ta! app (or the web app) and log in.\n3. At a partner, tap Scan and scan the partner's QR code.\n4. You get your discount right away. The partner sees your name and photo on their screen."],
            'nl' => ['Hoe werkt het?', "1. Neem een account op de website.\n2. Open de Dj'aki mi ta! app (of de web app) en log in.\n3. Tik bij een partner op Scan en scan de QR-code van de partner.\n4. Je krijgt meteen je korting. De partner ziet je naam en foto op zijn scherm."],
            'pap' => ['Kon e ta funshona?', "1. Kumpra un account riba e website.\n2. Habri e app di Dj'aki mi ta! (òf e web app) i log in.\n3. Na un partner, primi Scan i skan e QR code di e partner.\n4. Bo ta haña bo deskuento mesora. E partner ta mira bo nòmber i potrèt riba su pantaya."],
            'links' => [['app', '/app/djakimita/']],
        ],
        'family' => [
            'kw' => 'family familie kids kinderen kid child children teen tiener senior age ages leeftijd edat yu mucha adult volwassene grandi',
            'en' => ['Which account do I need?', "• Kids: ages 0 to 12\n• Teen: ages 13 to 17\n• Adult: 18 and up\n• Senior: 60 and up\n• Family: 2 adults and up to 3 kids or teens (up to 17), on one account. Works on 2 phones."],
            'nl' => ['Welk account heb ik nodig?', "• Kids: 0 tot 12 jaar\n• Teen: 13 tot 17 jaar\n• Adult: 18 jaar en ouder\n• Senior: 60 jaar en ouder\n• Family: 2 volwassenen en tot 3 kinderen of tieners (tot 17), op één account. Werkt op 2 telefoons."],
            'pap' => ['Ki account mi mester?', "• Kids: 0 te 12 aña\n• Teen: 13 te 17 aña\n• Adult: 18 aña i mas\n• Senior: 60 aña i mas\n• Family: 2 adulto i te 3 mucha òf tiener (te 17), riba un account. Ta funshona riba 2 telefòn."],
            'links' => [['buy', '/checkout.php']],
        ],
        'phones' => [
            'kw' => 'phone phones telefoon telefòn share sharing delen kompartí login logged out uitgelogd new phone nieuwe',
            'en' => ['On how many phones?', "One account works on 1 phone (a Family account on 2). Logging out and in again on the same phone is always fine. You can move your account to a new phone 2 times per year. Sharing an account with other people is not allowed."],
            'nl' => ['Op hoeveel telefoons?', "Eén account werkt op 1 telefoon (een Family account op 2). Uit- en weer inloggen op dezelfde telefoon kan altijd. Je kunt je account 2 keer per jaar naar een nieuwe telefoon verhuizen. Een account delen met anderen mag niet."],
            'pap' => ['Riba kuantu telefòn?', "Un account ta funshona riba 1 telefòn (un account Family riba 2). Log out i log in atrobe riba e mesun telefòn ta semper bon. Bo por move bo account pa un telefòn nobo 2 biaha pa aña. No ta permití pa kompartí un account ku otro hende."],
            'links' => [],
        ],
        'visits' => [
            'kw' => 'visit visits bezoek bezoeken bishita times keer biaha limit used gebruikt extra',
            'en' => ['How many times can I use it?', "Each partner has a number of visits per account. You see how many you have left on the partner's page in the app. Used them all? You can get an extra visit there with your points."],
            'nl' => ['Hoe vaak kan ik het gebruiken?', "Elke partner heeft een aantal bezoeken per account. Op de pagina van de partner in de app zie je hoeveel je er nog hebt. Allemaal gebruikt? Dan kun je daar een extra bezoek nemen met je punten."],
            'pap' => ['Kuantu biaha mi por usa e?', "Kada partner tin un kantidat di bishita pa account. Riba e página di e partner den e app bo ta mira kuantu bo tin ainda. Bo a usa nan tur? Bo por tuma un bishita ekstra einan ku bo puntonan."],
            'links' => [],
        ],
        'payment' => [
            'kw' => 'pay payment betalen betaling paga pago card kaart karchi ideal apple mollie sentoo bank',
            'en' => ['How can I pay?', "You pay safely on the website when you get your account: by card, iDEAL, Apple Pay and more. Your account starts right after paying, and you get it by email."],
            'nl' => ['Hoe kan ik betalen?', "Je betaalt veilig op de website als je je account neemt: met kaart, iDEAL, Apple Pay en meer. Je account start direct na betalen, en je krijgt hem per e-mail."],
            'pap' => ['Kon mi por paga?', "Bo ta paga sigur riba e website ora bo kumpra bo account: ku karchi, iDEAL, Apple Pay i mas. Bo account ta kuminsá mesora despues di paga, i bo ta hañ'é pa e-mail."],
            'links' => [['buy', '/checkout.php']],
        ],
        'password' => [
            'kw' => 'password wachtwoord kontraseña forgot vergeten lubida lubidá login inloggen',
            'en' => ['I can\'t log in', "Use \"Forgot your password?\" on the login page: you get an email with a link to make a new password. Still stuck? Send us a message."],
            'nl' => ['Ik kan niet inloggen', "Gebruik \"Wachtwoord vergeten?\" op de inlogpagina: je krijgt een e-mail met een link om een nieuw wachtwoord te maken. Lukt het nog niet? Stuur ons een bericht."],
            'pap' => ['Mi no por log in', "Usa \"Lubidá bo kontraseña?\" riba e página di log in: bo ta haña un e-mail ku un link pa traha un kontraseña nobo. Ainda no ta bai? Manda nos un mensahe."],
            'links' => [['login', '/login.php'], ['contact', '/contact.php']],
        ],
        'nl' => [
            'kw' => 'netherlands nederland holland ribe rib\'e luga lugá europe europa',
            'en' => ["Also in the Netherlands?", "Yes! Rib'e lugá is our app for the Netherlands. A Dj'aki mi ta! account also works in Rib'e lugá, you can switch at the top of the app."],
            'nl' => ['Ook in Nederland?', "Ja! Rib'e lugá is onze app voor Nederland. Een Dj'aki mi ta! account werkt ook in Rib'e lugá, je wisselt bovenin de app."],
            'pap' => ['Tambe na Hulanda?', "Si! Rib'e lugá ta nos app pa Hulanda. Un account di Dj'aki mi ta! ta funshona tambe den Rib'e lugá, bo ta kambia ariba den e app."],
            'links' => [],
        ],
        'partner_join' => [
            'kw' => 'become partner partner worden bira partner business bedrijf negoshi company join aansluiten my shop mijn zaak',
            'en' => ['I want to become a partner', "Great! Send us a message with your business name and what you offer, and we will contact you."],
            'nl' => ['Ik wil partner worden', "Leuk! Stuur ons een bericht met de naam van je bedrijf en wat je aanbiedt, dan nemen we contact op."],
            'pap' => ['Mi ke bira partner', "Masha bon! Manda nos un mensahe ku e nòmber di bo negoshi i kiko bo ta ofresé, i nos ta tuma kontakto ku bo."],
            'links' => [['contact', '/contact.php']],
        ],
    ];
}

/** Words used on buttons and links. */
function bot_words(string $lang): array
{
    $w = [
        'en' => ['hello' => "Bon bini! I'm Kadi, the Dj'aki mi ta! helper 🌵 What can I help you with?", 'prices' => 'Prices', 'how' => 'How does it work?', 'partners' => 'Find a partner',
                 'points' => 'Points', 'family' => 'Which account?', 'more' => 'Other question', 'search' => 'Type a question or a place…', 'nothing' => "I couldn't find that. Try other words, or send us a message.",
                 'app' => 'Open the app', 'buy' => 'Get your account', 'login' => 'Log in', 'contact' => 'Send us a message', 'all' => 'See all partners', 'from' => 'from', 'year' => '1 year',
                 'prices_t' => 'Prices', 'prices_x' => 'Accounts from 10 days to 1 year. Pick yours at checkout.', 'partners_t' => 'Our partners', 'partners_x' => '{n} places where your account saves you money. Pick a category or type a name:',
                 'points_t' => 'Points', 'found' => 'Partners', 'title' => 'Kadi', 'online' => "Dj'aki mi ta! helper", 'topics' => 'Other topics'],
        'nl' => ['hello' => "Bon bini! Ik ben Kadi, de hulp van Dj'aki mi ta! 🌵 Waarmee kan ik je helpen?", 'prices' => 'Prijzen', 'how' => 'Hoe werkt het?', 'partners' => 'Partner zoeken',
                 'points' => 'Punten', 'family' => 'Welk account?', 'more' => 'Andere vraag', 'search' => 'Typ een vraag of een plek…', 'nothing' => 'Dat kon ik niet vinden. Probeer andere woorden, of stuur ons een bericht.',
                 'app' => 'Open de app', 'buy' => 'Neem je account', 'login' => 'Inloggen', 'contact' => 'Stuur ons een bericht', 'all' => 'Alle partners', 'from' => 'vanaf', 'year' => '1 jaar',
                 'prices_t' => 'Prijzen', 'prices_x' => 'Accounts van 10 dagen tot 1 jaar. Kies de jouwe bij het afrekenen.', 'partners_t' => 'Onze partners', 'partners_x' => '{n} plekken waar je account je geld bespaart. Kies een categorie of typ een naam:',
                 'points_t' => 'Punten', 'found' => 'Partners', 'title' => 'Kadi', 'online' => "Hulp van Dj'aki mi ta!", 'topics' => 'Andere onderwerpen'],
        'pap' => ['hello' => "Bon bini! Mi ta Kadi, e yudante di Dj'aki mi ta! 🌵 Kiko mi por yuda bo kuné?", 'prices' => 'Preis', 'how' => 'Kon e ta funshona?', 'partners' => 'Buska un partner',
                  'points' => 'Punto', 'family' => 'Ki account?', 'more' => 'Otro pregunta', 'search' => 'Skirbi un pregunta òf un lugá…', 'nothing' => 'Mi no por a haña esei. Purba otro palabra, òf manda nos un mensahe.',
                  'app' => 'Habri e app', 'buy' => 'Kumpra bo account', 'login' => 'Log in', 'contact' => 'Manda nos un mensahe', 'all' => 'Tur partner', 'from' => 'for di', 'year' => '1 aña',
                  'prices_t' => 'Preis', 'prices_x' => 'Account di 10 dia te 1 aña. Skohe esun di bo na checkout.', 'partners_t' => 'Nos partnernan', 'partners_x' => '{n} lugá kaminda bo account ta spar bo plaka. Skohe un kategoria òf skirbi un nòmber:',
                  'points_t' => 'Punto', 'found' => 'Partnernan', 'title' => 'Kadi', 'online' => "Yudante di Dj'aki mi ta!", 'topics' => 'Otro tema'],
    ];
    return $w[$lang] ?? $w['en'];
}

/** One answer card: title, text, links [[label, url]], and optional partner cards. */
function bot_card(string $title, string $text, array $links = [], array $partners = [], array $chips = []): array
{
    return ['title' => $title, 'text' => $text, 'links' => $links, 'partners' => $partners, 'chips' => $chips];
}

function bot_link(string $key, string $url, array $w): array
{
    return [$w[$key] ?? $key, $url];
}

function bot_prices(string $lang): array
{
    $w = bot_words($lang);
    $cur = sentoo_ready() ? 'xcg' : 'usd';
    $lines = [];
    foreach (['adult' => 'Adult', 'family' => 'Family', 'kids' => 'Kids', 'teen' => 'Teen', 'senior' => 'Senior'] as $type => $label) {
        $from = card_from_price($type, $cur);
        $year = card_price($type, $cur, '12m') ?: card_price($type, $cur);
        if ($from <= 0) {
            continue;
        }
        $lines[] = '• ' . $label . ': ' . $w['from'] . ' ' . money($from, $cur) . ($year > 0 && $year !== $from ? ' · ' . $w['year'] . ' ' . money($year, $cur) : '');
    }
    return bot_card($w['prices_t'], $w['prices_x'] . "\n\n" . implode("\n", $lines), [bot_link('buy', '/checkout.php', $w)]);
}

function bot_partner_cards(array $list, int $max = 6): array
{
    $out = [];
    foreach (array_slice($list, 0, $max) as $p) {
        $out[] = ['name' => trim((string) $p['name']), 'url' => '/partner.php?id=' . (int) $p['id'],
                  'deal' => trim((string) ($p['deal_text'] ?? '')) !== '' ? short_deal((string) $p['deal_text']) : (!empty($p['best_percent']) ? discount_label($p['best_percent'], $p['low_percent'] ?? null) : ''),
                  'img' => partner_image_url($p, 's')];
    }
    return $out;
}

function bot_partners(string $lang): array
{
    $w = bot_words($lang);
    $chips = [];
    foreach (array_slice(categories(), 0, 8) as $c) {
        $chips[] = ['label' => $c['name'], 'q' => 'cat:' . (int) $c['id']];
    }
    return bot_card($w['partners_t'], str_replace('{n}', (string) partner_count(), $w['partners_x']), [bot_link('all', '/partners.php', $w)], [], $chips);
}

function bot_category(int $id, string $lang): array
{
    $w = bot_words($lang);
    $name = '';
    foreach (categories() as $c) {
        if ((int) $c['id'] === $id) {
            $name = $c['name'];
        }
    }
    $list = partners($id);
    return bot_card($name ?: $w['found'], '', [[$w['all'], '/partners.php?cat=' . $id]], bot_partner_cards($list, 8));
}

function bot_points(string $lang): array
{
    $w = bot_words($lang);
    require_once __DIR__ . '/points.php';
    $r = pts_rules(db());
    $t = [
        'en' => "Collect points in the app and swap them for rewards:\n• {v} points for every visit at a partner\n• {i} points when a friend buys an account with your invite code (your friend gets {f})\n• {m} points per month when you buy an account\n• {b} points on your birthday\nYou find your points and invite code in the app under Rewards.",
        'nl' => "Spaar punten in de app en ruil ze voor beloningen:\n• {v} punten voor elk bezoek bij een partner\n• {i} punten als een vriend een account neemt met jouw uitnodigingscode (je vriend krijgt {f})\n• {m} punten per maand als je een account neemt\n• {b} punten op je verjaardag\nJe punten en uitnodigingscode vind je in de app onder Rewards.",
        'pap' => "Kolektá punto den e app i kambia nan pa premio:\n• {v} punto pa kada bishita na un partner\n• {i} punto ora un amigu kumpra un account ku bo kódigo di invitashon (bo amigu ta haña {f})\n• {m} punto pa luna ora bo kumpra un account\n• {b} punto riba bo kumpleaño\nBo ta haña bo puntonan i bo kódigo den e app bou di Rewards.",
    ][$lang] ?? '';
    $t = strtr($t, ['{v}' => $r['pts_visit'], '{i}' => $r['pts_invite'], '{f}' => $r['pts_invited'], '{m}' => $r['pts_purchase_month'], '{b}' => $r['pts_birthday']]);
    return bot_card($w['points_t'], $t, [bot_link('app', '/app/djakimita/', $w)]);
}

function bot_faq_card(string $id, string $lang): ?array
{
    $f = bot_faq()[$id] ?? null;
    if (!$f) {
        return null;
    }
    $w = bot_words($lang);
    [$title, $text] = $f[$lang] ?? $f['en'];
    return bot_card($title, $text, array_map(fn ($l) => bot_link($l[0], $l[1], $w), $f['links']));
}

/**
 * Wishes people type ("where to eat", "something with the kids") and the partner categories that fit.
 * 'cats' are parts of category names (Backend → Categories), so it keeps working when categories change.
 */
function bot_intents(): array
{
    return [
        ['w' => 'eat eating hungry food restaurant restaurants dinner lunch breakfast brunch eten etentje honger lekker restaurantje ontbijt kome kuminda hamber restorant almuerso sena', 'cats' => ['restaurant', 'food'],
         'en' => 'Hungry? These partners give you a discount on food:', 'nl' => 'Honger? Bij deze partners krijg je korting op eten:', 'pap' => 'Bo tin hamber? Serka e partnernan aki bo ta haña deskuento riba kuminda:'],
        ['w' => 'drink drinks bar bars cocktail cocktails beer drinken borrel bebe bebida', 'cats' => ['drink', 'nightlife'],
         'en' => 'For a drink:', 'nl' => 'Voor een drankje:', 'pap' => 'Pa un bebida:'],
        ['w' => 'beach beaches swim swimming snorkel snorkeling dive diving boat sea water jetski strand zwemmen duiken boot zee playa landa sumèrhi boto laman awa', 'cats' => ['water', 'beach', 'boat'],
         'en' => 'Fun on and in the water:', 'nl' => 'Plezier op en in het water:', 'pap' => 'Plesier riba i den awa:'],
        ['w' => 'kids kid children child family families toddler baby kinderen kind kids gezin familie mucha muchanan yu yunan famia chikitu', 'cats' => ['family', 'kid'],
         'en' => 'Great with the kids:', 'nl' => 'Leuk met de kinderen:', 'pap' => 'Bon pa bai ku e muchanan:'],
        ['w' => 'tour tours excursion excursions trip trips sightseeing island rondleiding excursie uitje tripje èkskurshon paseo', 'cats' => ['tour', 'excursion'],
         'en' => 'Tours and trips:', 'nl' => 'Tours en uitstapjes:', 'pap' => 'Tour i paseo:'],
        ['w' => 'nature hike hiking adventure outdoor jeep atv natuur wandelen avontuur naturalesa kana aventura', 'cats' => ['nature', 'land', 'adventure'],
         'en' => 'Nature and adventure:', 'nl' => 'Natuur en avontuur:', 'pap' => 'Naturalesa i aventura:'],
        ['w' => 'animal animals zoo dolphin dolphins ostrich dieren dierentuin dolfijn bestia dolfeen', 'cats' => ['animal', 'zoo', 'park'],
         'en' => 'Meet the animals:', 'nl' => 'Dieren bekijken:', 'pap' => 'Mira e bestianan:'],
        ['w' => 'museum museums culture history art cultuur geschiedenis kunst kultura historia arte', 'cats' => ['museum', 'culture'],
         'en' => 'Culture and history:', 'nl' => 'Cultuur en geschiedenis:', 'pap' => 'Kultura i historia:'],
        ['w' => 'party nightlife night club music dance uitgaan feest muziek fiesta musika baila anochi', 'cats' => ['nightlife', 'music', 'entertainment'],
         'en' => 'Going out:', 'nl' => 'Uitgaan:', 'pap' => 'Sali:'],
        ['w' => 'spa massage relax relaxing wellness beauty pamper ontspannen schoonheid relahá bunitesa', 'cats' => ['beauty', 'wellness', 'spa'],
         'en' => 'Relax and feel good:', 'nl' => 'Ontspannen en genieten:', 'pap' => 'Relahá i sinti bo bon:'],
        ['w' => 'shop shopping store buy winkelen winkel kumpra tienda', 'cats' => ['shop'],
         'en' => 'Shopping:', 'nl' => 'Winkelen:', 'pap' => 'Kumpra:'],
        ['w' => 'car rental rent auto huren huurauto outo hür', 'cats' => ['car'],
         'en' => 'Car rental:', 'nl' => 'Auto huren:', 'pap' => 'Hür outo:'],
        ['w' => 'hotel hotels stay sleep overnachten slapen hotèl drumi keda', 'cats' => ['hotel', 'stay'],
         'en' => 'Places to stay:', 'nl' => 'Overnachten:', 'pap' => 'Pa keda drumi:'],
        ['w' => 'workshop workshops course courses learn creative cursus leren creatief kurso siña', 'cats' => ['workshop', 'course'],
         'en' => 'Workshops and courses:', 'nl' => 'Workshops en cursussen:', 'pap' => 'Workshop i kurso:'],
    ];
}

/** Partners for a wish: all partners in the matching categories (main or extra category), best discount first. */
function bot_intent_card(array $intent, string $lang): ?array
{
    $ids = [];
    foreach (categories() as $c) {
        foreach ($intent['cats'] as $part) {
            if (str_contains(mb_strtolower($c['name']), $part)) {
                $ids[] = (int) $c['id'];
            }
        }
    }
    $seen = [];
    $list = [];
    foreach (array_unique($ids) as $cid) {
        foreach (partners($cid) as $p) {
            if (!isset($seen[$p['id']])) {
                $seen[$p['id']] = true;
                $list[] = $p;
            }
        }
    }
    if (!$list) {
        return null;
    }
    usort($list, fn ($a, $b) => (float) ($b['best_percent'] ?? 0) <=> (float) ($a['best_percent'] ?? 0));
    $w = bot_words($lang);
    $more = count($list) > 6 ? [[$w['all'] . ' (' . count($list) . ')', '/partners.php?cat=' . $ids[0]]] : [];
    return bot_card('', $intent[$lang] ?? $intent['en'], $more, bot_partner_cards($list, 6));
}

/** The language a typed question is written in (null when not clear): Papiamentu, Dutch or English. */
function bot_detect_lang(string $q): ?string
{
    $words = preg_split('/[^\p{L}\']+/u', mb_strtolower($q));
    $lists = [
        'pap' => 'unda kiko kon kuantu ki bo mi nos ta por kier ke kome hamber bebe bai mester yuda kumpra preis kaminda mucha yu kosta bon dia bon tardi danki pakiko awor tin no ta e un pa riba den serka',
        'nl' => 'waar wat hoe hoeveel welke ik je jij mijn wij kan kunnen wil eten drinken met de het een voor kinderen kosten kost graag hallo dank bedankt niet',
        'en' => 'where what how much which can could want eat drink with the for kids price cost please hello thanks need find my is are',
    ];
    $score = ['pap' => 0, 'nl' => 0, 'en' => 0];
    foreach ($lists as $l => $list) {
        $set = array_flip(explode(' ', $list));
        foreach ($words as $w) {
            if ($w !== '' && isset($set[$w])) {
                $score[$l]++;
            }
        }
    }
    arsort($score);
    $top = array_key_first($score);
    $vals = array_values($score);
    return $vals[0] >= 1 && $vals[0] > $vals[1] ? $top : null;
}

/** Answer for a button (topic) or typed question. Returns a list of cards. */
function bot_answer(string $topic, string $q, string $lang): array
{
    $w = bot_words($lang);
    if (str_starts_with($q, 'cat:')) {
        return [bot_category((int) substr($q, 4), $lang)];
    }
    switch ($topic) {
        case 'prices':
            return [bot_prices($lang)];
        case 'partners':
            return [bot_partners($lang)];
        case 'points':
            return [bot_points($lang)];
        case 'more':
            return [bot_card($w['topics'], '', [bot_link('contact', '/contact.php', $w)], [], array_map(
                fn ($id) => ['label' => (bot_faq()[$id][$lang] ?? bot_faq()[$id]['en'])[0], 't' => $id],
                ['phones', 'visits', 'payment', 'password', 'nl', 'partner_join']
            ))];
    }
    if ($topic !== '' && isset(bot_faq()[$topic])) {
        return [bot_faq_card($topic, $lang)];
    }

    // Typed question: answer in the language it is written in
    if (($typed = bot_detect_lang($q)) && $typed !== $lang) {
        return bot_answer('', $q, $typed);
    }
    // Match the ready answers by words, then partners and categories by name
    $q = mb_strtolower(trim($q));
    if ($q === '') {
        return [];
    }
    $words = array_filter(preg_split('/[^\p{L}\p{N}\']+/u', $q), fn ($x) => mb_strlen($x) >= 3);
    $cards = [];
    // Wishes first: "where to eat", "something for the kids", "beach"
    foreach (bot_intents() as $in) {
        $iw = ' ' . $in['w'] . ' ';
        foreach ($words as $wd) {
            if (str_contains($iw, ' ' . $wd . ' ')) {
                if ($c = bot_intent_card($in, $lang)) {
                    $cards[] = $c;
                }
                break;
            }
        }
        if (count($cards) >= 2) {
            break;
        }
    }
    if ($cards) {
        return $cards;
    }
    $special = [
        'prices' => 'price prices prijs prijzen preis cost kost kosten costs kosta expensive duur karu plaka money geld',
        'points' => 'point points punten punto reward rewards beloning premio invite uitnodig invita birthday verjaardag kumpleaño',
        'partners' => 'partner partners where waar kaminda places plekken lugá',
    ];
    $score = [];
    foreach (bot_faq() + array_map(fn ($kw) => ['kw' => $kw], $special) as $id => $f) {
        $kw = ' ' . $f['kw'] . ' ';
        $s = 0;
        foreach ($words as $wd) {
            if (str_contains($kw, ' ' . $wd . ' ')) {
                $s++;
            }
        }
        if ($s > 0) {
            $score[$id] = $s;
        }
    }
    arsort($score);
    foreach (array_slice(array_keys($score), 0, 2) as $id) {
        $cards[] = isset($special[$id]) ? bot_answer($id, '', $lang)[0] : bot_faq_card($id, $lang);
    }
    // Partners by name or category
    $found = partners(null, $q, 6);
    if (!$found) {
        foreach ($words as $wd) {
            foreach (categories() as $c) {
                if (str_contains(mb_strtolower($c['name']), $wd)) {
                    $cards[] = bot_category((int) $c['id'], $lang);
                    break 2;
                }
            }
        }
        foreach ($words as $wd) {
            if (!$found) {
                $found = partners(null, $wd, 6);
            }
        }
    }
    if ($found) {
        $cards[] = bot_card($w['found'], '', [], bot_partner_cards($found));
    }
    if (!$cards) {
        $cards[] = bot_card('', $w['nothing'], [bot_link('contact', '/contact.php', $w)]);
    }
    return array_slice($cards, 0, 3);
}
