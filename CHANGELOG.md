# Changelog

## [0.1.235] - 2026-12-11

- Added the reviewed December 11 create-only batch: Fiat 500 versus Micra K13, Citroen C3 II, Mitsubishi Space Star, imported-vehicle document inspection and origin-evidence market analysis.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## [0.1.234] - 2026-12-07

- New `/uvoz-automobila` hub: import steps (VIN and documents, transport and customs, homologation, registration, total cost) without guessed amounts, the strongest country guides, and all indexable country guides grouped by region. Linked from the footer, sitemap and every import guide.
- Duplicate country guides (Sweden, Slovenia, Portugal, Malta) now 301 to the stronger guide; 23 templated guides for distant markets with at most 3 Search Console impressions in 3 months are `noindex` and left out of the sitemap and hub (`App\Support\Seo\ImportGuides`). No schema migration.

## [0.1.233] - 2026-12-07

- `/uporedi`: Serbian count agreement in the title and intro ("161 poređenje", not "161 poređenja"). No schema migration.

## [0.1.232] - 2026-12-07

- New `/uporedi` page ("Uporedi automobile"): pick two models and get the AutoIQ comparison article for them, or each model's comparisons when there is no direct one. Built from published "Poređenje modela" posts; car names in titles are normalised to model families (brand + model, without engine/generation codes).
- Lists popular comparisons (models with landing pages) and all comparisons grouped by vehicle type; links to model landing pages. Indexable without parameters, `noindex` with a selection, canonical `/uporedi`.
- Linked from the header, mobile menu, footer, sitemap and from every comparison article. No schema migration.

## [0.1.231] - 2026-12-07

- Equipment filter ignores nested arrays sent by crafted Livewire/URL requests instead of failing with "Array to string conversion" (500).
- Crafted Livewire updates that target file uploads or missing public properties now get 400 and are logged as warnings instead of 500 errors. No schema migration.

## [0.1.230] - 2026-12-07

- Search Console CTR: new home page title and description (only the unfiltered home page; `/oglasi` and filtered views keep their titles).
- Updated meta overrides for the "do 10.000 evra" and automatic-gearbox guides; blog article title suffix shortened from "| AutoIQ Blog" to "| AutoIQ". No schema migration.
- Security: laravel/framework 13.40.0 -> 13.45.0 and Symfony 8.1 patch releases (http-kernel, routing, mailer, html-sanitizer and related) to clear 22 composer audit advisories. Symfony stays on 8.1.

## [0.1.229] - 2026-11-29

- Added the reviewed November 29 create-only batch: Fiat 500 versus Micra K13, Citroen C3 II, Mitsubishi Space Star, imported-vehicle document inspection and origin-evidence market analysis.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## [0.1.228] - 2026-11-11

- Added the reviewed November 11 create-only batch: Peugeot 208 versus Hyundai i20, Kia Rio UB, Dacia Sandero II, timing-belt evidence inspection and mileage-evidence market analysis.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## [0.1.227] - 2026-11-10

- Added the reviewed November 10 create-only batch: Peugeot 208 versus Hyundai i20, Kia Rio UB, Dacia Sandero II, timing-belt evidence inspection and mileage-evidence market analysis.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## 2026-11-08: Compatible Composer maintenance

Updated production Composer lock.

- 21 package updates, Laravel v13.38.0 to v13.40.0.
- Existing composer.json requirements and PHP platform retained; no major package upgrades or database migrations.
- Production source and npm locks preserved; isolated build, existing tests and candidate/public health gates passed (OK (139 tests, 5123 assertions)). Full locked Composer audit reports no advisories or abandoned packages.
- Before lock SHA-256: `20b83b0fa5e1552d384e354334b3e0f22f790ae3c8efded67b2a731b1b917df9`.
- After lock SHA-256: `1d88e486bfe3a36f343024658c30aeb5d2a5c6b26ecaddd23410ef84ea9f3380`.

| Package | Previous | Updated |
| --- | --- | --- |
| doctrine/inflector | 2.1.0 | 2.1.1 |
| filp/whoops | 2.18.7 | 2.19.2 |
| guzzlehttp/guzzle | 8.3.0 | 8.3.1 |
| laravel/framework | v13.38.0 | v13.40.0 |
| league/commonmark | 2.10.4 | 2.10.7 |
| nesbot/carbon | 3.15.0 | 3.15.1 |
| nunomaduro/termwind | v2.4.0 | v2.4.1 |
| paragonie/constant_time_encoding | v3.1.3 | v3.1.4 |
| phpseclib/phpseclib | 4.0.2 | 4.0.3 |
| phpunit/phpunit | 12.5.40 | 12.5.43 |
| symfony/console | v8.1.9 | v8.1.11 |
| symfony/css-selector | v8.1.6 | v8.1.10 |
| symfony/finder | v8.1.8 | v8.1.11 |
| symfony/mailer | v8.1.7 | v8.1.10 |
| symfony/polyfill-intl-grapheme | v1.43.0 | v1.43.3 |
| symfony/process | v8.1.9 | v8.1.10 |
| symfony/service-contracts | v3.7.3 | v3.8.1 |
| symfony/string | v8.1.9 | v8.1.10 |
| symfony/translation | v8.1.5 | v8.1.11 |
| symfony/translation-contracts | v3.7.1 | v3.8.1 |
| vlucas/phpdotenv | v5.7.0 | v5.8.0 |

## [0.1.225] - 2026-11-07

- Added the reviewed November 7 create-only batch: Golf VII versus cee'd JD, Clio IV TCe, Fiesta Mk7 1.25, manual-transmission inspection and equipment-evidence analysis.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## [0.1.224] - 2026-11-04

- Added the reviewed November 4 create-only batch: Swift versus Mazda2, Civic IX, Citigo, suspension inspection and evidence-led advert comparison.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## [0.1.223] - 2026-11-03

- Updated the locked development-only `follow-redirects` package from 1.16.1 to 1.16.2 to clear GHSA-mrwp-f3q8-3g9p in the release audit. No application API, schema or migration change is required.

## [0.1.222] - 2026-11-03

- Added the reviewed November 3 create-only batch: Verso-S versus Jazz, Mazda2 DJ, Punto Evo, brake inspection and mileage-evidence analysis.
- Added five visually reviewed 1280x720 WebP editorial covers. No schema migration or compatibility change is required.

## [0.1.221] - 2026-10-29

- Updated the locked Symfony MIME dependency from 8.1.7 to 8.1.10, with its required mbstring polyfill update, to clear the production deployment audit.
- No application migration or editorial compatibility change is required.

## [0.1.220] - 2026-10-29

- Added the reviewed October 29 create-only batch: i20 versus Swift, Tipo 1.4, Polo 6R 1.4, cooling-system inspection and first-service evidence analysis.
- Added five reviewed 1280x720 WebP editorial covers; no migration or compatibility change is required.

## [0.1.219] - 2026-10-28

- Added the reviewed October 28 create-only batch: Focus versus Astra, Fabia MPI, Adam, paint-thickness inspection and evidence-based advert comparison.
- Added five reviewed 1280x720 WebP editorial covers; no migration or compatibility change is required.

## [0.1.218] - 2026-10-26

- Added the reviewed October 26 create-only batch: Panda versus i10, Rio MPI, C-Elysee VTi, VIN mismatch inspection and service-history evidence analysis.
- Added five reviewed 1280×720 WebP editorial covers. The local Windows runtime now exposes PHP 8.4 to the original Bash gate.

## [0.1.216] - 2026-10-24

- Added the reviewed October 24 create-only batch: 308 versus i30, Auris Valvematic, Rapid MPI, auxiliary-belt inspection and fresh-import advert analysis.
- Added five reviewed 1280×720 WebP editorial covers; local publication safeguards remain ignored and uncommitted.

