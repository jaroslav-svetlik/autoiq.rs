<?php

// Reviewed source notes: storage/app/editorial/private/2026-11-10-batch-manifest.md
$decision = static function (string $scope): string {
    return <<<TEXT

## Dokumenti, radionica i odluka

$scope Račun vredi kada povezuje VIN, datum, kilometražu i stvarno izveden rad. Niz doslednih zapisa ne obećava savršen automobil, ali odvaja potvrđeno održavanje od pitanja bez odgovora. Zato se beleže oba ključa, datum guma, poslednji redovan servis i svaki dokument koji se može povezati sa konkretnim vozilom. Opšta izjava o urednom održavanju nije zamena za podatak koji radionica može proveriti.

Nezavisna radionica pregled vodi istim redom: identitet izvedbe, hladan start, normalna vožnja, karoserija, dizalica i dokumentacija. Pisani nalaz treba da razdvoji bezbednosne stavke, potrošne delove i pitanja za dodatnu dijagnostiku. Tako se isti kriterijum zadržava i kada dva oglasa imaju različitu boju, opremu ili naslovnu cenu. Simptom se opisuje sa okolnostima u kojima se pojavio, a ne pretvara se u parking-dijagnozu.

Posle vožnje proveravaju se lampice, svetla, ventilator, klima, brisači, podizači, zaključavanje i zatvaranje vrata i gepeka koje konkretan automobil zaista ima. Na dizalici se gledaju pragovi, tačke dizanja, kočioni vodovi, manžetne, opruge, amortizeri, izduv, donje zaštite i vidljivi tragovi tečnosti. Gume, felne i geometrija čitaju se zajedno. Različit paket opreme ili jedna uredna fotografija ne menjaju taj redosled.

Nastavak ima smisla kada identitet, dokumenti, hladan start i nalaz radionice pričaju istu priču. Potvrđene potrošne stavke mogu biti osnova za predračun i pregovor. Odbijen VIN, hladan start ili pregled na dizalici važniji su od niske cene, jer ostavljaju neprovereno ono što se kupuje. Razumna odluka je kupovina proverljivog primerka, pregovor zasnovan na nalazu ili odustajanje bez žurbe.
TEXT;
};

$comparison = <<<'TEXT'
Peugeot 208 prve generacije 1.2 VTi i Hyundai i20 GB 1.25 mogu delovati kao slični gradski benzinski hečbekovi, ali poređenje vredi samo za tačno potvrđene ručne izvedbe. Peugeotov atmosferski trocilindraš ima 1.199 cm3, 60 kW odnosno 82 KS i petostepeni ručni menjač. Hyundai 1.25 Kappa ima 1.248 cm3, 62 kW odnosno 84 KS i petostepeni ručni menjač. Automatik, dizel, turbobenzin i druga snaga ne pripadaju ovom poređenju. VIN, saobraćajna dozvola i računi moraju potvrditi motor i prenos pre procene cene.

## Dva atmosferska motora traže hladan pregled

Pre paljenja gledaju se nivo ulja i rashladne tečnosti, vidljivi spojevi, stanje akumulatora i upozoravajuće lampice. Hladan rad treba da bude miran, bez dima, jakog mirisa goriva ili aktivnog upozorenja. Na umerenoj ruti prati se prihvatanje gasa, stabilnost ler-gasa nakon zagrevanja i svaka ponovljiva vibracija. Kod oba motora važnije je zabeležiti uslov u kome se zvuk pojavio nego preko kratkog susreta odrediti deo za zamenu.

## Pet brzina i kvačilo proveravaju se u vožnji

Ručica oba petostepena menjača prolazi kroz sve stepene pri polasku, međuubrzanju, blagom usponu i usporavanju. Kvačilo mora da odvaja predvidljivo bez proklizavanja ili izražene vibracije. Kratak krug bez promene brzina nije dovoljan za zaključak o prenosu. Račun za raniji rad ima težinu samo ako pripada istom VIN-u i navodi datum, kilometražu i obim rada. Naziv motora iz oglasa nije dovoljan, jer se izvedbe razlikuju.

## Kabina i karoserija rešavaju praktičnu razliku

