<?php
declare(strict_types=1);
require_once __DIR__.'/lib.php';
header('Content-Type: text/html; charset=utf-8');
$price = (int)mm_tariff()['p60'];

$seoCopy = json_decode(<<<'DOTYK'
{
  "cs": [
    "Masáž zad a šíje u vás doma | Praha 5 – Stodůlky",
    "Masáž zad, ramen a šíje u vás doma v Praze 5. Přijedu do Stodůlek i Nových Butovic. Výjezd a případný příplatek si domluvíme předem.",
    "cs_CZ",
    "Všechny masáže",
    "Praha 5",
    "Masáž zad a šíje u vás doma",
    "Po dni u počítače nebo dlouhé cestě autem možná nejvíc oceníte chvíli klidu. Přijedu za vámi a společně vybereme, kolik času věnujeme šíji, ramenům, prostoru mezi lopatkami nebo bedrům.",
    "Výjezd a případný příplatek za dopravu domluvíme předem. QR platba zahrnuje jen masáž.",
    "Vybrat termín masáže zad a šíje",
    "Masáž zad",
    "Jak návštěva probíhá?",
    "Na začátku mi řeknete, kde cítíte napětí a kterým místům se mám vyhnout. Domluvíme se na síle tlaku. Kdykoliv během masáže můžete požádat o změnu nebo přestávku.",
    "Doma si vyberte klidné místo, kde budete mít soukromí. Před návštěvou spolu probereme, kolik prostoru bude potřeba.",
    "Kam přijedu?",
    "Výjezdy nabízím pouze po Praze, včetně Stodůlek a Nových Butovic. Při rezervaci stačí do poznámky napsat čtvrť. Přesnou adresu a čas si potvrdíme osobně.",
    "Po předchozí domluvě můžete přijít i ke mně na adresu Márova 8, Praha 5. V rezervačním formuláři zvolte tuto možnost místo výjezdu.",
    "Chcete se nejdřív domluvit?",
    "Napište mi zprávu",
    "Domluvit masáž",
    "Ceník a balíčky",
    "Podmínky a soukromí"
  ],
  "en": [
    "Back and neck massage at home | Prague 5",
    "Book a back, neck and shoulder massage at home in Stodůlky or Nové Butovice, Prague 5. Travel and any extra charge are agreed in advance.",
    "en_GB",
    "All massages",
    "Prague 5",
    "Back and neck massage at home",
    "After a day at your desk or a long drive, enjoy a quiet hour at home. We’ll decide together how much time to spend on your neck, shoulders, upper back or lower back.",
    "We agree on travel and any additional fee in advance. The QR payment covers the massage only.",
    "Choose a time for your massage",
    "Back massage",
    "What happens during the visit?",
    "Tell me where you feel tension and which areas to avoid. We’ll agree on the pressure. You can ask me to adjust it or pause at any time.",
    "Choose a quiet, private spot. We’ll discuss how much space we need before I arrive.",
    "Where do you travel?",
    "Home visits are available in Prague only, including Stodůlky and Nové Butovice. Just leave your neighbourhood in the booking notes. We’ll confirm your address and time together.",
    "You can also visit me at Márova 8, Prague 5 by appointment. Choose this address in the booking form.",
    "Questions before you book?",
    "Send me a message",
    "Book a massage",
    "Prices and packages",
    "Terms and privacy (Czech)"
  ],
  "sk": [
    "Masáž chrbta a šije u vás doma | Praha 5",
    "Masáž chrbta, ramien a šije u vás doma v Prahe 5. Stodůlky a Nové Butovice. Výjazd aj prípadný príplatok dohodneme vopred.",
    "sk_SK",
    "Všetky masáže",
    "Praha 5",
    "Masáž chrbta a šije u vás doma",
    "Po dni za počítačom alebo dlhej ceste autom si doprajte chvíľu pokoja doma. Spolu vyberieme, koľko času venujeme šiji, ramenám, oblasti medzi lopatkami či krížom.",
    "Výjazd a prípadný príplatok dohodneme vopred. QR platba zahŕňa iba masáž.",
    "Vybrať termín masáže",
    "Masáž chrbta",
    "Ako návšteva prebieha?",
    "Poviete mi, kde cítite napätie a ktorým miestam sa mám vyhnúť. Dohodneme si intenzitu tlaku. Kedykoľvek môžete požiadať o zmenu alebo prestávku.",
    "Vyberte si pokojné miesto so súkromím. Pred návštevou si povieme, koľko priestoru budeme potrebovať.",
    "Kam prídem?",
    "Cestujem iba po Prahe vrátane Stodůlek a Nových Butovíc. Do poznámky stačí napísať štvrť. Adresu a čas si potvrdíme osobne.",
    "Po dohode môžete prísť aj na adresu Márova 8, Praha 5. V rezervačnom formulári zvoľte túto adresu.",
    "Chcete sa najprv dohodnúť?",
    "Napíšte mi správu",
    "Dohodnúť masáž",
    "Cenník a balíčky",
    "Podmienky a súkromie (česky)"
  ],
  "es": [
    "Masaje de espalda y cuello a domicilio | Praga 5",
    "Masaje de espalda, cuello y hombros en Stodůlky y Nové Butovice, Praga 5. Acordamos con antelación cualquier suplemento de desplazamiento.",
    "es_ES",
    "Todos los masajes",
    "Praga 5",
    "Masaje de espalda y cuello a domicilio",
    "Tras un día frente al ordenador o un viaje largo en coche, disfruta de una hora de calma en casa. Decidiremos cuánto tiempo dedicar al cuello, los hombros y la zona dorsal o lumbar.",
    "Acordaremos de antemano el desplazamiento y cualquier suplemento. El pago por QR solo cubre el masaje.",
    "Elegir fecha y hora",
    "Masaje de espalda",
    "¿Cómo es la visita?",
    "Cuéntame dónde notas tensión y qué zonas prefieres evitar. Acordaremos la presión y podrás pedir un cambio o una pausa en cualquier momento.",
    "Elige un lugar tranquilo y privado. Antes de la visita hablaremos del espacio necesario.",
    "¿A dónde te desplazas?",
    "Solo me desplazo dentro de Praga, incluidas las zonas de Stodůlky y Nové Butovice. Indica tu barrio en las notas de la reserva. Confirmaremos juntos la dirección y la hora.",
    "También puedes venir a Márova 8, Praga 5 con cita previa. Selecciona esa dirección al reservar.",
    "¿Tienes alguna duda?",
    "Envíame un mensaje",
    "Reservar masaje",
    "Precios y bonos",
    "Condiciones y privacidad (checo)"
  ]
}
DOTYK
, true, 16, JSON_THROW_ON_ERROR);
$requestedLang = $_GET['lang'] ?? 'cs';
$pageLang = is_string($requestedLang) && isset($seoCopy[$requestedLang]) ? $requestedLang : 'cs';
[$pageTitle, $pageDescription, $pageLocale] = $seoCopy[$pageLang];
$canonical = 'https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php'.($pageLang === 'cs' ? '' : '?lang='.$pageLang);
$copy = array_map('mm_escape', $seoCopy[$pageLang]);
$home = '/?lang='.$pageLang;
$booking = $home.'&amp;focus=back#rezervace';
?>
<!doctype html>
<html lang="<?=$pageLang?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=mm_escape($pageTitle)?></title>
<meta name="description" content="<?=mm_escape($pageDescription)?>">
<link rel="canonical" href="<?=$canonical?>">
<link rel="alternate" hreflang="cs" href="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php">
<link rel="alternate" hreflang="sk" href="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php?lang=sk">
<link rel="alternate" hreflang="en" href="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php?lang=en">
<link rel="alternate" hreflang="es" href="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php?lang=es">
<link rel="alternate" hreflang="x-default" href="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php">
<link rel="icon" href="/favicon.svg">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?=$pageLocale?>">
<meta property="og:title" content="<?=mm_escape($pageTitle)?>">
<meta property="og:description" content="<?=mm_escape($pageDescription)?>">
<meta property="og:url" content="<?=$canonical?>">
<meta property="og:site_name" content="Dotyk &amp; klid">
<meta property="og:image" content="https://moje-masaze.jirijanousek.cz/dotyk-klid-praha-5.jpg">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Dotyk &amp; klid – masáže Praha 5. Masážní olej, ručník a lávové kameny.">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="https://moje-masaze.jirijanousek.cz/dotyk-klid-praha-5.jpg">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": <?=json_encode($seoCopy[$pageLang][5], JSON_UNESCAPED_UNICODE)?>,
  "serviceType": "Masáž zad, ramen a šíje",
  "url": "<?=$canonical?>",
  "provider": {
    "@type": "LocalBusiness",
    "@id": "https://moje-masaze.jirijanousek.cz/#maser",
    "name": "Dotyk & klid – Jiří Janoušek",
    "url": "https://moje-masaze.jirijanousek.cz/",
    "image": "https://moje-masaze.jirijanousek.cz/dotyk-klid-praha-5.jpg",
    "telephone": "+420777796148",
    "email": "info@jirijanousek.cz",
    "description": "Masáže u klienta v Praze 5, ve Stodůlkách a v Nových Butovicích. Na Márově 8 po domluvě. Výjezd a případný příplatek sjednáme předem.",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Márova 8",
      "addressLocality": "Praha 5 – Stodůlky",
      "postalCode": "155 00",
      "addressCountry": "CZ"
    },
    "areaServed": [
      "Praha 5",
      "Stodůlky",
      "Nové Butovice"
    ]
  },
  "areaServed": [
    "Praha 5",
    "Stodůlky",
    "Nové Butovice"
  ],
  "offers": {
    "@type": "Offer",
    "name": "Masáž zad a šíje na 60 minut",
    "price": "<?=$price?>",
    "priceCurrency": "CZK",
    "description": "Výjezd a případný příplatek za dopravu se domlouvají předem.",
    "url": "https://moje-masaze.jirijanousek.cz/?lang=<?=$pageLang?>&focus=back#rezervace"
  }
}
</script>
<link rel="stylesheet" href="/style.css?v=<?=filemtime(__DIR__.'/style.css')?>">
<style>
body{background:#faf7f0;color:#253a2d}
header,footer{background:#203528;color:#fff}
.bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding-block:20px}
.bar a{text-underline-offset:5px;font-size:.95rem}
.wordmark{font:1.55rem Georgia,serif;text-decoration:none}
.intro{display:grid;grid-template-columns:1.1fr 1fr;align-items:center;gap:clamp(24px,5vw,76px);padding-block:clamp(36px,6vw,90px)}
.intro>*{min-width:0}
.intro img{border-radius:18px;width:100%;height:auto;aspect-ratio:1.12;object-fit:cover}
.kicker{font-size:.77rem;letter-spacing:.13em;text-transform:uppercase;font-weight:bold;color:#76532d}
h1{font-size:clamp(2.4rem,5.6vw,5.25rem);letter-spacing:-.04em;line-height:1.07;margin:15px 0 24px;text-wrap:balance}
h2{font-size:clamp(1.7rem,3vw,2.4rem);margin-bottom:14px}
p{max-width:62ch}
.fee{font:1.55rem Georgia,serif;border-top:1px solid var(--line);padding-top:20px;margin:22px 0 8px}
.cta{display:inline-block;background:#27402e;color:white;border-radius:10px;padding:14px 21px;text-decoration:none;font-weight:600;text-align:center}
.cta:hover{background:#435a45}
.info{background:#efe8d9;padding:clamp(32px,5vw,68px) 0}
.columns{display:grid;grid-template-columns:1fr 1fr;gap:clamp(26px,5vw,76px)}
.columns p:last-child{margin:0}
.end{padding-block:46px}
@media(max-width:760px){.intro,.columns{grid-template-columns:1fr}.intro img{aspect-ratio:1.65}.cta{width:100%}.bar a{font-size:.9rem}}
.languages{display:flex;flex-wrap:wrap}.languages a{display:grid;place-items:center;min-height:44px;min-width:44px;text-decoration:none}.languages [aria-current]{color:#efd099;text-decoration:underline}
@media(max-width:600px){.languages{order:3;flex-basis:100%}.bar{padding-block:12px;gap:6px}.intro{padding-top:22px}.wordmark{font-size:1.24rem}}
</style>
</head>
<body>
<header><nav class="container bar"><a href="<?=$home?>"><span class="wordmark">❁ Dotyk &amp; klid</span></a>
<div class="languages"><?php foreach(['cs','sk','en','es'] as $lang): ?><a href="?lang=<?=$lang?>" hreflang="<?=$lang?>" <?=$pageLang===$lang?'aria-current="page"':''?>><?=strtoupper($lang)?></a><?php endforeach;?></div>
<a href="<?=$home?>#sluzby"><?=$copy[3]?></a></nav></header>
<main>
<section class="container intro">
<div>
<div class="kicker"><?=$copy[4]?> · Stodůlky · Nové Butovice</div>
<h1><?=$copy[5]?></h1>
<p><?=$copy[6]?></p>
<p class="fee">60 min · <?=mm_money($price*100)?></p>
<p><?=$copy[7]?></p>
<a class="cta" href="<?=$booking?>"><?=$copy[8]?> ↗</a>
</div>
<?php if(mm_photo_state(1)!=='hidden'):?>
<img src="<?=mm_photo_display(1)?>" alt="<?=$copy[9]?>" fetchpriority="high" width="720" height="640">
<?php endif;?>
</section>
<section class="info"><div class="container columns">
<div><h2><?=$copy[10]?></h2><p><?=$copy[11]?></p><p><?=$copy[12]?></p></div>
<div><h2><?=$copy[13]?></h2><p><?=$copy[14]?></p><p><?=$copy[15]?></p></div>
</div></section>
<section class="container end">
<h2><?=$copy[16]?></h2>
<p><a href="tel:+420777796148">+420 777 796 148</a> · <a href="<?=$home?>#kontaktni-formular"><?=$copy[17]?></a></p>
<a class="cta" href="<?=$booking?>"><?=$copy[18]?> ↗</a>
</section>
</main>
<footer><div class="container bar"><span>Jiří Janoušek · IČO 13798804</span><a href="<?=$home?>#cenik"><?=$copy[19]?></a><a href="/privacy.php"><?=$copy[20]?></a></div></footer>
</body></html>