## [0.1.215] - 2026-10-22

- Added the reviewed October 22 create-only batch: Jazz versus Splash, Mégane III, ix20, clutch-symptom inspection and first-owner advert analysis.
- Added five reviewed 1280×720 WebP editorial covers; local publication safeguards remain ignored and uncommitted.

## [0.1.214] - 2026-10-21

- Added the reviewed October 21 create-only batch: Mazda2 versus Polo, Verso-S, cee’d JD, cabin-moisture inspection and winter-wheel value analysis.
- Added five reviewed 1280×720 WebP editorial covers; local publication safeguards remain ignored and uncommitted.

## [0.1.213] - 2026-10-20

- Added the reviewed October 20 create-only batch: Fiesta versus Corsa, Clio IV TCe, Jazz GK i-VTEC, tyre-wear inspection and service-history value analysis.
- Added five reviewed 1280×720 WebP editorial covers; local publication safeguards remain ignored and uncommitted.

## [0.1.212] - 2026-10-19

- Added the reviewed October 19 create-only batch: Fabia III versus Yaris XP130, Fabia III MPI, Rio YB MPI, VIN identity mismatch and service-history evidence.
- Added five reviewed 1280×720 WebP editorial covers; local publication regressions remain ignored and uncommitted.

## [0.1.211] - 2026-10-18

- Added the reviewed October 18 create-only batch: Astra K versus Auris E180, Astra K 1.4, Note E12 1.2, clutch-pedal diagnosis and comparable-advert analysis.
- Added five reviewed 1280×720 WebP editorial covers; local publication regressions remain ignored and uncommitted.

## [0.1.210] - 2026-10-17

- Added the reviewed October 17 create-only batch: Focus Mk4 versus Ceed CD, i30 PD 1.4 MPI, Mégane IV Grandtour 1.6 SCe, luggage-well water inspection and VIN-first advert review.
- Added five reviewed 1280×720 WebP editorial covers; local publication regressions remain ignored and uncommitted.

## [0.1.208] - 2026-10-16

- Mark reviewed daily batches explicitly so their editorial voice is an exact no-op while the frozen legacy catalog remains compatible with its historical migration behavior.

## [0.1.207] - 2026-10-16

- Removed the destructive legacy editorial voice substitution and restored the reviewed October 15 wording.
- Added a locked, hash-checked, journaled repair command scoped only to the five existing October 15 article rows; publication identity and covers remain immutable.

## [0.1.206] - 2026-10-15

- Added the reviewed five-article daily batch: Kamiq versus Captur II, Tipo sedan 1.4 95, Jazz GK 1.3 i-VTEC, uneven tyre-wear inspection and first-keeper offer analysis.
- Added five corresponding 1280×720 WebP editorial covers; local publication safeguards remain ignored and uncommitted.

## [0.1.205] - 2026-10-14

- Added five researched articles: Sandero III versus i20 BC3, early Scala TSI 95, Swift K12C Dualjet, TPMS warning diagnosis and Euro NCAP ratings in used-car offers.
- Reviewed five generation-specific or topic-specific editorial covers and verified full rendered content and publication safeguards with ignored local tests.
- Recorded the owner's requirement that every daily batch must reach actual publication and complete public verification in the same execution.

## [0.1.204] - 2026-10-13

- Added five independently researched articles: Clio V versus Ibiza KJ, manual Yaris XP210, early Micra K14 0.9, wheel-noise diagnosis, and Toyota Provereno versus Relax offer comparison.
- Reviewed generation-specific cover illustrations and verified complete rendered copy, publication safeguards and private journal behavior with ignored local tests.

## [0.1.203] - 2026-10-10

- Corrected public acceptance verification to render only the model's content field, excluding research-only palette metadata; verified all 95 public body blocks, five WebPs and sitemap entries.

## [0.1.202] - 2026-10-10

- Added five reviewed articles covering Corolla sedan versus Mazda3 BP, Civic IX 1.8, Karoq 1.0 TSI, ADAS calibration and used-EV battery evidence.
- Added a reusable create-only daily publisher with editorial validation, unchanged voice checks, real WebP decoding, a five-per-day guard, a publication lock and persistent affected-row journals.
- Kept new editorial regressions local and ignored; documented the complete publish-and-verify workflow and automatic resumption requirements.
- Fixed the article route's publication-time boundary to match the public catalog; added exact visible-block, WebP and sitemap acceptance checks.

## [0.1.201] - 2026-10-06

- Rewrote the five existing October 6 articles with researched, model-specific Serbian editorial copy, corrected generation/transmission distinctions, and separately rendered sections; preserved existing URLs, publication timestamps and WebP covers.
- Added an enforced five-post/category/word-count/structure gate and regressions that reject truncated drafts, swallowed paragraphs and legacy filler, and verify unchanged editorial transformation and full public rendering.

## [0.1.200] - 2026-10-06

- Added the daily five-post editorial batch: SX4 S-Cross versus Duster, Mazda 3 BM, Opel Meriva B, A/C compressor inspection, and Euro 5 versus Euro 6 market guidance.
- Added regression coverage for the expanded 655-post catalog and its five new slugs.

## [0.1.198] - 2026-10-04

- Added the daily five-post editorial batch: Honda Jazz III versus Toyota Verso-S, Nissan Note E12 DIG-S, Škoda Yeti 1.4 TSI manual, tailgate wiring inspection, and North-American-market import conformity.
- Added regression coverage for the expanded 645-post catalog and its five new slugs.

All notable changes to AutoIQ.rs are documented in this file.

This project follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.197] - 2026-10-02

### Changed

- Rewrote the existing Nissan Leopard article as a source-checked F31 buying guide covering character, engine choices, practicality and ownership tradeoffs; retained its original URL, publication date and optimized cover.
- Added regression coverage for editorial transformation, meaningful sections, rendered copy and preservation of the existing article identity and media.

## [0.1.196] - 2026-10-02

### Added

- Added five Serbian Latin used-car buying guides: Honda Ascot Innova versus Toyota Scepter, Mazda Proceed Levante, Nissan Leopard, rear trailing-arm bushings inspection, and Rwanda import due diligence.

## [0.1.195] - 2026-10-01

### Added

- Added five Serbian Latin used-car buying guides: Mitsubishi FTO versus Nissan 200SX, Toyota Voltz, Mitsubishi Libero, engine ground-cable inspection, and Laos import due diligence.

## [0.1.194] - 2026-09-30

### Added

- Added five Serbian Latin used-car buying guides: Toyota Corsa versus Honda Domani, Nissan Bassara, Daihatsu Sonica, lower seat-belt anchorage inspection, and Ecuador import due diligence.

## [0.1.193] - 2026-09-30

### Changed

- Replaced numeric AutoIQ badges with a five-segment meter and position marker on listing cards and detail pages.
- Added an expanded score scale with accessible values and an explanation of the existing scoring factors, preserving the calculation and listing data.

## [0.1.192] - 2026-09-30

### Added

- Added drag-and-drop ordering for new and existing listing photos in one gallery, with a clearly marked cover image and accessible move controls.
- Added a photo drop zone with upload status and preserved ordering when adding or removing photos.

### Changed

- Save the selected photo order with the listing so the first photo is used consistently in search results and the detail gallery.

## [0.1.191] - 2026-09-30

### Changed

- Replaced the shared logo with the latest supplied car-and-brain wordmark, including its “Pametnije do pravog auta.” slogan.
- Adjusted header spacing and footer logo sizing for the taller artwork, and removed the previous footer slogan.

## [0.1.190] - 2026-09-29

### Changed

- Replaced the shared header and footer logo with the latest supplied blue-gradient design, cropped and optimized for responsive display.

## [0.1.189] - 2026-09-29

### Added

- Added dedicated privacy policy and terms of use pages in the shared light design, with contact links and sitemap entries.