Kod 208 proveravaju se položaj sedenja, komande, vidljivost i gepek, dok kod i20 ista pitanja obuhvataju prostor, vrata, podnicu i funkciju opreme koju primerak stvarno ima. Zatim se gledaju zazori panela, ton laka, rubovi vrata, datumi stakala i tragovi vlage u gepeku. Popravljen panel nije presuda, ali zaslužuje merenje laka i objašnjenje. Ventilator, klima, podizači, brisači, svetla i zaključavanje proveravaju se pojedinačno.

## Preporuka prati stanje, ne oznaku na maski

208 ima smisla kada su 1.199 cm3, 82 KS i pet brzina potvrđeni, a pregled pokaže uredan hladan rad i jasnu dokumentaciju. i20 ima smisla kada su 1.248 cm3, 84 KS i pet brzina potvrđeni uz isti nivo dokaza i uredan nalaz podvozja. Kada su oba primerka jednako proverljiva, odluka može pratiti prostor, položaj sedenja i svakodnevnu rutu. Kada nisu, prednost ima primerak koji dozvoljava potpun pregled, bez obzira na opremu ili naslovnu cenu.

## Plan prvog meseca ne sme biti skriven

Pre ugovora za svaki automobil posebno se upisuju datum poslednjeg potvrđenog redovnog servisa, stanje pneumatika, preostale tečnosti, broj ključeva i stavke koje radionica nije mogla da potvrdi. To nije spisak navodnih kvarova, već granica između poznatog i nepoznatog troška. Ako jedan primerak ima predračun za jasno opisanu potrošnu stavku, on može biti predmet pregovora. Ako drugi nema VIN-povezane dokumente ili dozvolu za pregled, razlika u traženoj ceni ne može se pošteno svesti na nekoliko desetina konjskih snaga.

Na kraju se proverava i da li su svi podaci iz oglasa saglasni sa vozilom pred pregledom. Neslaganje boje, snage, prenosa ili godine prve registracije ne rešava se pretpostavkom. Ono mora dobiti dokumentovano objašnjenje pre bilo kakve kapare.
TEXT;
$comparison .= "\n\n".$decision('Ovo poređenje važi samo za Peugeot 208 I 1.2 VTi 82 i Hyundai i20 GB 1.25 sa petostepenim ručnim menjačem.');

$rio = <<<'TEXT'
Kia Rio UB sa benzinskim 1.25 CVVT i petostepenim ručnim menjačem mora se kupovati kao precizno potvrđena izvedba. Četvorocilindarski motor ima 1.248 cm3, 62 kW odnosno 84 KS, a nije isti automobil kao 1.4, CRDi ili automatik. VIN, saobraćajna dozvola i računi prvo potvrđuju motor i prenos. Tek tada oprema, kilometraža i cena mogu dobiti stvarni kontekst.

## Hladan motor postavlja početnu tačku

Pre paljenja proveravaju se tečnosti, spojevi, akumulator i lampice. Motor treba da se pokrene uredno i da se prati do radne temperature bez dima, upozorenja ili ponovljivog nepravilnog rada. Na bezbednoj ruti beleži se odziv na gas i svaka vibracija uz okolnosti vožnje. Ne određuje se kvar po jednoj fotografiji motora niti se automobil nasilno opterećuje da bi se izazvao simptom. Cilj je dati radionici proverljivu belešku.

## Ručni menjač i kvačilo traže celu rutu

Svih pet brzina proverava se pri polasku, umerenoj vožnji, blagom usponu i usporavanju. Kvačilo se procenjuje kroz predvidljivo odvajanje, bez grubih proba na mestu. Dokumentacija o ulju, svećicama ili ranijim radovima mora biti vezana za isti VIN. Opšta servisna tvrdnja ne zamenjuje račun. Ako se otpor ručice, zvuk ili vibracija ponavlja, zapisuje se brzina, temperatura i opterećenje umesto da se unapred proglašava uzrok.

## Karoserija i oprema ne smeju ostati pretpostavka

Pregled obuhvata zazore panela, nijansu laka, stakla, rubove vrata, pragove i podnicu gepeka. U kabini se proveravaju pojasevi, ventilator, klima, podizači, brisači, svetla i zaključavanje. Različiti paketi opreme ne dozvoljavaju zaključivanje prema drugom Riju iz oglasa. Svaka funkcija koju konkretan primerak ima mora raditi. Na dizalici se zatim gledaju kočioni vodovi, opruge, amortizeri, manžetne, izduv i tragovi tečnosti.

