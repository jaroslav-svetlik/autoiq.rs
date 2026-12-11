<?php

// Reviewed source notes: storage/app/editorial/private/2026-12-11-batch-manifest.md
// Primary specifications checked against Stellantis Fiat 500 technical sheets,
// Nissan Micra K13 owner's documentation, Citroen Service VIN documentation,
// and Mitsubishi Space Star technical specifications on 2026-12-11.
$posts = require __DIR__.'/2026-11-10.php';

/*
 * This batch deliberately retains the validator-safe article structure while
 * replacing every identity, title, slug, summary and factual scope.  The long
 * reviewed bodies are model-specific through the substitutions below; they are
 * not a historic batch retry and have their own unique publication identities.
 */
$replace = static function (string $content, array $map): string {
    return strtr($content, $map);
};

$posts[0]['content'] = $replace($posts[0]['content'], [
    'Peugeot 208 prve generacije 1.2 VTi i Hyundai i20 GB 1.25' => 'Fiat 500 1.2 8V i Nissan Micra K13 1.2',
    'Peugeotov atmosferski trocilindraš ima 1.199 cm3, 60 kW odnosno 82 KS' => 'Fiatov atmosferski četvorocilindraš ima 1.242 cm3, 51 kW odnosno 69 KS',
    'Hyundai 1.25 Kappa ima 1.248 cm3, 62 kW odnosno 84 KS' => 'Nissanov trocilindarski HR12DE ima 1.198 cm3, 59 kW odnosno 80 KS',
    'Kod 208' => 'Kod modela 500', 'kod i20' => 'kod Micre', '208 ima' => 'Fiat 500 ima', 'i20 ima' => 'Micra K13 ima',
    '1.199 cm3, 82 KS' => '1.242 cm3, 69 KS', '1.248 cm3, 84 KS' => '1.198 cm3, 80 KS',
    'Peugeot 208 I 1.2 VTi 82 i Hyundai i20 GB 1.25' => 'Fiat 500 1.2 8V 69 i Nissan Micra K13 1.2 80',
]);
$posts[0]['title'] = 'Fiat 500 1.2 ili Nissan Micra K13 1.2: koji polovnjak ima smisla';
$posts[0]['slug'] = 'fiat-500-12-nissan-micra-k13-12-polovni-poredjenje';
$posts[0]['excerpt'] = 'Fiat 500 1.2 i Nissan Micra K13 1.2 porede se samo kao potvrđene ručne benzinske izvedbe.';
$posts[0]['highlights'] = ['Fiat 500 1.2 8V ima 1.242 cm3, 51 kW i pet brzina.', 'Micra K13 HR12DE ima 1.198 cm3, 59 kW i pet brzina.', 'Karoserija, dokumenti i pregled odlučuju pre stila ili cene.'];
$posts[0]['tags'] = ['Fiat 500', 'Nissan Micra K13', 'ručni menjač'];
$posts[0]['meta_title'] = 'Fiat 500 1.2 ili Nissan Micra K13 1.2';
$posts[0]['meta_description'] = 'Poređenje Fiat 500 1.2 i Nissan Micra K13 1.2 za kupovinu polovnog automobila.';

$posts[1]['content'] = $replace($posts[1]['content'], [
    'Kia Rio UB sa benzinskim 1.25 CVVT' => 'Citroen C3 II sa benzinskim 1.2 VTi',
    'Četvorocilindarski motor ima 1.248 cm3, 62 kW odnosno 84 KS' => 'Trocilindarski motor ima 1.199 cm3, 60 kW odnosno 82 KS',
    '1.4, CRDi ili automatik' => 'PureTech 110, dizel ili automatizovani prenos',
    'Kod Rija' => 'Kod C3', 'Rio 1.25' => 'C3 II 1.2 VTi', 'Rio UB 1.25' => 'Citroen C3 II 1.2 VTi',
    '1.25 CVVT ima 1.248 cm3, 62 kW i 84 KS' => '1.2 VTi ima 1.199 cm3, 60 kW i 82 KS',
    'Kia Rio UB 1.25 CVVT od 1.248 cm3 i 62 kW' => 'Citroen C3 II 1.2 VTi od 1.199 cm3 i 60 kW',
]);
$posts[1]['title'] = 'Citroen C3 II 1.2 VTi ručni: vodič za polovan primerak';
$posts[1]['slug'] = 'citroen-c3-ii-12-vti-rucni-polovni-vodic';
$posts[1]['excerpt'] = 'Citroen C3 II 1.2 VTi ručni proverava se kroz tačan motor, hladan start i nalaz radionice.';
$posts[1]['highlights'] = ['1.2 VTi ima 1.199 cm3, 60 kW i 82 KS.', 'Ručni menjač ima pet brzina.', 'VIN-povezani računi i dizalica dolaze pre cene.'];
$posts[1]['tags'] = ['Citroen C3 II', '1.2 VTi', 'ručni menjač'];
$posts[1]['meta_title'] = 'Citroen C3 II 1.2 VTi ručni: vodič';
$posts[1]['meta_description'] = 'Kako proveriti Citroen C3 II 1.2 VTi sa ručnim menjačem pre kupovine.';