### Changed

- Replaced the vehicle brands and sitemap footer links with privacy policy and terms of use links.

## [0.1.188] - 2026-09-29

### Changed

- Show seller names and neutral contact actions on external catalog listings, retaining validated contact links and private import provenance.
- Updated the reviewed catalog to use cropped photos without source watermarks and neutral descriptions, preserving the original media.

## [0.1.187] - 2026-09-29

### Changed

- Replaced contact-page security warnings with helpful guidance about enquiry details, listing links and the reply email address.

## [0.1.186] - 2026-09-29

### Changed

- Replaced the shared header and footer logo with the supplied car-silhouette design, cropped and optimized as WebP with responsive sizing.

## [0.1.185] - 2026-09-29

### Added

- Clearly attribute reviewed external catalog listings to their original site and direct buyer enquiries to the original ad, without showing the import account as a seller or a verified AutoIQ dealer.
- Validate source links and retain existing contact details for ads posted directly on AutoIQ.

## [0.1.184] - 2026-09-29

### Changed

- Removed the decorative “Više od vožnje.” tagline from the listings and blog hero sections.

## [0.1.183] - 2026-09-29

### Added

- Added a reusable, lazy-loaded Tiptap editor for listing descriptions with bold, italic, underline, lists, clear formatting, undo/redo and a visible-text character counter.
- Added server-side HTML sanitization and visible-text validation while preserving legacy plain-text descriptions and clean search/SEO previews.

## [0.1.182] - 2026-09-29

### Added

- Added a three-dot menu to each listing in My Listings with edit, pause, mark as sold, reactivate and delete actions.
- Added clear listing status badges and a styled deletion confirmation dialog with keyboard support.

### Fixed

- Hide paused and sold listings from public browsing and favorites while retaining them for their owners.
- Prevent duplicate new-listing alerts when reactivating listings and price-drop alerts for hidden listings.

## [0.1.181] - 2026-09-29

### Fixed

- Keep price and year range menus open during live filter updates, preserving input focus so both bounds can be entered without reopening the menu.

## [0.1.180] - 2026-09-29

### Changed

- Replaced the text wordmark in the shared header and footer with the supplied AutoIQ.rs logo, cropped and optimized for desktop and mobile layouts.

## [0.1.179] - 2026-09-29

### Changed

- Replaced the oversized related-guide cards inside blog posts with a compact list of linked titles that matches the light design and preserves existing recommendations.

## [0.1.178] - 2026-09-29

### Changed

- Moved listing equipment into its own panel below basic information, grouped by the existing equipment categories.
- Added locally bundled Lucide icons for equipment and vehicle specifications, with responsive layouts for mobile screens.

## [0.1.177] - 2026-09-29

### Changed

- Removed the tagline beside the header logo across application and error pages.

## [0.1.176] - 2026-09-29

### Changed

- Redesigned the site with a shared light theme and made the home page the vehicle catalog, preserving existing search, saved searches, favorites and account workflows.
- Rebuilt listing details with a responsive gallery, seller contacts, vehicle information and related listings; refreshed the blog and remaining application pages.
- Added consistent accessible dropdowns with keyboard navigation, search and Livewire synchronization throughout the site.
- Removed the Marke and Saveti header links and the footer slogan.

## [0.1.175] - 2026-09-29

### Added

- Added five non-duplicate production blog articles covering Toyota ist versus Nissan Tiida Latio, used Mitsubishi Dignity and Daihatsu Tanto Exe buying guidance, brake-hose inspection, and Senegal import due diligence.

## [0.1.174] - 2026-09-28

### Added

- Added five non-duplicate production blog articles covering Mitsubishi Proudia versus Nissan Cima, used Suzuki Alto Lapin and Daihatsu Boon Luminas buying guidance, tire-valve inspection, and Liberia import due diligence.

## [0.1.173] - 2026-09-27

### Added

- Added five non-duplicate production blog articles covering Toyota WiLL Vi versus Nissan Pao, used Suzuki Wagon R Solio and Nissan Moco buying guidance, front subframe inspection, and Gabon import due diligence.

## [0.1.172] - 2026-09-26

### Added

- Added five non-duplicate production blog articles covering Daihatsu Mira Gino versus Subaru Vivio, used Mitsubishi Town Box and Mazda AZ-Offroad buying guidance, inner-rim inspection, and Tunisia import due diligence.

## [0.1.171] - 2026-09-25

### Added

- Added five non-duplicate production blog articles covering Subaru R2 versus Mazda Carol, used Honda Mobilio Spike and Toyota Probox buying guidance, strut-tower inspection, and Eswatini import due diligence.

## [0.1.170] - 2026-09-24

### Added

- Added five non-duplicate production blog articles covering Honda Zest versus Nissan Otti, used Toyota Origin and Nissan Crew buying guidance, spare-wheel-well inspection, and Vanuatu import due diligence.

## [0.1.169] - 2026-09-23

### Added

- Added five non-duplicate production blog articles covering Honda Logo versus Nissan Pino, used Toyota Brevis and Mitsubishi eK-Wagon buying guidance, reverse-light-switch inspection, and Greenland import due diligence.

## [0.1.168] - 2026-09-22

### Added

- Added public ads.txt with the authorized Google AdSense publisher declaration.

## [0.1.167] - 2026-09-22

### Added

- Added five non-duplicate production blog articles covering Mitsubishi Airtrek versus Toyota Kluger, used Toyota Platz and Nissan R'nessa buying guidance, panoramic-roof drain inspection, and Macau import due diligence.

## [0.1.166] - 2026-09-21

### Added

- Added five non-duplicate production blog articles covering Nissan Wingroad versus Toyota Caldina, used Nissan Bluebird Sylphy and Daihatsu Naked buying guidance, fuel-filler-door latch inspection, and Mauritius import due diligence.

## [0.1.165] - 2026-09-20

### Added

- Added five non-duplicate production blog articles covering Toyota WiLL VS versus Nissan Cube Cubic, used Suzuki Kei and Subaru Dex buying guidance, rear torsion-beam mounting inspection, and São Tomé and Príncipe import due diligence.

## [0.1.164] - 2026-09-19

### Added

- Added five non-duplicate production blog articles covering Mazda Lantis versus Nissan Presea, used Toyota Sienta and Mitsubishi Dion buying guidance, temporary tire-repair-kit inspection, and Belize import due diligence.

## [0.1.163] - 2026-09-18

### Added

- Added five non-duplicate production blog articles covering Honda Edix versus Toyota Isis, used Mazda Tribute and Isuzu D-Max buying guidance, windscreen scuttle-drain inspection, and Madagascar import due diligence.

## [0.1.162] - 2026-09-17

### Added

- Added five non-duplicate production blog articles covering Mitsubishi Colt Plus versus Honda Airwave, used Toyota Passo Sette and Mazda Familia Van buying guidance, fuse-box inspection, and Fiji import due diligence.

## [0.1.161] - 2026-09-16

### Added

- Added five non-duplicate production blog articles covering Daihatsu Terios Kid versus Mitsubishi Pajero iO, used Nissan Tino and Honda Capa buying guidance, door-drain inspection, and Cape Verde import due diligence.

## [0.1.160] - 2026-09-15

### Added

- Added five non-duplicate production blog articles covering Honda S-MX versus Mitsubishi RVR, used Toyota Succeed and Nissan Avenir buying guidance, hood-hinge inspection, and Guyana import due diligence.

## [0.1.159] - 2026-09-14

### Added

- Added five non-duplicate production blog articles covering Toyota Sera versus Nissan 180SX, used Mazda Bongo Friendee and Suzuki Cappuccino buying guidance, bump-stop inspection, and Suriname import due diligence.

## [0.1.158] - 2026-09-13

### Added