## Kada Rio 1.25 zaslužuje nastavak

Nastavak ima smisla kada su 1.248 cm3, 84 KS i petostepeni ručni prenos potvrđeni, hladan start uredan, a radionica ne pronađe otvoreno bezbednosno pitanje. Potrošni radovi mogu dobiti predračun i postati osnova pregovora. Nejasan identitet, zatvorena servisna priča ili odbijen pregled na dizalici razlog su za odustajanje. Ovaj savet se ne prenosi na dizel, 1.4 ni automatsku izvedbu.

## Prvi servis treba unapred ograničiti

Pre dogovora se upisuju datum poslednjeg potvrđenog održavanja, stanje guma, oba ključa i funkcije opreme koje nisu prošle proveru. Takva beleška ne proglašava automobil lošim, već sprečava da se uredna kabina ili kratak utisak iz vožnje zamene za plan troškova. Kada radionica navede potrošnu stavku, potreban je obim rada i predračun. Kada je pitanje ostalo otvoreno, ono ostaje otvoreno i u pregovoru. Rio se poredi sa drugim kandidatom samo ako isti postupak može biti završen bez prečice.

Fotografije motora, enterijera ili podvozja mogu pomoći pripremi pitanja, ali ne zamenjuju pregled uživo. Posebno se ne poredi stanje drugog primerka istog godišta sa vozilom koje je pred radionicom. Različito tržište, oprema i način korišćenja menjaju detalje. Zato se zaključak zapisuje samo na osnovu potvrđenog Rio UB 1.25, ne na osnovu opšteg utiska o modelu.

Jasan zapis ostaje koristan i posle kupovine, za naredni servis i planiranje budžeta.
TEXT;
$rio .= "\n\n".$decision('Vodič se odnosi samo na Kia Rio UB 1.25 CVVT od 1.248 cm3 i 62 kW sa petostepenim ručnim menjačem.');

$sandero = <<<'TEXT'
Dacia Sandero II sa benzinskim 1.2 16V i petostepenim ručnim menjačem treba razlikovati od TCe, dizela, automatizovanog prenosa i novijih motora. Atmosferski četvorocilindraš ima 1.149 cm3, 55 kW odnosno 75 KS. VIN, saobraćajna dozvola i računi proveravaju baš tu kombinaciju pre nego što se oceni jednostavna oprema, kilometraža ili tražena cena.

## Identitet i hladan start dolaze pre utiska

Pre starta proveravaju se nivo tečnosti, vidljivi spojevi, stanje akumulatora i instrumenti. Hladan motor treba da radi mirno bez dima ili aktivnog upozorenja. Tokom normalne vožnje prate se odziv na gas, promena ponašanja pri radnoj temperaturi i svaki ponovljiv zvuk. Simptom dobija opis sa uslovima vožnje za radionicu. Ne rastavlja se deo niti se zaključuje da je zamena neophodna bez pregleda.

## Pet brzina i kočnice proveravaju se bez prečica

Ručica prolazi kroz svih pet stepena pri polasku, međuubrzanju i usporavanju. Kvačilo se ocenjuje kroz vožnju, ne naglim pokušajem na mestu. Na bezbednoj ruti prati se pravolinijsko ponašanje i kočenje bez tumačenja svakog zvuka kao kvara. Radionica zatim na dizalici proverava kočione vodove, diskove ili doboše prema stvarnoj izvedbi, opruge, amortizere, manžetne, izduv i donje zaštite. Gume se gledaju uz felne i geometriju.

## Karoserija i praktična oprema nose sopstveni trošak

Pregledaju se zazori, ton laka, datumi stakala, rubovi vrata, pragovi i zatvaranje gepeka. U kabini se ispituju pojasevi, ventilator, klima ako postoji, podizači, brisači, svetla i zaključavanje. Osnovniji paket opreme nije nedostatak ako ono što vozilo ima uredno radi, ali ni uredna plastika ne može zameniti pregled podvozja. Vlaga ispod podnice i neobjašnjeni tragovi na tačkama dizanja zaslužuju dodatno pitanje.

## Preporuka za Sandero 1.2 16V ručni