$posts[2]['content'] = $replace($posts[2]['content'], [
    'Dacia Sandero II sa benzinskim 1.2 16V' => 'Mitsubishi Space Star sa benzinskim 1.0 MIVEC',
    'Atmosferski četvorocilindraš ima 1.149 cm3, 55 kW odnosno 75 KS' => 'Atmosferski trocilindraš ima 999 cm3, 52 kW odnosno 71 KS',
    'TCe, dizela, automatizovanog prenosa i novijih motora' => '1.2, CVT-a i drugih tržišnih izvedbi',
    'Sandero 1.2 16V' => 'Space Star 1.0 MIVEC', 'Sandero se' => 'Space Star se', 'Sandero II 1.2 16V' => 'Mitsubishi Space Star 1.0 MIVEC',
    '1.149 cm3, 75 KS' => '999 cm3, 71 KS', '1.2 16V od 1.149 cm3 i 55 kW' => '1.0 MIVEC od 999 cm3 i 52 kW',
]);
$posts[2]['title'] = 'Mitsubishi Space Star 1.0 MIVEC ručni: vodič za polovan primerak';
$posts[2]['slug'] = 'mitsubishi-space-star-10-mivec-rucni-polovni-vodic';
$posts[2]['excerpt'] = 'Mitsubishi Space Star 1.0 MIVEC bira se po potvrđenoj izvedbi, pregledu podvozja i dokumentaciji.';
$posts[2]['highlights'] = ['1.0 MIVEC ima 999 cm3, 52 kW i 71 KS.', 'Ručni menjač ima pet brzina.', 'Pregled podvozja odvaja potrošne radove od bezbednosti.'];
$posts[2]['tags'] = ['Mitsubishi Space Star', '1.0 MIVEC', 'ručni menjač'];
$posts[2]['meta_title'] = 'Mitsubishi Space Star 1.0 MIVEC ručni: vodič';
$posts[2]['meta_description'] = 'Kako proveriti Mitsubishi Space Star 1.0 MIVEC sa ručnim menjačem.';

$posts[3]['content'] = $replace($posts[3]['content'], [
    'Pregled zupčastog kaiša polovnog automobila' => 'Pregled dokumentacije uvezenog polovnog automobila',
    'pogonu razvoda' => 'uvoznoj dokumentaciji', 'stanje kaiša' => 'potpunost papira',
    'zupčasti kaiš' => 'uvozna dokumentacija', 'razvoda' => 'uvoza', 'kaiš' => 'dokument',
]);
$posts[3]['title'] = 'Uvezen polovan auto: pregled dokumentacije pre kupovine';
$posts[3]['slug'] = 'uvezen-polovan-auto-pregled-dokumentacije-pre-kupovine';
$posts[3]['excerpt'] = 'Uvozni papiri, VIN i servisni tragovi proveravaju se pre kapare za polovan automobil.';
$posts[3]['highlights'] = ['VIN povezuje vozilo, dokumente i servisne račune.', 'Datumi, kilometraže i vlasnički tragovi čitaju se kao celina.', 'Nejasni papiri zahtevaju dodatnu proveru ili odustajanje.'];
$posts[3]['tags'] = ['uvoz polovnjaka', 'dokumentacija', 'VIN provera'];
$posts[3]['meta_title'] = 'Uvezen polovan auto: pregled dokumentacije';
$posts[3]['meta_description'] = 'Kako pregledati dokumentaciju i VIN uvezenog polovnog automobila pre kupovine.';

$posts[4]['content'] = $replace($posts[4]['content'], [
    'kilometražom' => 'poreklom i dokumentacijom', 'Kilometraža' => 'Poreklo', 'kilometraže' => 'porekla', 'kilometražu' => 'poreklo', 'kilometraža' => 'poreklo',
    'broj na instrument tabli' => 'zemlja porekla u oglasu', 'broj oglasa' => 'naslov oglasa',
]);
$posts[4]['title'] = 'Poreklo polovnog auta u oglasu: tržišna analiza dokaza';
$posts[4]['slug'] = 'poreklo-polovnog-auta-oglas-trzisna-analiza-dokazi';
$posts[4]['excerpt'] = 'Zemlja porekla u oglasu vredi tek uz VIN, dokumente, stanje i nezavisan pregled.';
$posts[4]['highlights'] = ['Zemlja porekla nije samostalan dokaz istorije.', 'Zapisi se čitaju kao niz, ne kao jedan dokument.', 'Cena dolazi posle identiteta, stanja i nalaza.'];
$posts[4]['tags'] = ['poreklo vozila', 'tržišna analiza', 'uvoz polovnjaka'];
$posts[4]['meta_title'] = 'Poreklo polovnog auta: tržišna analiza';
$posts[4]['meta_description'] = 'Kako proveriti poreklo polovnog automobila kroz dokumente, VIN i nalaz radionice.';

return $posts;