- Added five non-duplicate production blog articles covering Toyota Cynos versus Mazda Familia Neo, used Honda Orthia and Nissan Rasheen buying guidance, brake-disc splash-shield inspection, and Malta import due diligence.

## [0.1.157] - 2026-09-12

### Added

- Added five non-duplicate production blog articles covering Suzuki XBee versus Daihatsu Thor, used Mazda Laputa and Nissan Figaro buying guidance, spring-seat inspection, and Jordan import due diligence.

## [0.1.156] - 2026-09-11

### Added

- Added five non-duplicate production blog articles covering Honda That’s versus Mitsubishi Toppo, used Toyota Raum and Daihatsu YRV buying guidance, thermostat-housing inspection, and Oman import due diligence.

## [0.1.155] - 2026-09-10

### Added

- Added five non-duplicate production blog articles covering Honda Crossroad versus Isuzu Ascender, used Suzuki Aerio and SEAT Arosa buying guidance, seat-rail mounting inspection, and Nepal import due diligence.

## [0.1.154] - 2026-09-09

### Added

- Added five non-duplicate production blog articles covering Toyota Opa versus Honda Mobilio, used Nissan Prairie and Mitsubishi Freeca buying guidance, tow-hitch mounting inspection, and Bhutan import due diligence.

## [0.1.153] - 2026-09-08

### Added

- Added five non-duplicate production blog articles covering Changan CS35 versus Brilliance V5, used Lifan X60 and Zotye T600 buying guidance, air-conditioner condensate-drain inspection, and Vietnam import due diligence.

## [0.1.152] - 2026-09-07

### Added

- Added five non-duplicate production blog articles covering Mazda Verisa versus Daihatsu Cuore, used SsangYong Tivoli and Tata Nano buying guidance, VIN-identification-plate inspection, and Tajikistan import due diligence.

## [0.1.151] - 2026-09-06

### Added

- Added five non-duplicate production blog articles covering Dodge Nitro versus Jeep Patriot, used Infiniti EX37 and Chevrolet HHR buying guidance, trunk-weatherstrip inspection, and Uzbekistan import due diligence.

## [0.1.150] - 2026-09-05

### Added

- Added five non-duplicate production blog articles covering Subaru SVX versus Mazda MX-6, used Saab 9-2X and Isuzu VehiCROSS buying guidance, interior rear-view-mirror inspection, and Kyrgyzstan import due diligence.

## [0.1.149] - 2026-09-04

### Added

- Added five non-duplicate production blog articles covering Toyota bB versus Scion xB, used Hummer H3 and Acura TSX buying guidance, door-striker inspection, and Kazakhstan import due diligence.

## [0.1.148] - 2026-09-02

### Added

- Added five non-duplicate production blog articles covering Subaru Levorg versus Chery Tiggo 3, used Proton Persona and Great Wall Hover buying guidance, wheel-bolt inspection, and Ukraine import due diligence.

## [0.1.147] - 2026-08-31

### Added

- Added five non-duplicate production blog articles covering Dodge Caliber versus Honda Element, used Mercedes R-Class and Subaru Baja buying guidance, washer-fluid-reservoir inspection, and returned-to-bank vehicle due diligence.

## [0.1.146] - 2026-08-30

### Added

- Added five non-duplicate production blog articles covering Hyundai Veloster versus Kia Pro_Cee'd, used Nissan Murano and Volkswagen Phaeton buying guidance, hood-release-cable inspection, and Liechtenstein import due diligence.

## [0.1.145] - 2026-08-29

### Added

- Added five non-duplicate production blog articles covering Mercedes Citan versus Ford Tourneo Courier, used Mitsubishi Eclipse Cross and Suzuki Jimny buying guidance, battery-tray inspection, and San Marino import due diligence.

## [0.1.144] - 2026-08-28

### Added

- Added five non-duplicate production blog articles covering Hyundai ix55 versus Kia Mohave, used Cadillac BLS and Chrysler Pacifica buying guidance, towing-eye cover inspection, and Azerbaijan import due diligence.

## [0.1.143] - 2026-08-27

### Added

- Added five non-duplicate production blog articles covering Subaru Tribeca versus Mazda CX-9, used Chevrolet Rezzo and Pontiac Vibe buying guidance, engine-mount inspection, and liquidation-estate vehicle due diligence.

## [0.1.142] - 2026-08-26

### Added

- Added five non-duplicate production blog articles covering Fiat Albea versus SEAT Cordoba, used Toyota Picnic and Hyundai Terracan buying guidance, headlight-mount inspection, and inherited-vehicle due diligence.

## [0.1.141] - 2026-08-25

### Added

- Added five non-duplicate production blog articles covering Kia Cadenza versus Hyundai Azera, used Opel Sintra and Mitsubishi Space Wagon buying guidance, headrest-guide inspection, and commission-sale vehicle due diligence.

## [0.1.140] - 2026-08-24

### Added

- Added five non-duplicate production blog articles covering Suzuki X-90 versus Daihatsu Copen, used Daihatsu Feroza and Chrysler Neon buying guidance, seat-belt-label inspection, and operational-leasing vehicle due diligence.

## [0.1.139] - 2026-08-23

### Added

- Added five non-duplicate production blog articles covering Chrysler PT Cruiser versus Mitsubishi Colt CZC, used Lancia Lybra and SsangYong Kyron buying guidance, door-drain inspection, and temporary-export-plate due diligence.

## [0.1.138] - 2026-08-22

### Added

- Added five non-duplicate production blog articles covering Toyota Starlet versus Mazda 121, used Hyundai Coupé and Nissan 100NX buying guidance, tire-pressure-label inspection, and Portuguese import due diligence.

## [0.1.137] - 2026-08-20

### Added

- Added five non-duplicate production blog articles covering Citroën Xantia versus Peugeot 406, used Audi A2 and Rover 45 buying guidance, roof-antenna inspection, and economic-total-loss vehicle due diligence.

## [0.1.136] - 2026-08-19

### Added

- Added five non-duplicate production blog articles covering Fiat Bravo versus Nissan Primera, used Lancia Ypsilon and Volvo S40 buying guidance, sun-visor inspection, and car-sharing fleet due diligence.

## [0.1.135] - 2026-08-18

### Added

- Added five non-duplicate production blog articles covering Tata Indica versus Proton Gen-2, used SsangYong Rodius and Chery Kimo buying guidance, exterior-temperature-sensor inspection, and South Korean import due diligence.

## [0.1.134] - 2026-08-17

### Added

- Added five non-duplicate production blog articles covering Lancia Delta versus Alfa Romeo MiTo, used Opel Antara and Daewoo Tacuma buying guidance, OBD diagnostic-port inspection, and former rent-a-car fleet due diligence.

## [0.1.133] - 2026-08-16

### Added

- Added five non-duplicate production blog articles covering Peugeot 108 versus Škoda Citigo, used Citroën C-Zero and Mitsubishi i-MiEV buying guidance, trailer-socket inspection, and diplomatic-vehicle due diligence.

## [0.1.132] - 2026-08-15

### Added

- Added five non-duplicate production blog articles covering Toyota Paseo versus Mazda MX-3, used Mitsubishi Pajero Pinin and Subaru Justy buying guidance, wheel-arch-liner inspection, and court-auction vehicle due diligence.

## [0.1.131] - 2026-08-14

### Added

- Added five non-duplicate production blog articles covering Ford StreetKa versus Opel Tigra TwinTop, used Lancia Thesis and Isuzu Trooper buying guidance, underbody-protection inspection, and UAE import due diligence.

## [0.1.130] - 2026-08-13

### Added

- Added five non-duplicate production blog articles covering Chrysler Crossfire versus Mercedes SLK, used Citroën C3 Pluriel and Jeep Compass buying guidance, rain-sensor inspection, and Belarusian import due diligence.