Sandero zaslužuje nastavak kada VIN potvrdi 1.149 cm3, 75 KS i pet brzina, kada je hladan rad uredan i radionica može završiti pregled bez otvorenog bezbednosnog pitanja. Jasne potrošne stavke mogu ući u plan prvog servisa. Odbijen pregled, neusaglašeni dokumenti ili nejasan prenos znače da niska cena ne rešava nepoznatu istoriju. Vodič ne važi za turbo i automatizovane izvedbe.

## Skroman paket ne sme prikriti otvorena pitanja

Sandero se ne ocenjuje po tome koliko dodataka ima, već po tome da li su motor, prenos, karoserija i podvozje proverljivi. Pre ugovora zapisuju se datum poslednjeg potvrđenog rada, oba ključa, stanje pneumatika i funkcije koje nisu proverene. Potrošni rad sa jasnim nalazom može biti osnova za plan prvog meseca. Pitanje koje radionica nije mogla da proveri nije razlog da se izmisli kvar, ali ne sme postati besplatna stavka zato što je oglasna cena privlačna. Taj redosled čuva poređenje sa drugim kandidatom realnim.

Oznaka 1.2 na poklopcu ili u oglasu nije dovoljna kada dokumenti ne potvrđuju snagu i prenos. Ako je bilo kakav podatak neusaglašen, pregled se zaustavlja dok se identitet ne razjasni. Tek potom radionica može smisleno povezati rezultate hladnog starta, vožnje i dizalice sa pravim motorom. Time se izbegava da savet za drugi Sandero postane zamena za činjenice konkretnog primerka.

Uredan zapis pomaže i planiranju prvog servisa nakon kupovine.
TEXT;
$sandero .= "\n\n".$decision('Vodič važi samo za Dacia Sandero II 1.2 16V od 1.149 cm3 i 55 kW sa petostepenim ručnim menjačem.');

$inspection = <<<'TEXT'
Pregled zupčastog kaiša polovnog automobila počinje identitetom motora i dokazima, a ne nagađanjem prema godini proizvodnje. Isti model može imati lanac, kaiš, različit interval ili raniji rad koji se ne vidi spolja. VIN, kod motora i račun određuju šta se tačno proverava. Cilj je odvojiti potvrđen rad od pretpostavke i organizovati pregled bez rastavljanja na parkingu.

## Prvo se traži trag stvarno izvedenog rada

Račun treba da navede VIN ili registarsku oznaku, datum, kilometražu i obim posla. Stavka koja samo kaže servis bez opisa nije isto što i dokumentovan rad na pogonu razvoda. Oznaka radionice, delovi i sledeći plan mogu dati kontekst, ali ne menjaju činjenicu da se vozilo mora identifikovati. Ako trag nije dostupan, to ostaje otvoreno pitanje za predračun, a ne dokaz da je rad obavljen ili da je kvar siguran.

## Hladan start i vožnja ne potvrđuju interval

Pre paljenja gledaju se dostupni nivoi tečnosti, vidljivi spojevi i lampice. Hladan start i normalna vožnja beleže ponašanje motora bez pokušaja da se zvukom proceni stanje kaiša. Zvuk, curenje ili nepravilnost zapisuje se sa temperaturom i režimom vožnje. Nema nasilnog opterećivanja niti skidanja poklopca na parkingu. Pregled služi da radionica zna šta treba bezbedno proveriti.

## Radionica određuje pristup i obim

Radionica na osnovu identiteta motora određuje da li je pregled dostupan i koji dokument ili deo ima smisla proveriti. Vidljivi tragovi ulja ili rashladne tečnosti, stanje pomoćnog pogona i prostor oko motora mogu biti relevantni, ali nisu samostalna presuda. Pisani nalaz treba da razlikuje potvrđen dokaz, preporučen preventivni rad i dodatnu dijagnostiku. Time se izbegava da se svaka nepoznata stavka pretvori u hitnu i neodređenu cenu.

## Odluka čuva budžet od pretpostavki

Nastavak je razuman kada je motor potvrđen, dokumentacija dosledna i radionica može dati jasan plan. Potvrđen rad ili precizan predračun mogu ući u pregovor. Odbijanje VIN-a, dokumenta bez veze sa vozilom ili zabrana pregleda ostavljaju osnovno pitanje neproverenim. Tada je odustajanje sigurnija odluka od oslanjanja na obećanje iz oglasa.

## Trošak se navodi samo kada je obim poznat