## [0.1.129] - 2026-08-12

### Fixed

- Removed remaining plural and possessive buyer-word forms from seeded article bodies and summaries.

## [0.1.128] - 2026-08-12

### Fixed

- Extended the impersonal editorial safeguard to remove every grammatical form of buyer, driver, owner, and seller narrative language from seeded article bodies and summaries.

## [0.1.127] - 2026-08-12

### Changed

- Replaced narrative buyer, driver, owner, and seller phrasing across seeded article bodies and summaries with an impersonal professional automotive editorial style.

## [0.1.126] - 2026-08-12

### Changed

- Rewrote all seeded buyer narratives to use neutral, professional, reader-focused language without fictional personal names, and added editorial and test safeguards that prevent named personas in future articles.

## [0.1.125] - 2026-08-12

### Added

- Added five non-duplicate production blog articles covering Daewoo Nubira versus Kia Shuma, used Fiat Barchetta and Volvo C70 buying guidance, brake-fluid-reservoir inspection, and Moldovan import due diligence.

## [0.1.124] - 2026-08-11

### Added

- Added five non-duplicate production blog articles covering Peugeot 4007 versus Citroën C-Crosser, used Daihatsu Trevis and Renault Avantime buying guidance, exterior-door-handle inspection, and Cypriot import due diligence.

## [0.1.123] - 2026-08-10

### Added

- Added five non-duplicate production blog articles covering Opel Signum versus Citroën C6, used Mitsubishi Grandis and Chrysler Sebring buying guidance, interior-light inspection, and Armenian import due diligence.

## [0.1.122] - 2026-08-09

### Added

- Added five non-duplicate production blog articles covering Kia Magentis versus Hyundai Sonata, used Alfa Romeo GT and Suzuki Splash buying guidance, seat-belt-buckle inspection, and former driving-school vehicle due diligence.

## [0.1.121] - 2026-08-08

### Added

- Added five non-duplicate production blog articles covering Rover 75 versus Chrysler 300C, used Suzuki Wagon R+ and Kia Opirus buying guidance, driver-seat rail inspection, and former taxi vehicle due diligence.

## [0.1.120] - 2026-08-07

### Added

- Added five non-duplicate production blog articles covering Volvo S80 versus Peugeot 607, used Honda Stream and Renault Vel Satis buying guidance, engine-mount inspection, and Georgian import due diligence.

## [0.1.119] - 2026-08-06

### Added

- Added five non-duplicate production blog articles covering Datsun on-DO versus Lada Kalina, used Toyota Verso-S and Opel Meriva B buying guidance, uneven-tire-wear inspection, and demonstrator cars with remaining factory warranty.

## [0.1.118] - 2026-08-05

### Added

- Added five non-duplicate production blog articles covering Volkswagen Eos versus Peugeot 308 CC, used Škoda Yeti and Nissan Evalia buying guidance, windshield-wiper inspection, and Slovenian import due diligence.

## [0.1.117] - 2026-08-04

### Added

- Added five non-duplicate production blog articles covering Subaru Outback versus Volvo XC70, used Chevrolet Trax and Volkswagen Jetta buying guidance, door-check-strap inspection, and Icelandic import due diligence.

## [0.1.116] - 2026-08-03

### Added

- Added five non-duplicate production blog articles covering Lada Vesta versus Dacia Sandero, used Opel Cascada and Daewoo Lacetti buying guidance, rear-window-defroster inspection, and Swedish import due diligence.

## [0.1.115] - 2026-08-02

### Added

- Added five non-duplicate production blog articles covering Saab 9-3 versus Alfa Romeo 159, used Mazda CX-7 and Dodge Journey buying guidance, exhaust-system inspection, and Malta import documentation.

## [0.1.114] - 2026-08-01

### Added

- Added five non-duplicate production blog articles covering Kia Joice versus Nissan Almera Tino, used Mercedes Vaneo and Hyundai Trajet buying guidance, original jack-and-tool inspection, and Turkish import documentation.

## [0.1.113] - 2026-07-31

### Changed

- Replaced the informal home-page market-pulse heading with a clearer description of the currently most-searched models.

## [0.1.112] - 2026-07-31

### Fixed

- Removed the oversized gap below the featured blog article by keeping the latest-articles section in the main content column independently of the taller sidebar.

## [0.1.111] - 2026-07-31

### Added

- Added five non-duplicate production blog articles covering Citroën C8 versus Peugeot 807, used Kia Carens and Fiat Stilo buying guidance, roof-rail inspection, and Montenegro import documentation.

## [0.1.110] - 2026-07-30

### Added

- Added five non-duplicate production blog articles covering Renault Kangoo versus Citroën Nemo, used Renault Symbol and SEAT Altea buying guidance, trunk-lock inspection, and North Macedonia import risk.

## [0.1.109] - 2026-07-29

### Added

- Added five non-duplicate production blog articles covering Škoda Rapid versus SEAT Toledo, used Hyundai Accent and Honda City buying guidance, horn inspection, and Bosnia and Herzegovina import risk.

## [0.1.108] - 2026-07-29

### Fixed

- Documented the production blog-batch seed, individual WebP upload, cover binding, cache rebuild, and smoke-test steps so daily editorial releases do not stop after source publishing.

## [0.1.107] - 2026-07-28

### Added

- Added five non-duplicate production blog articles covering Nissan Pixo versus Suzuki Celerio, used Renault Latitude and Peugeot 408 buying guidance, windshield-washer inspection, and Albanian import risk.

## [0.1.106] - 2026-07-27

### Added

- Added five non-duplicate production blog articles covering Chevrolet Spark versus SEAT Mii, used Suzuki Liana and Nissan Almera buying guidance, fogged-headlight inspection, and Swiss import risk.

## [0.1.105] - 2026-07-26

### Added

- Added five non-duplicate production blog articles covering Renault Wind versus Nissan Micra C+C, used Subaru Trezia and Lancia Musa buying guidance, cabin-blower inspection, and Luxembourg import risk.

## [0.1.104] - 2026-07-24

### Added

- Added five non-duplicate production blog articles covering Hyundai i40 versus Opel Insignia, used Honda CR-Z and Fiat Idea buying guidance, cabin water-ingress inspection, and Greek import risk.

## [0.1.103] - 2026-07-22

### Added

- Added five non-duplicate production blog articles covering Volkswagen Fox vs Daihatsu Charade, used Ford Fusion and Peugeot 4008 buying guidance, spare-key inspection, and Bulgarian import risk.

## [0.1.102] - 2026-07-21

### Added

- Added five non-duplicate production blog articles covering Suzuki Kizashi vs Chevrolet Epica, used Mitsubishi Lancer and Mazda Premacy buying guidance, ISOFIX inspection, and Irish import risk.

## [0.1.101] - 2026-07-20

### Added

- Added five non-duplicate production blog articles covering Toyota iQ vs Smart Fortwo, used Citroën DS4 and Volvo C30 buying guidance, bonnet-hinge inspection, and Spanish import risk.

## [0.1.100] - 2026-07-19

### Added

- Added five non-duplicate production blog articles covering Daihatsu Materia vs Nissan Cube, used Hyundai Matrix and Fiat Sedici buying guidance, spare-wheel-well inspection, and Estonian import risk.

## [0.1.99] - 2026-07-17

### Added

- Added five non-duplicate production blog articles covering Dacia Dokker vs Fiat Doblo, used Volvo V40 and Kia Soul buying guidance, headliner inspection, and Lithuanian import risk.

## [0.1.98] - 2026-07-16

### Added

- Added five non-duplicate production blog articles covering Mazda 5 vs Ford Grand C-Max, used Chevrolet Orlando and Hyundai ix35 buying guidance, heated-seat inspection, and Finnish import risk.

## [0.1.97] - 2026-07-13

### Fixed

- Publish the daily blog batch immediately instead of scheduling four articles into the future.

## [0.1.96] - 2026-07-13

### Added

- Added five non-duplicate production blog articles covering Škoda Citigo vs Hyundai i10, used Peugeot 1007 and Fiat Freemont buying guidance, fuel-filler inspection, and Latvian import risk.

## [0.1.95] - 2026-07-09

### Added

- Added five non-duplicate production blog articles covering Renault Modus vs Nissan Tiida, used Toyota Corolla Verso checks, used Chevrolet Captiva buying guidance, safety-belt inspection, and Portuguese import risk.

## [0.1.94] - 2026-07-08

### Added

- Added five non-duplicate production blog articles covering Citroen C4 Cactus vs Ford EcoSport, used Seat Exeo checks, used Hyundai Elantra buying guidance, cruise-control inspection, and Norwegian import risk.

## [0.1.93] - 2026-07-07

### Added

- Added five non-duplicate production blog articles covering Citroen C-Elysee vs Peugeot 301, used Skoda Yeti checks, used Honda Insight buying guidance, electric mirror inspection, and Romanian import risk.

## [0.1.92] - 2026-07-06

### Added

- Added five non-duplicate production blog articles covering Suzuki Ignis vs Opel Agila, used Kia Rio checks, used Renault Fluence buying guidance, electric window-lift inspection, and Croatian import risk.

## [0.1.91] - 2026-07-05

### Added

- Added five non-duplicate production blog articles covering Suzuki Baleno vs Hyundai i20, used Opel Karl checks, used Peugeot Rifter buying guidance, suspension clunk inspection, and Euro 3 city-car market risk.

## [0.1.90] - 2026-07-04

### Added

- Added five non-duplicate production blog articles covering SsangYong Korando vs Renault Koleos, used Subaru XV checks, used Seat Alhambra buying guidance, parking sensor faults, and Euro 4 petrol market risk.

## [0.1.89] - 2026-07-03

### Added

- Added five non-duplicate production blog articles covering Daihatsu Sirion vs Mitsubishi Colt, used Suzuki Splash checks, used Fiat Qubo buying guidance, handbrake inspection, and Slovak import risk.

## [0.1.88] - 2026-07-02

### Added

- Added five non-duplicate production blog articles covering Citroen C2 vs Ford Ka, used Toyota Urban Cruiser checks, used Honda FR-V buying guidance, rear-window defroster inspection, and Euro 5 diesel market risk.

## [0.1.87] - 2026-07-01

### Added

- Added five non-duplicate production blog articles covering Opel Adam vs Fiat 500, used Nissan Pulsar checks, used Hyundai ix20 buying guidance, CV-joint noise inspection, and Hungarian import risk.

## [0.1.86] - 2026-06-30

### Added

- Added five non-duplicate production blog articles covering Chevrolet Aveo vs Hyundai Getz, used Daihatsu Terios checks, used Fiat Linea buying guidance, gearbox jumping out of gear, and Slovenian import risk.

## [0.1.85] - 2026-06-29

### Added

- Added five non-duplicate production blog articles covering Opel Crossland vs Citroen C3 Aircross, used Mazda CX-3 checks, used Mitsubishi Space Star buying guidance, glass-date inspection, and Swedish import risk.

## [0.1.84] - 2026-06-28

### Added

- Added five non-duplicate production blog articles covering Renault Espace vs Ford Galaxy, used Volkswagen Sharan checks, used Kia Picanto buying guidance, chassis-welding inspection, and Czech import risk.

## [0.1.83] - 2026-06-27

### Added

- Added five non-duplicate production blog articles covering Lancia Ypsilon vs Fiat Punto, used Chevrolet Cruze checks, used Dacia Lodgy buying guidance, one-key vehicle risk, and Austrian import checks.

## [0.1.82] - 2026-06-26

### Added

- Added five non-duplicate production blog articles covering Toyota Aygo vs Citroen C1, used Ford Fiesta checks, used Citroen C4 Picasso buying guidance, check-engine inspection, and Danish import risk.
- Added an editorial playbook for future AutoIQ production blog batches and daily automation runs.

## [0.1.81] - 2026-06-25

### Added

- Added five non-duplicate production blog articles covering Renault Twingo vs Smart Forfour, used Seat Leon 5F checks, used Opel Zafira Tourer buying guidance, steering-rack and servo inspection, and Polish import risk.

## [0.1.80] - 2026-06-22

### Added

- Added five non-duplicate production blog articles covering Dacia Logan MCV vs Skoda Rapid Spaceback, used Peugeot 207 checks, used Nissan Note buying guidance, rough-idle diagnosis, and Belgian import risk.

## [0.1.79] - 2026-06-20

### Added

- Added five non-duplicate production blog articles covering Ford B-Max vs Kia Venga, used Volkswagen Up checks, used Suzuki SX4 S-Cross buying guidance, exhaust-smoke diagnosis, and German import risk.

## [0.1.78] - 2026-06-12

### Added

- Added five non-duplicate production blog articles covering Skoda Roomster vs Citroen C3 Picasso, used Opel Meriva checks, used Fiat Panda 4x4 buying guidance, braking-vibration diagnosis, and French import risk.

## [0.1.77] - 2026-06-09

### Added

- Added five non-duplicate production blog articles covering Volkswagen Golf Sportsvan vs BMW 2 Series Active Tourer, used Renault Zoe checks, used Mazda 2 buying guidance, ABS/ESP warning-light diagnosis, and Italian import risk.

## [0.1.76] - 2026-06-06

### Added

- Added indexable clean model landing pages for priority used-car searches, including sitemap entries and structured data.
- Added Search Console-driven SEO title, meta description, and checklist overrides for high-opportunity blog articles.

### Changed

- Routed internal model links from blog articles, listing pages, and homepage model exploration to clean model landing pages when available.

## [0.1.75] - 2026-06-06

### Added

- Added five non-duplicate production blog articles covering Hyundai i20 vs Nissan Micra, used Volkswagen Arteon checks, used Mercedes CLA buying guidance, coolant inspection, and pledged/financed vehicle paperwork risk.

## [0.1.74] - 2026-05-27

### Added

- Added five non-duplicate production blog articles covering Kia XCeed vs Renault Arkana, used Toyota Camry Hybrid checks, used Audi A4 B9 buying guidance, oil-leak inspection, and weak-battery diagnosis.

## [0.1.73] - 2026-05-22

### Added

- Added five non-duplicate blog articles covering used Renault Kadjar checks, Opel Grandland vs Peugeot 3008, damaged-wheel inspection, used Mercedes C-Class W205 buying guidance, and mismatched equipment/VIN risk.

## [0.1.72] - 2026-05-21

### Added

- Added five non-duplicate production blog articles covering used Skoda Scala checks, Peugeot 5008 vs Skoda Kodiaq, cabin-smell inspection, used Honda Civic 10 buying guidance, and foreign-lease vehicle risk.

## [0.1.71] - 2026-05-19

### Added

- Added five non-duplicate production blog articles covering used Volkswagen Touran checks, Toyota Prius vs Hyundai Ioniq, turbo-noise inspection, used Opel Insignia B buying guidance, and too-many-owners risk.

## [0.1.70] - 2026-05-18

### Added

- Added five non-duplicate production blog articles covering used Audi A6 C7 checks, Fiat 500L vs Renault Scenic, underbody corrosion inspection, used Citroen Berlingo buying guidance, and foreign-documentation risk.

## [0.1.69] - 2026-05-17

### Added

- Added five non-duplicate production blog articles covering used Renault Megane checks, Seat Ibiza vs Volkswagen Polo, fake service-book inspection, used Volvo S60 buying guidance, and private seller vs dealer risk.

## [0.1.68] - 2026-05-16