Preventivni rad ima smisla u budžetu tek kada radionica potvrdi motor, potrebne delove i obim pristupa. Bez toga se ne iznosi zamišljena cena niti se obećava da je rizik mali. Jasna dokumentacija može smanjiti nepoznanicu, a odsustvo dokaza može opravdati dodatni pregled ili odustajanje. Tako odluka ne zavisi od jedne nalepnice pod haubom, već od podataka koje je moguće povezati sa konkretnim automobilom.
TEXT;
$inspection .= "\n\n".$decision('Pregled razvoda važi samo za motor identifikovan VIN-om i dokumentima konkretnog automobila.');

$market = <<<'TEXT'
Tržišna analiza oglasa polovnih automobila sa različitom kilometražom počinje činjenicom da broj na instrument tabli nije samostalan dokaz istorije. Dva oglasa iste generacije mogu imati drugačiji motor, menjač, tržište porekla, broj vlasnika i obim održavanja. Cilj nije pogoditi stvarnu kilometražu iz fotografije, već uporediti proverljive tragove bez pretvaranja sumnje u optužbu.

## Identitet oglasa mora biti potpun

Za svaki kandidat odvojeno se beleže generacija, karoserija, motor, snaga, menjač, VIN, datum prve registracije, broj ključeva i dokumenti koji postoje. Saobraćajna dozvola i servisni računi imaju veću težinu kada se podaci podudaraju. Fotografija volana, pedala ili sedišta može otvoriti pitanje, ali sama ne dokazuje broj kilometara. Različite specifikacije ne smeju se porediti samo po istaknutoj cifri.

## Zapisi se čitaju kao niz, ne kao jedan pečat

Datumi, kilometraže i obim radova porede se kroz više računa, tehničke preglede i dostupne zapise. Jedan uredan račun je koristan, ali ne zatvara istoriju. Nelogičnost se beleži i proverava, bez izmišljanja uzroka. VIN-povezan zapis i objašnjenje radionice daju bolju osnovu od tvrdnje da je automobil malo vožen. Ako postoje praznine, one ostaju u početnom riziku i budžetu.

## Stanje vozila mora potvrditi ili osporiti priču

Hladan start, normalna vožnja, karoserija i dizalica pregledaju se nezavisno od deklarisane kilometraže. Gume, kočnice, podvozje, curenja i oprema ne dobijaju ocenu iz broja oglasa. Radionica u pisanom nalazu odvaja bezbednost, potrošne radove i dodatnu dijagnostiku. Tako se za svaki automobil dobija ista struktura podataka, čak i kada je jedan oglas mnogo bogatiji fotografijama.

## Cena dolazi tek posle dokaza

Niža kilometraža može imati vrednost samo uz dosledne dokumente i stanje koje ne otvara nova pitanja. Veći broj kilometara sa jasnim računima i dozvoljenim pregledom može biti proverljiviji od privlačnijeg oglasa bez VIN-a. Nastavak i pregovor imaju smisla kada dokumenti i nalaz podržavaju priču. Kada osnovni dokazi nisu dostupni, odustajanje je racionalnije od kupovine obećanja.

## Uporedivi oglasi koriste istu tabelu pitanja

Za svaki kandidat beleže se ista polja: tačna izvedba, dostupni dokumenti, hladan start, rezultat vožnje, nalaz dizalice, poznati prvi radovi i otvorena pitanja. Tako se izbegava da jedan automobil dobije prednost zato što ima duži opis ili više fotografija. Cena je poslednje polje, jer dobija smisao tek kada su izvori podataka uporedivi. Nepotvrđena kilometraža ne postaje ni dokaz prevare ni razlog za popust bez dodatnog nalaza.
TEXT;
$market .= "\n\n".$decision('Ova analiza poredi dokumentovane tragove i stanje konkretnog polovnog automobila, ne broj iz oglasa izolovano.');