### Added

- Added five non-duplicate production blog articles covering used Alfa Romeo Giulietta checks, Skoda Octavia vs Volkswagen Passat wagons, replaced airbag inspection, used Opel Mokka buying guidance, and all-season tire risk.

## [0.1.67] - 2026-05-14

### Added

- Added five non-duplicate production blog articles covering Citroen C3 vs Peugeot 208, used BMW 1 Series checks, removed DPF risk, used Mitsubishi ASX buying guidance, and damaged windshield inspection.

## [0.1.66] - 2026-05-13

### Added

- Added five non-duplicate production blog articles covering Jeep Renegade vs Fiat 500X, used Honda HR-V checks, used Toyota Verso buying guidance, flood-damaged car inspection, and weak AC risk.

## [0.1.65] - 2026-05-12

### Added

- Added five non-duplicate production blog articles covering used Seat Ateca checks, Hyundai Santa Fe vs Kia Sorento, Mercedes B-Class buying guidance, dual-mass flywheel risk, and aftermarket multimedia inspection.

## [0.1.64] - 2026-05-08

### Added

- Added five non-duplicate production blog articles covering used Skoda Karoq checks, Kia Stonic vs Hyundai Bayon, replacement headlight inspection, tuning/chip risk, and used Ford S-Max buying guidance.

## [0.1.63] - 2026-05-06

### Added

- Added five non-duplicate production blog articles covering Peugeot 308 buying checks, Mercedes E-Class vs BMW 5 Series, tow-hook inspection risk, Dutch imports, and Dacia Sandero Stepway value.

## [0.1.62] - 2026-05-05

### Added

- Added five non-duplicate production blog articles covering Nissan X-Trail checks, Honda Accord vs Toyota Avensis, replaced-engine risk, plug-in hybrid ownership, and used Fiat Tipo buying guidance.

## [0.1.61] - 2026-05-04

### Added

- Added five non-duplicate production blog articles covering Hyundai Kona vs Kia Niro, used Ford Mondeo checks, panoramic roof risk, Swiss import evaluation, and delivery-use vehicle signals.

### Changed

- Made OpenAI blog cover prompts more visually specific so generated images aim for richer photorealistic editorial scenes instead of generic automotive stock compositions.

## [0.1.60] - 2026-05-03

### Changed

- Reworded priority guide section copy on the homepage and blog index so it speaks to car buyers instead of exposing internal SEO language.

## [0.1.59] - 2026-05-03

### Added

- Added SEO hub blog guides for used cars under 10,000 EUR, used automatics, used hybrids, family SUVs, and pre-purchase checks.
- Added structured blog content rendering for H2/H3 sections and FAQ blocks, including FAQPage structured data.
- Added homepage, blog index, and article-sidebar links to priority SEO guides and topic hubs.

### Changed

- Kept listing filter URLs out of the index with a stable `/oglasi` canonical and `noindex,follow` on query-filtered listing views.
- Removed the homepage SearchAction schema that generated crawl noise for template search URLs.
- Refined priority blog meta titles and descriptions for higher CTR search opportunities.

## [0.1.58] - 2026-05-03

### Added

- Added three more non-duplicate SEO blog articles covering used Suzuki Vitara checks, auction-car risk, and used Volvo V60 family-karavan ownership.

### Changed

- Preserved existing trend blog post publish timestamps when reseeding so new article batches stay visible as the newest content.

## [0.1.57] - 2026-05-03

### Added

- Added ten non-duplicate SEO blog articles covering Tesla Model 3, cars after leasing, AdBlue diesel checks, light accident repairs, Citroen C5 Aircross, Subaru Forester, no-test-drive listings, Euro 6 imported diesels, high-mileage hybrids, and Mini Countryman.

## [0.1.56] - 2026-05-01

### Fixed

- Prevented listing gallery thumbnail auto-scroll from shifting the whole gallery section when wrapping from the last image back to the first.

## [0.1.55] - 2026-05-01

### Fixed

- Kept the selected listing gallery thumbnail in view when navigating images with arrows or keyboard controls.

## [0.1.54] - 2026-05-01

### Fixed

- Fixed listing gallery responsiveness on mobile and tablet by constraining grid widths and moving the lightbox out of the blurred panel container.

## [0.1.53] - 2026-05-01

### Fixed

- Moved the listing gallery carousel state into a CSP-safe Alpine data provider so production sliders, counters, and lightbox controls work under the Livewire CSP bundle.

### Changed

- Added pointer cursors for clickable buttons across the interface while preserving disabled button cursors.

## [0.1.52] - 2026-05-01

### Changed

- Shortened Livewire pagination for large result sets so desktop controls show fewer page links.

## [0.1.51] - 2026-05-01

### Added

- Added five non-duplicate SEO blog articles covering Honda CR-V vs Mazda CX-5, used Lexus CT 200h checks, listings without visible plates, chain versus timing belt costs, and SUV value up to 13,000 EUR.

## [0.1.50] - 2026-04-30

### Added

- Added five non-duplicate SEO blog articles covering Mazda CX-30 vs Volkswagen T-Roc, Peugeot 508 vs Renault Talisman, used Mercedes GLA checks, overprocessed listing photos, and caravan value up to 12,000 EUR.

## [0.1.49] - 2026-04-29

### Added

- Added five non-duplicate SEO blog articles covering Superb vs Insignia, Toyota C-HR vs Nissan Juke, used Volvo XC60 checks, rental-fleet listing signals, and family automatic value up to 15,000 EUR.

## [0.1.48] - 2026-04-28

### Changed

- Refined the Audi A4 B8 vs BMW 320d F30 deep-comparison article excerpt so the intro reads naturally without meta commentary.

## [0.1.47] - 2026-04-28

### Added

- Added one deeper comparison article covering Audi A4 B8 2.0 TDI vs BMW 320d F30 with more detailed discussion of engine behavior, automatic gearboxes, interior wear, and ownership fit.

## [0.1.46] - 2026-04-28

### Added

- Added five non-duplicate SEO blog articles covering Seat Leon vs Ford Focus, Passat B8 vs Mazda 6, used Renault Captur checks, service-booklet verification, and city-friendly petrol value up to 6,000 EUR.

## [0.1.45] - 2026-04-27

### Added

- Added five non-duplicate SEO blog articles covering Astra vs Ceed, Tucson vs Peugeot 3008, used Hyundai i30 checks, dealer warranty evaluation, and hybrid value for city driving up to 12,000 EUR.

## [0.1.44] - 2026-04-26

### Added

- Added five non-duplicate SEO blog articles covering Corolla vs Octavia, Audi A3 vs Mazda 3, used Nissan Qashqai checks, one-owner listing signals, and diesel value for highway use up to 9,000 EUR.

## [0.1.43] - 2026-04-25

### Added

- Added five non-duplicate SEO blog articles covering Kuga vs Tucson, RAV4 vs Sportage, used Peugeot 3008 checks, fleet-car evaluation, and used-car value up to 7,000 EUR.

## [0.1.42] - 2026-04-24

### Added

- Added five non-duplicate SEO blog articles covering Mazda 3 vs Honda Civic, BMW X1 buying checks, long-stored cars, used automatics under 8,000 EUR, and Toyota Yaris vs Honda Jazz.

## [0.1.41] - 2026-04-23

### Added

- Added SEO-focused internal linking for blog articles, including contextual related guides, market search CTAs, topic links, and richer article structured data.

## [0.1.40] - 2026-04-23

### Added

- Added five non-duplicate SEO blog articles covering Škoda Fabia vs Opel Corsa, Audi Q3 buying checks, low-mileage verification, fuel choice under 10,000 EUR, and faster used-car selling guidance.

## [0.1.39] - 2026-04-22

### Added

- Added five non-duplicate SEO blog articles covering cars under 5,000 EUR, Kia Ceed vs Hyundai i30, Toyota Auris Hybrid, financing choices, and post-purchase major service costs.

## [0.1.38] - 2026-04-21

### Changed

- Switched pagination accents from cyan to the AutoIQ amber brand color.

## [0.1.37] - 2026-04-21

### Changed

- Restyled Livewire pagination with AutoIQ colors, Serbian labels, and responsive controls for listing and blog pages.

## [0.1.36] - 2026-04-21

### Added

- Added five non-duplicate blog articles covering Volkswagen ID.3, first-car buying, LPG costs, bodywork inspection, and Renault Austral vs Kia Sportage.

## [0.1.35] - 2026-04-20

### Added

- Added five non-duplicate blog articles across Hyundai Tucson buying guidance, SUV and crossover comparisons, pre-purchase inspection, and tire cost checks.

## [0.1.34] - 2026-04-19

### Fixed

- Added a permanent redirect from `www.autoiq.rs` to `https://autoiq.rs` so Google only sees the apex domain as canonical.

## [0.1.33] - 2026-04-19

### Changed

- Added dependent vehicle model dropdowns for listing creation and editing based on Polovni Automobili brand/model filter data.
- Updated listing vehicle validation so models must match the selected brand while preserving edit support for legacy values.

## [0.1.32] - 2026-04-19

### Changed

- Replaced free-form vehicle brand entry in listing creation and editing with a prepared dropdown based on Polovni Automobili brand names.
- Added validation that rejects vehicle brands outside the prepared list while preserving edit support for legacy listing brand values.

## [0.1.31] - 2026-04-19

### Changed

- Split listing creation and editing into a focused four-step flow for vehicle details, equipment, photos, and seller contact data.
- Added step-aware validation so users stay on the relevant step while completing required listing fields.

## [0.1.30] - 2026-04-19

### Fixed

- Added a Livewire script cache-busting URL so Cloudflare and browsers receive the CSP-safe frontend bundle immediately.

## [0.1.29] - 2026-04-19

### Fixed

- Switched Livewire to its CSP-safe frontend bundle and allowed Cloudflare Insights in the CSP so listing form actions work under production security headers.

## [0.1.28] - 2026-04-19

### Added

- Added per-listing seller contact details with custom seller name and multiple phone numbers during listing creation and editing.

## [0.1.27] - 2026-04-19

### Changed

- Corrected the AApanel Nginx 403 handoff documentation to match the production named FastCGI location setup.

## [0.1.26] - 2026-04-19

### Added

- Added a branded Laravel `403` page and documented the AApanel Nginx handoff for server-generated forbidden responses.

## [0.1.25] - 2026-04-19

### Added

- Added a Ford Kuga vs Nissan Qashqai 2022-2023 comparison blog post with buying guidance for hybrid and compact SUV shoppers.

## [0.1.24] - 2026-04-19

### Added

- Added branded AutoIQ `404` and `503` error pages with user-facing recovery actions and noindex metadata.

## [0.1.23] - 2026-04-19

### Added

- Added five new non-duplicate blog articles across used-car buying, maintenance, market analysis, vehicle checks, and negotiation topics.

## [0.1.22] - 2026-04-18

### Changed

- Improved technical SEO for blog content with sitemap `lastmod` entries, robots sitemap discovery, absolute article image metadata, and blog breadcrumbs structured data.

## [0.1.21] - 2026-04-18

### Changed

- Made blog cover optimization idempotent by skipping images that are already within the target dimensions and file-size threshold.

## [0.1.20] - 2026-04-18

### Changed

- Added file-version cache busting to local blog cover URLs so optimized images bypass stale CDN/browser cache entries.

## [0.1.19] - 2026-04-18

### Added

- Added automatic optimization for OpenAI-generated blog cover images and a safe `blog:optimize-covers` command for existing generated covers.

## [0.1.18] - 2026-04-18

### Added

- Added reusable AutoIQ branded email templates for contact messages, email verification, and password reset emails.

## [0.1.17] - 2026-04-18

### Changed

- Reduced OAuth phishing-review surface by disabling unused Facebook OAuth routes and adding clearer AutoIQ.rs/Google-login safety copy.
- Added noindex response headers for account routes while Google Safe Browsing review is pending.

## [0.1.16] - 2026-04-18

### Added

- Added global browser security headers to reduce phishing and content-injection risk ahead of Google Safe Browsing review.

## [0.1.15] - 2026-04-18

### Fixed

- Fixed single blog article cover images so generated thumbnails are shown fully instead of being cropped.

## [0.1.14] - 2026-04-18

### Added

- Added five broader blog articles covering a single model, imported cars, diesel city-driving risks, mileage checks, and used electric cars.

## [0.1.199] - 2026-10-05

### Added

- Added five researched used-car articles: Rapid Spaceback vs Tipo, Mégane IV 1.3 TCe, 308 II 1.2 PureTech, DOT tyre inspection and former operational-lease vehicles.

## [0.1.13] - 2026-04-18

### Added

- Added an OpenAI-powered Artisan workflow for generating modern blog cover images without storing API keys in code.

## [0.1.12] - 2026-04-18

### Added

- Added five new idempotent comparison blog posts without duplicate slugs or titles.

## [0.1.11] - 2026-04-18

### Changed

- Removed the open-account button from the desktop and mobile header for signed-out visitors.

## [0.1.10] - 2026-04-18

### Changed

- Reorganized the header with a separate add-listing button, contact as the last primary navigation item, user account dropdown, and mobile menu.

## [0.1.9] - 2026-04-18

### Fixed

- Prevented contact form mail delivery failures from returning a 500 error and show a user-facing retry message instead.
- Documented the expected AutoIQ sender address for mail configuration.

## [0.1.8] - 2026-04-18

### Changed

- Reworded contact page safety copy to speak to end users without exposing form protection details.

## [0.1.7] - 2026-04-18

### Added

- Added a Livewire contact page with loading state, disabled submit button, honeypot field, minimum-submit-time check, link spam guard, and rate limiting.
- Added contact message email delivery, configurable contact recipient, navigation/footer links, and sitemap coverage.

## [0.1.6] - 2026-04-18

### Changed

- Removed the Facebook authentication button from login and registration pages, leaving Google as the only visible social sign-in option.

## [0.1.5] - 2026-04-18

### Changed

- Restyled Google and Facebook authentication buttons to match the AutoIQ dark glass interface.
- Documented the standard version bump, changelog, commit, tag, push, and deploy release procedure.

## [0.1.4] - 2026-04-18

### Added

- Added five trend-informed comparison blog articles with reusable database seeding.

## [0.1.3] - 2026-04-18

### Fixed

- Fixed `/sitemap.xml` so the footer sitemap link returns valid XML in production.

## [0.1.2] - 2026-04-18

### Added

- Added Google and Facebook login/register via Laravel Socialite.
- Added social account linking for existing users by email and OAuth-based account creation for new users.
- Added OAuth provider configuration placeholders and feature coverage for social authentication flows.

## [0.1.1] - 2026-04-18

### Added

- Initialized project versioning with `VERSION` and this changelog.
- Added production deployment runbook with server details and safety rules.

### Changed

- Refined visible UI, admin, and import copy so it speaks to end users instead of developers.
- Replaced internal terms such as score, lightbox, admin role, draft, and import flow with clearer Serbian user-facing wording.

## [0.1.0] - 2026-04-18

### Added

- Initial AutoIQ.rs Laravel application.
- Public pages for home, listings, dealers, blog, sitemap, authentication, and account flows.
- Blog index and article pages with category filtering, featured article layout, related posts, and SEO metadata.
- Listing import services and scrapers for Serbian car-market sources.
- Admin dashboard, role and permission setup, and account notification flows.
- Google Analytics gtag integration limited to production environments.