return [
    ['title'=>'Peugeot 208 1.2 VTi ili Hyundai i20 1.25: poređenje polovnjaka','slug'=>'peugeot-208-12-vti-hyundai-i20-gb-125-polovni-poredjenje','category'=>'Poređenje modela','excerpt'=>'Peugeot 208 1.2 VTi i Hyundai i20 1.25 porede se kao precizne ručne benzinske izvedbe.','content'=>$comparison,'highlights'=>['Peugeot 1.2 VTi ima 1.199 cm3, 82 KS i pet brzina.','Hyundai i20 1.25 ima 1.248 cm3, 84 KS i pet brzina.','VIN, radionica i dokumenti odlučuju pre cene.'],'tags'=>['Peugeot 208','Hyundai i20 GB','ručni menjač'],'meta_title'=>'Peugeot 208 1.2 VTi ili Hyundai i20 1.25','meta_description'=>'Poređenje Peugeot 208 1.2 VTi i Hyundai i20 1.25 za kupovinu polovnjaka.','palette'=>['#1e3a5f','#64748b','#f8fafc']],
    ['title'=>'Kia Rio UB 1.25 ručni: vodič za polovan primerak','slug'=>'kia-rio-ub-125-rucni-polovni-vodic','category'=>'Kupovina polovnjaka','excerpt'=>'Kia Rio UB 1.25 ručni proverava se kroz tačan motor, vožnju i nalaz radionice.','content'=>$rio,'highlights'=>['1.25 CVVT ima 1.248 cm3, 62 kW i 84 KS.','Ručni menjač ima pet brzina.','Dizalica i VIN-povezani računi dolaze pre cene.'],'tags'=>['Kia Rio UB','1.25 CVVT','ručni menjač'],'meta_title'=>'Kia Rio UB 1.25 ručni: vodič','meta_description'=>'Kako proveriti Kia Rio UB 1.25 CVVT sa ručnim menjačem.','palette'=>['#14532d','#64748b','#f8fafc']],
    ['title'=>'Dacia Sandero II 1.2 16V ručni: vodič za polovan primerak','slug'=>'dacia-sandero-ii-12-16v-rucni-polovni-vodic','category'=>'Kupovina polovnjaka','excerpt'=>'Dacia Sandero II 1.2 16V ručni bira se po potvrđenoj izvedbi i nalazu podvozja.','content'=>$sandero,'highlights'=>['1.2 16V ima 1.149 cm3, 55 kW i 75 KS.','Ručni menjač ima pet brzina.','Pregled podvozja odvaja potrošnju od bezbednosti.'],'tags'=>['Dacia Sandero II','1.2 16V','ručni menjač'],'meta_title'=>'Dacia Sandero II 1.2 16V ručni: vodič','meta_description'=>'Kako proveriti Dacia Sandero II 1.2 16V sa ručnim menjačem.','palette'=>['#7c2d12','#64748b','#f8fafc']],
    ['title'=>'Zupčasti kaiš polovnog auta: pregled dokaza pre kupovine','slug'=>'zupcasti-kais-polovni-auto-pregled-dokazi','category'=>'Provera vozila','excerpt'=>'Zupčasti kaiš proverava se kroz identitet motora, račune i nezavisnu radionicu.','content'=>$inspection,'highlights'=>['VIN i kod motora određuju šta se proverava.','Račun mora vezati datum, kilometražu i rad za vozilo.','Radionica odvaja dokaz, plan i dodatnu dijagnostiku.'],'tags'=>['zupčasti kaiš','pregled polovnjaka','servisna istorija'],'meta_title'=>'Zupčasti kaiš polovnog auta: vodič za pregled','meta_description'=>'Kako proveriti dokaze o zupčastom kaišu pre kupovine polovnog auta.','palette'=>['#7f1d1d','#475569','#f8fafc']],
    ['title'=>'Kilometraža u oglasu polovnog auta: tržišna analiza dokaza','slug'=>'kilometraza-oglas-polovni-auto-trzisna-analiza-dokazi','category'=>'Analiza tržišta','excerpt'=>'Kilometraža u oglasu vredi tek uz VIN, dokumente, stanje i nezavisan pregled.','content'=>$market,'highlights'=>['Broj na tabli nije samostalan dokaz istorije.','Zapisi se čitaju kao niz, ne kao jedan pečat.','Cena dolazi posle identiteta, stanja i nalaza.'],'tags'=>['kilometraža','tržišna analiza','oglasi polovnjaka'],'meta_title'=>'Kilometraža polovnog auta: tržišna analiza','meta_description'=>'Kako proveriti kilometražu u oglasu polovnog automobila kroz dokumente i stanje.','palette'=>['#7c2d12','#64748b','#f8fafc']],
];
