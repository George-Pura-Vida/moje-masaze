<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['mm_csrf'])) $_SESSION['mm_csrf']=bin2hex(random_bytes(24));
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
require_once __DIR__.'/lib.php';
$tariff=mm_tariff();
$p60=$tariff['p60'];$p180=$tariff['p180'];

$seoCopy = json_decode(<<<'DOTYK'
{
  "cs": [
    "Mobilní masáže Praha | Masáže u vás doma – Jiří Janoušek",
    "Mobilní masáže po celé Praze včetně Stodůlek a Nových Butovic. Vyberte si relaxační masáž, masáž zad a šíje nebo sportovní masáž a domluvte si termín online.",
    "cs_CZ"
  ],
  "en": [
    "Home massage in Prague | Dotyk & klid – Jiří Janoušek",
    "Jiří Janoušek offers relaxation, sports, back and neck massages across Prague. Appointments at Márova 8, Prague 5 are also available by arrangement.",
    "en_GB"
  ],
  "sk": [
    "Masáže u vás doma v Prahe | Dotyk & klid – Jiří Janoušek",
    "Jiří Janoušek ponúka relaxačné a športové masáže aj masáže chrbta a šije po celej Prahe. Po dohode aj na adrese Márova 8, Praha 5.",
    "sk_SK"
  ],
  "es": [
    "Masajes a domicilio en Praga | Dotyk & klid – Jiří Janoušek",
    "Jiří Janoušek ofrece masajes relajantes, deportivos, de espalda y de cuello en toda Praga. También en Márova 8, Praga 5, con cita previa.",
    "es_ES"
  ]
}
DOTYK
, true, 16, JSON_THROW_ON_ERROR);
$requestedLang = $_GET['lang'] ?? 'cs';
$pageLang = is_string($requestedLang) && isset($seoCopy[$requestedLang]) ? $requestedLang : 'cs';
[$pageTitle, $pageDescription, $pageLocale] = $seoCopy[$pageLang];
$canonical = 'https://moje-masaze.jirijanousek.cz/'.($pageLang === 'cs' ? '' : '?lang='.$pageLang);
?> 
<!doctype html>
<html lang="<?=$pageLang?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#1d271d">
<meta name="description" content="<?=mm_escape($pageDescription)?>">
<meta name="mm-csrf" content="<?=htmlspecialchars($_SESSION['mm_csrf'],ENT_QUOTES,'UTF-8')?>">
<title><?=mm_escape($pageTitle)?></title>
<link rel="canonical" href="<?=$canonical?>">
<link rel="alternate" hreflang="cs" href="https://moje-masaze.jirijanousek.cz/">
<link rel="alternate" hreflang="sk" href="https://moje-masaze.jirijanousek.cz/?lang=sk">
<link rel="alternate" hreflang="en" href="https://moje-masaze.jirijanousek.cz/?lang=en">
<link rel="alternate" hreflang="es" href="https://moje-masaze.jirijanousek.cz/?lang=es">
<link rel="alternate" hreflang="x-default" href="https://moje-masaze.jirijanousek.cz/">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?=$pageLocale?>">
<meta property="og:title" content="<?=mm_escape($pageTitle)?>">
<meta property="og:description" content="<?=mm_escape($pageDescription)?>">
<meta property="og:url" content="<?=$canonical?>">
<meta property="og:site_name" content="Dotyk &amp; klid – Jiří Janoušek">
<meta property="og:image" content="https://moje-masaze.jirijanousek.cz/dotyk-klid-praha-5.jpg">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Dotyk &amp; klid – masáže Praha 5. Masážní olej, ručník a lávové kameny.">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="https://moje-masaze.jirijanousek.cz/dotyk-klid-praha-5.jpg">
<script type="application/ld+json">{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "LocalBusiness",
      "@id": "https://moje-masaze.jirijanousek.cz/#maser",
      "name": "Dotyk & klid – Jiří Janoušek",
      "url": "https://moje-masaze.jirijanousek.cz/",
      "image": "https://moje-masaze.jirijanousek.cz/dotyk-klid-praha-5.jpg",
      "telephone": "+420777796148",
      "email": "info@jirijanousek.cz",
      "description": <?=json_encode($pageDescription,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>,
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Márova 8",
        "addressLocality": "Praha 5 – Stodůlky",
        "postalCode": "155 00",
        "addressCountry": "CZ"
      },
      "areaServed": {
        "@type": "City",
        "name": "Praha"
      },
      "priceRange": "<?=min($p60,$p180)?>–<?=max($p60,$p180)?> CZK",
      "alternateName": "Dotyk & klid",
      "identifier": {
        "@type": "PropertyValue",
        "propertyID": "IČO",
        "value": "13798804"
      }
    },
    {
      "@type": "Person",
      "@id": "https://jirijanousek.cz/#person",
      "name": "Jiří G. Janoušek",
      "alternateName": "Jiří Janoušek",
      "url": "https://jirijanousek.cz/",
      "jobTitle": "Masér",
      "worksFor": {
        "@id": "https://moje-masaze.jirijanousek.cz/#maser"
      }
    },
    {
      "@type": "WebSite",
      "@id": "https://moje-masaze.jirijanousek.cz/#website",
      "url": "https://moje-masaze.jirijanousek.cz/",
      "name": "Dotyk & klid – Jiří Janoušek",
      "alternateName": "Dotyk & klid",
      "publisher": {
        "@id": "https://moje-masaze.jirijanousek.cz/#maser"
      },
      "inLanguage": [
        "cs",
        "sk",
        "en",
        "es"
      ]
    },
    {
      "@type": "WebPage",
      "url": <?=json_encode($canonical,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>,
      "name": <?=json_encode($pageTitle,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>,
      "inLanguage": <?=json_encode($pageLang,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>,
      "isPartOf": {
        "@id": "https://moje-masaze.jirijanousek.cz/#website"
      },
      "mainEntity": {
        "@id": "https://moje-masaze.jirijanousek.cz/#maser"
      },
      "author": {
        "@id": "https://jirijanousek.cz/#person"
      }
    }
  ]
}</script>
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<?php if(mm_photo_state(0)==='original'):?><link rel="preconnect" href="https://images.unsplash.com"><?php endif;?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=<?= (int)filemtime(__DIR__.'/style.css') ?>">
<script type="module" src="app.js?v=<?= (int)filemtime(__DIR__.'/app.js') ?>"></script>
<style id="mmOverrides" data-design="<?=mm_escape(json_encode(mm_design()))?>"></style>
<script src="design.js?v=<?=filemtime(__DIR__.'/design.js')?>"></script>
<style>
<?php for($i=1;$i<=8;$i++)if(mm_photo_state($i)==='hidden'):?>.service-card:nth-child(<?=$i?>){display:block}<?php endif;?>
<?php if(mm_photo_state(9)==='hidden'):?>.about-photo{display:none}.about-grid{grid-template-columns:1fr}<?php endif;?>
<?php if(mm_photo_state(0)==='hidden'):?>.hero{background:#263427}<?php endif;?>
</style><style>
#languages{position:relative;flex:none;color:white;font:600 14px var(--sans)}
#languages summary,#languages a{display:flex;align-items:center;gap:10px;cursor:pointer;min-height:44px}
#languages summary{list-style:none;padding:0 10px;border:1px solid #ffffff47;border-radius:10px;gap:7px}
#languages summary::-webkit-details-marker{display:none}
#languages summary:after{content:"";width:6px;height:6px;transform:rotate(45deg);border:solid currentColor;border-width:0 1.6px 1.6px 0;margin:-3px 2px 0 1px}
#languages details[open] summary:after{transform:rotate(225deg);margin-top:3px}
#languages svg{display:block;width:24px;height:16px;border-radius:2px;box-shadow:0 0 0 1px #8886}
#languages .choices{position:absolute;top:calc(100% + 7px);right:0;background:#fffdf8;box-shadow:0 8px 26px #0003;border-radius:12px;padding:5px;width:172px;z-index:110}
#languages a{padding:0 10px;text-decoration:none;color:#203729;border-radius:8px}
#languages a[aria-current]{background:#e2ecdf}
#languages a[aria-current]:after{content:"✓";margin-left:auto}
#languages a:hover{background:#f2e7d4}
#languages :focus-visible{outline:2px solid #b5824d;outline-offset:1px}
@media(max-width:530px){#languages summary{padding:0 6px;gap:5px;font-size:13px}}
</style>
<style>
#moreLinks{position:relative}
#moreLinks button,#quickDialog button{font:inherit;cursor:pointer}
#moreLinks .moreToggle{background:transparent;border:0;color:#fff;font-size:.84rem;padding:10px 0}
#moreLinks .moreToggle:after{content:"⌄";margin-left:5px}
#extraItems{display:grid;gap:6px;position:absolute;top:100%;right:0;width:300px;padding:16px;background:#fcf8ed;border-radius:14px;box-shadow:0 12px 30px #0003}
#moreLinks #extraItems>*{display:block;background:transparent;color:#193e33;border:0;text-align:left;font:600 15px/1.35 var(--sans);white-space:normal;padding:13px 10px;text-decoration:none}
#moreLinks #extraItems .quickAction,#navigation>a.nav-reserve{border-radius:9px;text-align:center}
#moreLinks #extraItems .quickAction{border:1px solid #183f33;font-size:17px}
#moreLinks #extraItems .shareAction{background:#e8eddf}
#moreLinks #extraItems .contactAction,#quickDialog .quickPrimary{background:#163e32;color:white}
#moreLinks #extraItems>*:hover,#quickDialog .quickPrimary:hover{filter:brightness(.92);text-decoration:underline}
#quickDialog{background:var(--cream);color:var(--ink);width:min(94vw,480px);max-height:88dvh;overflow:auto;border:0;border-radius:18px;margin:auto;padding:clamp(18px,4vw,30px);box-shadow:0 12px 70px #0004}
#quickDialog::backdrop{background:#0d1e18ac}
#quickDialog h2{font:500 1.8rem/1.2 var(--serif);margin:0 40px 18px 0}
#quickDialog .quickClose{position:absolute;right:12px;top:12px;width:40px;height:40px;border-radius:50%;border:0;background:#e6eadf;color:#163e32;font-size:26px}
#quickDialog .quickPrimary{display:block;border:0;margin-top:18px;padding:12px 16px;border-radius:9px;text-decoration:none;text-align:center;font-weight:600;width:100%}
#quickDialog a:not(.quickPrimary){color:inherit;overflow-wrap:anywhere}
#quickDialog input{width:100%;padding:12px;border:1px solid #aeb8a9;border-radius:8px}
@media(min-width:1151px){
 #moreLinks:not(.expanded) #extraItems{display:none}
 #navigation{gap:clamp(8px,1vw,18px)}
}
@media(max-width:1150px){
 #navigation.open{left:auto;right:8px;width:min(360px,calc(100vw - 16px));background:#fcf8ed;border-radius:0 0 16px 16px;padding:12px 20px 20px;overscroll-behavior:contain}
 #navigation.open>*{flex:none}
 #navigation.open>a{color:#193e33;font-weight:600;font-size:15px;white-space:normal;padding:10px;border-bottom:1px solid #163e3217}
 #navigation.open>a.nav-reserve{color:white;margin:8px 0 6px;border:1px solid #cba16f}
 #navigation.open>a.nav-reserve,#moreLinks #extraItems .quickAction{display:block;width:100%;padding:13px 10px;font:600 17px/1.35 var(--sans)}
 #moreLinks .moreToggle{display:none}
 #extraItems{position:static;width:auto;box-shadow:none;padding:0}
}
</style>
<style>
html .hero h1{font-size:clamp(2rem, min(9.2vw, 4.5rem), 4.9rem);text-wrap:balance}
.hero-copy,.service-body{min-width:0}
.service-body{overflow-wrap:anywhere}
.detail-back{display:inline-block;margin-top:12px;color:#34543e;text-underline-offset:4px;font-size:.88rem;font-weight:600}
#placeBox[hidden]{display:none}
.booking-card .travel-info{font-size:.92rem;color:#374639;margin:8px 0 16px}
</style>
<style>
.intro-price{display:flex;align-items:center;gap:6px 16px;flex-wrap:wrap;color:#fff4df}
.intro-price strong{font:500 clamp(1.3rem,2vw,1.65rem) var(--serif)}
.intro-price span{font-size:.92rem;line-height:1.55;border-left:1px solid #dfbf8a99;padding-left:16px}
.hero .hero-buttons{margin-top:22px}
.hero .btn-gold,.site-header .nav-reserve,.price-card .btn-gold{background:#efd099;color:#1c291e;border-color:#efd099}
.hero .btn-gold:hover,.site-header .nav-reserve:hover,.price-card .btn-gold:hover{background:#f8dfb5;color:#18251a}
.hero .btn-outline{background:#15271f70}
.service-card,.service-body{display:flex;flex-direction:column}
.service-body{flex:1}
.service-card .pick-massage{display:flex;gap:14px;justify-content:space-between;align-items:center;min-height:44px;padding:12px 0 0;margin-top:auto;text-decoration:none;color:#324d39;font-weight:700;font-size:.95rem}
.pick-massage span:last-child{font-size:1.3rem;color:#835d31}
.service-card .pick-massage:hover{text-decoration:underline;text-underline-offset:4px}
.faq-local{background:#f3ecdf;padding-block:clamp(42px,6vw,88px)}
.faq-inner{display:grid;grid-template-columns:2fr 3fr;gap:clamp(25px,6vw,82px)}
.faq-inner h2{margin:10px 0 0;font-size:clamp(2rem,4vw,3rem)}
.faq-inner details{border-top:1px solid #cfc5b2}
.faq-inner details:last-child{border-bottom:1px solid #cfc5b2}
.faq-inner summary{display:flex;justify-content:space-between;align-items:center;gap:15px;cursor:pointer;list-style:none;padding-block:17px;font-size:1.08rem;font-weight:600}
.faq-inner summary::-webkit-details-marker{display:none}
.faq-inner summary:after{content:"+";font:1.55rem var(--serif)}
.faq-inner [open] summary:after{content:"−"}
.faq-inner p{margin:0 1.6rem 22px 0;color:#3f4b40}
:where(a,summary,button):focus-visible{outline:3px solid currentColor;outline-offset:3px}
@media(max-width:800px){.faq-inner{grid-template-columns:minmax(0,1fr)}.hero .hero-note{display:none}.hero-inner{padding-block:58px}.booking-card :is(select,input,textarea){font-size:16px;min-width:0;max-width:100%}}
@media(max-width:530px){.service-card{display:grid;grid-template-columns:34% minmax(0,1fr)}.intro-price{display:grid;gap:3px}.intro-price span{border:0;padding:0}.hero .hero-inner{padding-block:44px}.hero .eyebrow{letter-spacing:.11em}.hero .hero-shade{background:linear-gradient(90deg,#101d17d9,#18251b70),linear-gradient(0deg,#17231acc,transparent)}}
</style>
</head>
<body>
<a class="skip" href="#main">Přejít na obsah</a>
<header class="site-header" id="top"><div class="nav-wrap">
<a class="brand" href="#top" aria-label="Moje masáže"><span class="brand-icon">❁</span><span><strong>DOTYK <i>&</i> KLID</strong><small data-t="brandTag">MASÁŽE PRO TĚLO I SMYSLY</small></span></a>
<nav id="navigation" class="nav-links" aria-label="Hlavní navigace">
<a href="#sluzby" data-t="navServices">Masáže</a><a href="#cenik" data-t="navPricing">Ceník a balíčky</a><a href="#o-mne" data-t="navAbout">Kdo jsem</a><a href="#prubeh" data-t="navProcess">Jak to probíhá</a><a href="#poukazy" data-t="navGifts">Dárkové poukazy</a>
<a class="nav-reserve" href="#rezervace" data-t="navBook">Rezervovat masáž</a><div id="moreLinks">
<button type="button" class="moreToggle" aria-expanded="false" aria-controls="extraItems" data-quick="0">Další</button>
<div id="extraItems">
<button type="button" class="quickAction" data-quick="1" data-open="card">Vizitka</button>
<button type="button" class="quickAction shareAction" data-quick="2" data-open="share">Sdílej web</button>
<a class="quickAction contactAction" href="#kontakt" data-t="navContact">Kontakt</a>
</div></div>
</nav>
<div class="nav-actions"><div id="languages">
<select id="langPicker" aria-label="Language" hidden><option value="cs">CZ</option><option value="sk">SK</option><option value="en">EN</option><option value="es">ES</option></select>
<details><summary aria-label="Jazyk / Language"></summary>
<div class="choices">
<a href="?lang=cs" lang="cs" hreflang="cs">
<svg viewBox="0 0 30 20" aria-hidden="true"><path fill="#fff" d="M0 0h30v20H0z"/><path fill="#d7141a" d="M0 10h30v10H0z"/><path fill="#11457e" d="M0 0l15 10L0 20z"/></svg>Čeština</a>
<a href="?lang=sk" lang="sk" hreflang="sk">
<svg viewBox="0 0 30 20" aria-hidden="true"><path fill="#fff" d="M0 0h30v20H0z"/><path fill="#0b4ea2" d="M0 6.667h30V14H0z"/><path fill="#ee1c25" d="M0 13.333h30V20H0z"/><path fill="#ee1c25" stroke="white" stroke-width=".6" d="M5 5.2h8q1 8-4 10Q4 13 5 5.2z"/><path stroke="white" stroke-width="1" d="M9 6v7M7.3 7.7h3.4M6.5 9.7h5"/><path fill="#0b4ea2" d="M5.9 12.2q.9-1.6 1.8-.5 1.3-2.7 2.6 0 .9-1.1 1.8.5Q11 14 9 14.9q-2-.9-3.1-2.7"/></svg>Slovenčina</a>
<a href="?lang=en" lang="en" hreflang="en">
<svg viewBox="0 0 30 20" aria-hidden="true"><path fill="#012169" d="M0 0h30v20H0z"/><path stroke="white" stroke-width="4" d="M0 0l30 20M0 20L30 0"/><path stroke="#c8102e" stroke-width="1.6" d="M0 0l30 20M0 20L30 0"/><path stroke="white" stroke-width="6.6" d="M15 0v20M0 10h30"/><path stroke="#c8102e" stroke-width="4" d="M15 0v20M0 10h30"/></svg>English</a>
<a href="?lang=es" lang="es" hreflang="es">
<svg viewBox="0 0 30 20" aria-hidden="true"><path fill="#aa151b" d="M0 0h30v20H0z"/><path fill="#f1bf00" d="M0 5h30v10H0z"/><path fill="#aa151b" d="M6 8h4v3q-2 3-4 0zM6 6.8l1 .3 1-.9 1 .9 1-.3-.5 1H6.5z"/><path fill="white" d="M8 8h2v2H8zM6 10h2v2H6zM5 8h.6v4H5zM10.4 8h.6v4h-.6z"/></svg>Español</a>
</div></details></div>
<button type="button" class="burger" id="menuToggle" aria-label="Otevřít nabídku" aria-controls="navigation" aria-expanded="false"><span></span><span></span><span></span></button></div>
</div></header>
<main id="main">
<section class="hero"><picture>
<?php if(mm_photo_state(0)==='original'):?>
  <source media="(max-width: 530px)" srcset="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?fm=webp&amp;fit=crop&amp;w=540&amp;h=690&amp;q=74 1x, https://images.unsplash.com/photo-1519823551278-64ac92734fb1?fm=webp&amp;fit=crop&amp;w=720&amp;h=920&amp;q=74 2x">
  <img class="hero-image" src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?fm=webp&amp;fit=crop&amp;w=1800&amp;q=80"
       srcset="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?fm=webp&amp;fit=crop&amp;w=1100&amp;q=76 1100w, https://images.unsplash.com/photo-1519823551278-64ac92734fb1?fm=webp&amp;fit=crop&amp;w=1800&amp;q=80 1800w"
       sizes="100vw" fetchpriority="high" loading="eager" alt="Atmosféra relaxační masáže">
<?php elseif(mm_photo_state(0)!=='hidden'):?>
<source media="(max-width: 530px)" srcset="<?=mm_photo_url(0,true)?>">
<img class="hero-image" src="<?=mm_photo_url(0)?>" fetchpriority="high" alt="Úvodní fotografie">
<?php endif;?>
</picture><div class="hero-shade"></div>
<div class="container hero-inner"><div class="hero-copy"><span class="eyebrow light" data-t="heroEyebrow">PROSTOR PRO KLID. ČAS PRO SEBE.</span><h1 data-t="heroTitle">Masáže u vás doma <br>v Praze</h1><p data-t="heroText">Nabízím mobilní masáže po celé Praze. Přijedu k vám domů s masážním lehátkem a olejem. Vyberte si relaxační masáž, masáž zad a šíje nebo regeneraci po sportu.</p><div class="intro-price"><strong>60 min &nbsp;·&nbsp; <?=mm_money($p60*100)?></strong><span data-t="travelShort">Pouze Praha · doprava po domluvě</span></div><div class="hero-buttons"><a class="btn btn-gold" href="#rezervace" data-t="heroButton">Domluvit masáž ↗</a><a class="btn btn-outline" href="#sluzby" data-t="heroExplore">Prohlédnout služby</a></div></div><div class="hero-note"><span>✦</span><span data-t="heroNote">Pečující dotek • Klid • Důvěra</span></div></div></section>
<section class="benefits"><div class="container benefits-grid"><div>❁ <span data-t="benefit1">Individuální přístup</span></div><div>≈ <span data-t="benefit2">Uvolnění napětí</span></div><div>♧ <span data-t="benefit3">Regenerace po sportu</span></div><div>♡ <span data-t="benefit4">Respekt a diskrétnost</span></div></div></section>
<section id="sluzby" class="section warm"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="servicesEyebrow">VĚDOMÁ PÉČE O TĚLO</span><h2 data-t="servicesTitle">Jakou masáž si vyberete?</h2><p data-t="servicesLead">Každé setkání přizpůsobuji tomu, co právě potřebujete – relaxaci, regeneraci nebo pozornost konkrétní oblasti.</p></div>
<div class="services-grid">
<article class="service-card"><?php if(mm_photo_state(1)!=='hidden'):?><img src="<?=mm_photo_display(1)?>" alt="Relaxační masáž" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagRelax">UVOLNĚNÍ</span><h3 id="service-holistic" data-t="s1">Celostní relaxační masáž</h3><p data-t="s1d">Harmonická masáž zaměřená na celkové zklidnění a hluboký odpočinek.</p><a href="#rezervace" class="pick-massage" data-focus-choice="holistic" aria-labelledby="pick-holistic service-holistic"><span id="pick-holistic" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(2)!=='hidden'):?><img src="<?=mm_photo_display(2)?>" alt="Lávové kameny a wellness" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagWarm">TEPLO</span><h3 id="service-stones" data-t="s2">Masáž lávovými kameny</h3><p data-t="s2d">Příjemné teplo a klidné tempo masáže podporující svalové uvolnění.</p><a href="#rezervace" class="pick-massage" data-focus-choice="stones" aria-labelledby="pick-stones service-stones"><span id="pick-stones" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(3)!=='hidden'):?><img src="<?=mm_photo_display(3)?>" alt="Klidné prostředí spa" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagSense">SMYSLY</span><h3 id="service-sensual" data-t="s3">Smyslová a tantrická relaxace</h3><p data-t="s3d">Vědomý, respektující nesexuální dotek, dech a hluboké zklidnění.</p><a href="#rezervace" class="pick-massage" data-focus-choice="sensual" aria-labelledby="pick-sensual service-sensual"><span id="pick-sensual" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(4)!=='hidden'):?><img src="<?=mm_photo_display(4)?>" alt="Příprava masážního oleje" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagFocus">CÍLENÁ PÉČE</span><h3 id="service-back" data-t="s4">Masáž zad a šíje</h3><p data-t="s4d">Po dni u počítače se zaměříme na záda, ramena a šíji. Sílu tlaku přizpůsobím vašemu přání.</p><a class="detail-back" href="/masaz-zad-a-sije.php<?=$pageLang==='cs'?'':'?lang='.$pageLang?>"><span data-t="backLink">Jak probíhá masáž zad a šíje</span> ↗</a><a href="#rezervace" class="pick-massage" data-focus-choice="back" aria-labelledby="pick-back service-back"><span id="pick-back" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(5)!=='hidden'):?><img src="<?=mm_photo_display(5)?>" alt="Jemná masáž obličeje" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagFocus">CÍLENÁ PÉČE</span><h3 id="service-head" data-t="s5">Masáž hlavy a obličeje</h3><p data-t="s5d">Jemná relaxace hlavy, spánků a šíje.</p><a href="#rezervace" class="pick-massage" data-focus-choice="head" aria-labelledby="pick-head service-head"><span id="pick-head" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(6)!=='hidden'):?><img src="<?=mm_photo_display(6)?>" alt="Masáž a regenerace" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagSport">SPORT</span><h3 id="service-sport" data-t="s6">Sportovní masáž nohou a lýtek</h3><p data-t="s6d">Regenerační péče pro namáhané nohy po sportu a aktivním dni.</p><a href="#rezervace" class="pick-massage" data-focus-choice="sport" aria-labelledby="pick-sport service-sport"><span id="pick-sport" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(7)!=='hidden'):?><img src="<?=mm_photo_display(7)?>" alt="Horké ručníky a uvolnění" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagWarm">TEPLO</span><h3 id="service-towels" data-t="s7">Horké ručníky</h3><p data-t="s7d">Hřejivý relaxační rituál s teplými ručníky.</p><a href="#rezervace" class="pick-massage" data-focus-choice="towels" aria-labelledby="pick-towels service-towels"><span id="pick-towels" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
<article class="service-card"><?php if(mm_photo_state(8)!=='hidden'):?><img src="<?=mm_photo_display(8)?>" alt="Terapeutický dotek" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagSense">KLID</span><h3 id="service-touch" data-t="s8">Terapeutický dotek</h3><p data-t="s8d">Citlivá práce s dotekem a vnímáním těla v rámci nezdravotnické relaxace.</p><a href="#rezervace" class="pick-massage" data-focus-choice="touch" aria-labelledby="pick-touch service-touch"><span id="pick-touch" data-t="selectCare">Vybrat</span><span aria-hidden="true">↗</span></a></div></article>
</div></div></section>
<section id="cenik" class="section"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="pricingEyebrow">JASNÉ CENY BEZ PŘEKVAPENÍ</span><h2 data-t="pricingTitle">Ceník masáží a balíčky</h2><p data-t="pricingLead">Ceny platí za masáž. Výjezd a případný příplatek za dopravu domluvíme předem. Po domluvě můžete přijít i na adresu Márova 8, Praha 5.</p></div><div class="pricing-grid">
<div class="price-card"><span class="pill" data-t="p1tag">CELOSTNÍ PÉČE</span><h3 data-t="p1title">Celostní masáž</h3><p class="duration">60 min</p><div class="big-price"><?=mm_money($p60*100)?></div><p data-t="p1desc">Individuální masáž podle aktuální potřeby. Vstupní rozhovor je součástí první návštěvy.</p><a href="#rezervace" class="btn btn-dark" data-select-duration="60" data-t="pButton">Vybrat masáž</a></div>
<div class="price-card featured"><span class="pill" data-t="p2tag">HLOUBKOVÉ UVOLNĚNÍ</span><h3 data-t="p2title">Kompletní masáž</h3><p class="duration">180 min</p><div class="big-price"><?=mm_money($p180*100)?></div><p data-t="p2desc">Tříhodinový prostor pro komplexní masážní péči v pohodovém tempu.</p><a href="#rezervace" class="btn btn-gold" data-select-duration="180" data-t="pButton">Vybrat masáž</a></div>
</div><div class="bundle"><div><span class="eyebrow" data-t="bundleEyebrow">PRAVIDELNÁ PÉČE</span><h3 data-t="bundleTitle">Čím více péče, tím výhodněji</h3><p data-t="bundleText">Jedna návštěva za standardní cenu, dvě se slevou 5 % a tři se slevou 10 %. Balíček je jednorázový nákup, nikoli automatické předplatné.</p></div><div class="bundle-choices"><span>1× <b data-t="bundleOne">běžná cena</b></span><span>2× <b>−5 %</b></span><span>3× <b>−10 %</b></span></div></div></div></section>
<section id="o-mne" class="section about-section"><div class="container about-grid"><div class="about-photo"><?php if(mm_photo_state(9)!=='hidden'):?><img src="<?=mm_photo_display(9)?>" alt="Jiří Janoušek – profilová fotografie" loading="lazy"><?php endif;?><div class="photo-caption" data-t="aboutPhotoCaption">Jiří Janoušek • osobní přístup</div></div><div><span class="eyebrow" data-t="aboutEyebrow">O MNĚ</span><h2 data-t="aboutTitle">Jsem Jiří Janoušek.<br>Masáže dělám s respektem.</h2><p data-t="aboutP1">Jsem kvalifikovaný masér s aktivním oprávněním pro masérské, rekondiční a regenerační služby. Celostní masážní praxi rozvíjím od roku 2024.</p><p data-t="aboutP2">Věřím, že dobrá masáž začíná nasloucháním. Každý člověk přichází s jinou zkušeností, potřebami a očekáváním. Proto nejprve mluvíme, teprve potom volíme vhodný postup.</p><div class="verified"><span>✓</span><div><strong data-t="verifiedTitle">Ověřitelné živnostenské oprávnění</strong><p data-t="verifiedText">Masérské, rekondiční a regenerační služby • vázaná živnost • vznik oprávnění 1. 12. 2022 • IČO 13798804</p><a href="https://ares.gov.cz/ekonomicke-subjekty" target="_blank" rel="noopener noreferrer" data-t="registry">Ověřit v ARES ↗</a></div></div></div></div></section>
<section id="prubeh" class="section warm"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="stepsEyebrow">JAK TO PROBÍHÁ</span><h2 data-t="stepsTitle">Začínáme rozhovorem</h2><p data-t="stepsLead">Vstupní konzultace je součástí první návštěvy. Během dalších setkání vždy krátce probereme aktuální potřeby.</p></div><div class="steps"><article><em>01</em><h3 data-t="step1">Krátká vstupní konzultace</h3><p data-t="step1d">Probereme pohybovou zátěž, každodenní návyky, pohodlí při masáži a oblasti, na které se chcete zaměřit.</p></article><article><em>02</em><h3 data-t="step2">Péče na míru</h3><p data-t="step2d">Například záda po dlouhém sezení, šíji při napětí nebo lýtka a nohy u sportovců. Vždy s vaším souhlasem.</p></article><article><em>03</em><h3 data-t="step3">Uvolnění a další plán</h3><p data-t="step3d">Po masáži probereme, jak se cítíte a zda dává smysl pravidelná regenerační péče.</p></article></div><p class="health-note" data-t="healthNote">Masáže jsou relaxační a regenerační služby. Nejde o lékařské vyšetření, fyzioterapii ani léčbu. Při akutních zdravotních obtížích se nejprve poraďte s lékařem.</p></div></section>
<section id="poukazy" class="gift-banner"><div class="container gift-inner"><div><span class="eyebrow light" data-t="giftEyebrow">DARUJTE CHVÍLI KLIDU</span><h2 data-t="giftTitle">Dárkový poukaz, který potěší.</h2><p data-t="giftText">Vyberte masáž nebo výhodný balíček, vyplňte své údaje a získejte QR platbu. Po ověřeném připsání platby obdržíte poukaz e-mailem.</p><a class="btn btn-gold" href="#rezervace" data-select-gift="yes" data-t="giftButton">Koupit dárkový poukaz ↗</a></div><div class="gift-mark">❁<small>MOJE MASÁŽE</small></div></div></section>
<section id="rezervace" class="section booking-section"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="bookEyebrow">VAŠE CHVÍLE KLIDU</span><h2 data-t="bookTitle">Rezervace & objednávka poukazu</h2><p data-t="bookLead">Vyberte si místo, délku masáže a termín nebo darujte poukaz. Čas a místo vám potvrdím osobně.</p></div><div class="booking-grid">
<form id="bookingForm" class="booking-card" novalidate><h3 data-t="choose">Vyberte si svoji péči</h3>
<div class="fields two"><label><span data-t="orderType">Typ objednávky</span><select name="kind" id="kind"><option value="booking" data-t="typeBooking">Rezervace termínu</option><option value="gift" data-t="typeGift">Dárkový poukaz</option></select></label><label><span data-t="massageFocus">Zaměření masáže</span><select name="focus" id="focus"><option value="sport" data-t="focusSport">Sportovní / nohy a lýtka</option><option value="back" data-t="focusBack">Záda, šíje a svaly</option><option value="stones" data-t="focusStones">Lávové kameny</option><option value="towels" data-t="focusTowels">Horké ručníky</option><option value="head" data-t="focusHead">Hlava a obličej</option><option value="touch" data-t="focusTouch">Terapeutický dotek</option><option value="sensual" data-t="focusSensual">Smyslová / tantrická relaxace</option><option value="holistic" data-t="focusHolistic">Celostní relaxační</option></select></label></div>
<div class="fields two"><label><span data-t="duration">Délka jedné masáže</span><select name="duration" id="duration" data-p60="<?=$p60?>" data-p180="<?=$p180?>"><option value="60" data-t="duration60">60 minut • <?=mm_money($p60*100)?></option><option value="180" data-t="duration180">180 minut • <?=mm_money($p180*100)?></option></select></label><label><span data-t="count">Počet masáží v balíčku</span><select name="count" id="count"><option value="1" data-t="count1">1 masáž • standardní cena</option><option value="2" data-t="count2">2 masáže • sleva 5 %</option><option value="3" data-t="count3">3 masáže • sleva 10 %</option></select></label></div>
<div class="currency-choice"><label for="currency"><span data-t="currencyLabel">Měna platby</span><select id="currency" name="currency" aria-describedby="currencyHelp"><option value="CZK">🇨🇿 CZK · česká koruna</option><option value="EUR">🇪🇺 EUR · euro</option></select></label><p id="currencyHelp" role="status" aria-live="polite">Cena v EUR se přepočítává podle kurzu ČNB a zaokrouhluje na celá eura.</p></div>
<label id="placeBox"><span data-t="placeLabel">Místo masáže</span>
<select name="place" id="place">
<option value="visit" data-t="placeVisit">U mě doma – pouze Praha</option>
<option value="studio" data-t="placeStudio">Márova 8 po domluvě</option>
</select></label>
<p class="travel-info" data-t="travelInfo">Výjezdy pouze po Praze. Případný příplatek domluvíme předem. QR platba zahrnuje jen masáže. Do poznámky stačí napsat čtvrť.</p>
<div class="price-summary"><span data-t="totalPrice">Cena masáží</span><strong id="total"><?=mm_money($p60*100)?></strong><small id="discountInfo"></small></div>
<h3 data-t="contactDetails">Kontaktní údaje</h3><div class="fields two"><label><span data-t="name">Jméno a příjmení *</span><input name="name" id="name" type="text" maxlength="100" required autocomplete="name"></label><label><span data-t="email">E-mail *</span><input name="email" id="email" type="email" maxlength="254" required autocomplete="email"></label></div><div class="fields two"><label><span data-t="phone">Telefon *</span><input name="phone" type="tel" maxlength="25" required autocomplete="tel" placeholder="+420"></label><label id="recipientBox" hidden><span data-t="recipient">Jméno obdarovaného (nepovinné)</span><input name="recipient" type="text" maxlength="100"></label><label id="dateBox"><span data-t="prefDate">Preferovaný termín</span><input name="date" id="date" type="date" aria-describedby="slotNotice" autocomplete="off"></label></div>
<label id="timeBox"><span data-t="prefTime">Preferovaná hodina</span><select name="time" id="time"><option value="" data-t="timeAny">Dle domluvy</option><option value="09:00">09:00</option><option value="10:00">10:00</option><option value="11:00">11:00</option><option value="12:00">12:00</option><option value="13:00">13:00</option><option value="14:00">14:00</option><option value="15:00">15:00</option><option value="16:00">16:00</option><option value="17:00">17:00</option><option value="18:00">18:00</option><option value="19:00">19:00</option></select></label>
<p id="slotNotice" class="booking-availability" aria-live="polite">Datum a hodinu můžete zvolit již nyní. Souhlas je potřeba až při odeslání objednávky.</p>
<label><span data-t="note">Čtvrť a případná přání (nepovinné)</span><textarea name="note" maxlength="600" rows="3" data-ph="notePlaceholder" placeholder="Například Nové Butovice, raději jemnější tlak"></textarea></label><p class="form-hint" data-t="noMedical">Citlivé zdravotní informace prosím neposílejte formulářem; probereme je osobně.</p>

<label class="check"><input name="terms" type="checkbox" required><span><span data-t="agreeText">Beru na vědomí zpracování údajů za účelem objednávky a platebního potvrzení.</span> <a href="privacy.php" data-t="privacyLink">Ochrana údajů a podmínky</a>.</span></label><button class="btn btn-dark submit" type="submit" id="sendOrder" data-t="submit">Vytvořit objednávku a QR platbu ↗</button><p id="formStatus" role="status" aria-live="polite"></p></form>
<aside class="booking-side"><div style="<?=mm_photo_state(10)==='hidden'?'display:none':'background-image:url('.mm_photo_display(10).')'?>" class="side-image" role="img" aria-label="Relaxační prostředí"></div><div class="side-content"><span class="eyebrow" data-t="sideEyebrow">VÁŠ ČAS PATŘÍ VÁM</span><h3 data-t="sideTitle">Péče, která začíná nasloucháním.</h3><p data-t="sideText">Rezervace je požadavek na termín; konkrétní čas potvrdím osobně. Poukaz vznikne po potvrzené platbě.</p><div class="side-line">✓ <span data-t="sideOne">Vstupní rozhovor v ceně</span></div><div class="side-line">✓ <span data-t="sideTwo">Transparentní cena</span></div><div class="side-line">✓ <span data-t="sideThree">Přehledná QR platba</span></div></div></aside>
</div><section id="paymentResult" class="payment-result" hidden><div class="payment-info"><span class="eyebrow" data-t="paymentEyebrow">OBJEDNÁVKA VYTVOŘENA</span><h3 data-t="paymentHeading">Vaše platební údaje</h3><p data-t="paymentLead">QR kód načtěte ve své bankovní aplikaci. Platba je dokončena až po připsání na účet a ověření v bance.</p><dl><dt data-t="payAmount">Částka</dt><dd id="payAmountValue"></dd><dt data-t="payAccount">Účet</dt><dd id="payAccountValue">223366333/2010</dd><dt>IBAN</dt><dd id="payIbanValue">CZ82 2010 0000 0002 2336 6333</dd><dt data-t="payVs">Variabilní symbol</dt><dd id="payVsValue"></dd><dt data-t="payStatus">Stav platby</dt><dd id="payState" data-t="pending">Čeká na platbu</dd></dl><button type="button" id="copyPay" class="btn btn-dark" data-t="copy">Kopírovat platební údaje</button><button type="button" id="checkPay" class="btn btn-quiet" data-t="check">Ověřit stav platby</button><a id="paymentPage" class="btn btn-quiet" href="#" target="_blank" rel="noopener noreferrer" hidden>Platební stránka / SEPA instrukce ↗</a><p id="payFeedback" aria-live="polite"></p></div><div class="qr-box"><div id="qrCode"></div><p data-t="qrNote">Naskenujte v mobilním bankovnictví.</p></div></section>
</div></section>
<section class="faq-local" aria-labelledby="faq-head"><div class="container faq-inner">
 <div><span class="eyebrow" data-t="faqLabel">Otázky a odpovědi</span><h2 id="faq-head" data-t="faqTitle">Před první návštěvou</h2></div>
 <div><details><summary><span data-t="q1">Co je potřeba připravit?</span></summary><p data-t="a1">Vyberte klidné místo, kde budete mít soukromí. Před návštěvou spolu probereme, kolik prostoru je potřeba.</p></details>
<details><summary><span data-t="q2">Kolik stojí výjezd?</span></summary><p data-t="a2">Záleží na místě. Napište mi čtvrť a předem se dohodneme na dopravě i případném příplatku. QR platba zahrnuje jen masáže.</p></details>
<details><summary><span data-t="q3">Můžu přijít k vám?</span></summary><p data-t="a3">Ano, po domluvě na adrese Márova 8, Praha 5. Při rezervaci vyberte tuto adresu jako místo masáže.</p></details>
<details><summary><span data-t="q4">Kdy je termín potvrzený?</span></summary><p data-t="a4">Ve formuláři mi navrhnete datum a čas. Termín platí, jakmile si ho společně potvrdíme.</p></details></div>
</div></section>
<section id="kontakt" class="contact-section"><div class="container contact-grid"><div><span class="eyebrow light" data-t="contactEyebrow">KONTAKT</span><h2 data-t="contactTitle">Mobilní masáže v Praze 5 – Stodůlky a Nové Butovice</h2><p data-t="contactDesc">Za masáží nemusíte cestovat. Přijedu k vám do Stodůlek, Nových Butovic i dalších částí Prahy. Při rezervaci stačí uvést čtvrť. Termín a případný příplatek za dopravu si domluvíme předem. Pokud chcete přijít ke mně, vyberte v rezervaci Márovu 8, Praha 5.</p></div><div class="contact-links"><a href="mailto:info@jirijanousek.cz">✉ info@jirijanousek.cz</a><a href="tel:+420777796148">☎ +420 777 796 148</a><a href="https://jirijanousek.cz" target="_blank" rel="noopener">↗ jirijanousek.cz</a></div></div></section>
<section class="section contact-form-section" id="kontaktni-formular">
 <div class="container contact-form-layout">
  <div class="contact-form-intro">
   <span class="eyebrow" data-contact="eyebrow">OSOBNÍ KONTAKT</span>
   <h2 data-contact="title">Napište mi. Rád odpovím.</h2>
   <p data-contact="description">Napište mi dotaz nebo soukromou zpětnou vazbu po masáži. Vaši zprávu na webu nezveřejním.</p>
   <div class="contact-quick"><a href="tel:+420777796148">☎ +420 777 796 148</a><a href="mailto:info@jirijanousek.cz">✉ info@jirijanousek.cz</a></div>
  </div>
  <form id="messageForm" class="contact-form-card" novalidate>
   <div role="status" aria-atomic="true">
    <div id="messageReceipt" class="contact-receipt" hidden>
     <span class="contact-receipt-icon" aria-hidden="true">✓</span>
     <div>
      <h3 data-contact="sentTitle">Zpráva přijata</h3>
      <p data-contact="sent">Děkuji za zprávu. Potvrzení vám přijde e-mailem.</p>
     </div>
    </div>
   </div>
   <div class="fields two">
    <label><span data-contact="name">Jméno a příjmení *</span><input name="name" autocomplete="name" maxlength="120" required></label>
    <label><span data-contact="email">E-mail *</span><input name="email" type="email" maxlength="254" autocomplete="email" required></label>
   </div>
   <div class="fields two">
    <label><span data-contact="phone">Telefon (nepovinný)</span><input name="phone" type="tel" maxlength="25" autocomplete="tel"></label>
    <label><span data-contact="subject">Předmět zprávy *</span><select name="subject" required>
     <option value="Dotaz k masáži" data-contact="subjectMassage">Dotaz k masáži</option>
     <option value="Termíny a rezervace" data-contact="subjectBooking">Termíny a rezervace</option>
     <option value="Dárkové poukazy" data-contact="subjectGift">Dárkové poukazy</option>
     <option value="Zpětná vazba po masáži" data-contact="feedback">Zpětná vazba po masáži</option>
     <option value="Jiný dotaz" data-contact="subjectOther">Jiný dotaz</option>
    </select></label>
   </div>
   <label><span data-contact="message">Vaše zpráva *</span><textarea name="message" rows="5" maxlength="2500" minlength="10" required placeholder="Napište, s čím vám mohu pomoci…"></textarea></label>
   
   <label class="check"><input name="terms" type="checkbox" required><span><span data-contact="consent">Souhlasím se zpracováním údajů pouze pro vyřízení dotazu a odpověď.</span> <a href="privacy.php" data-contact="privacy">Ochrana osobních údajů</a>.</span></label>
   <button id="sendMessage" class="btn btn-dark" type="submit" data-contact="send">Odeslat zprávu ↗</button>
   <p id="messageStatus" role="status" aria-live="polite"></p>
  </form>
 </div>
</section>
</main><footer class="footer"><div class="container footer-inner"><div><strong>❁ DOTYK & KLID</strong><p>Jiří Janoušek · IČO 13798804 · Márova 8, Praha 5</p></div><div><a href="privacy.php" data-t="footerPrivacy">Ochrana údajů a podmínky</a><a class="footer-admin" href="admin.php" rel="nofollow"><span aria-hidden="true">⚙</span> <span data-contact="adminLink">Administrace</span></a><a href="#top" data-t="footerTop">Nahoru ↑</a><span>© <?=date('Y')?> Jiří Janoušek</span></div></div></footer>
<script>
(()=>{
 const root=document.getElementById('languages'),list=root.querySelector('details'),head=root.querySelector('summary'),picker=root.querySelector('select'),links=[...root.querySelectorAll('a')];
 function sync(){
  const active=links.find(a=>a.lang===picker.value)||links[0];
  head.replaceChildren(active.querySelector('svg').cloneNode(true),picker.selectedOptions[0].textContent);
  head.setAttribute('aria-label','Jazyk / Language · '+active.textContent.trim());
  links.forEach(a=>a===active?a.setAttribute('aria-current','true'):a.removeAttribute('aria-current'));
 }
 sync();
 document.addEventListener('DOMContentLoaded',()=>{
  sync();
  picker.addEventListener('change',sync);
  links.forEach(a=>a.addEventListener('click',e=>{
   if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
   e.preventDefault();picker.value=a.lang;picker.dispatchEvent(new Event('change',{bubbles:true}));
   list.open=false;head.focus();
  }));
 });
 list.addEventListener('keydown',e=>{if(e.key==='Escape'){list.open=false;head.focus()}});
 for(const type of ['click','focusin'])document.addEventListener(type,e=>{if(!root.contains(e.target))list.open=false});
})();
</script>
<dialog id="quickDialog" aria-labelledby="quickHeading">
<button type="button" class="quickClose" aria-label="Zavřít">×</button>
<h2 id="quickHeading"></h2><div id="quickContent"></div>
</dialog>
<script>
(()=>{
 const byId=id=>document.getElementById(id);
 const more=byId('moreLinks'),trigger=more.querySelector('.moreToggle'),nav=byId('navigation'),burger=byId('menuToggle');
 const dialog=byId('quickDialog'),body=byId('quickContent'),close=dialog.querySelector('.quickClose');
 const labels={
 cs:["Další", "Vizitka", "Sdílej web", "Zavřít", "Uložit do kontaktů", "Kopírovat odkaz", "Odkaz zkopírován", "Označený odkaz zkopírujte ručně.", "Moje masáže"],
 sk:["Ďalšie", "Vizitka", "Zdieľať web", "Zavrieť", "Uložiť do kontaktov", "Kopírovať odkaz", "Odkaz skopírovaný", "Označený odkaz skopírujte ručne.", "Moje masáže"],
 en:["More", "Contact card", "Share website", "Close", "Save to contacts", "Copy link", "Link copied", "Copy the selected link manually.", "My Massages"],
 es:["Más", "Tarjeta de contacto", "Compartir web", "Cerrar", "Guardar contacto", "Copiar enlace", "Enlace copiado", "Copia el enlace seleccionado.", "Mis masajes"]
 };
 let lang,L;
 function translate(){
  lang=document.documentElement.lang;L=labels[lang]||labels.cs;
  more.querySelectorAll('[data-quick]').forEach(x=>x.textContent=L[x.dataset.quick]);
  close.setAttribute('aria-label',L[3]);
 }
 translate();new MutationObserver(translate).observe(document.documentElement,{attributes:true,attributeFilter:['lang']});
 function expand(open){more.classList.toggle('expanded',open);trigger.setAttribute('aria-expanded',String(open))}
 trigger.onclick=()=>expand(!more.classList.contains('expanded'));
 document.addEventListener('click',e=>{if(!more.contains(e.target)||e.target.closest('a'))expand(false)});
 document.addEventListener('focusin',e=>{if(!more.contains(e.target))expand(false)});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&more.classList.contains('expanded')){expand(false);trigger.focus()}});
 close.onclick=()=>dialog.close();
 dialog.onclose=()=>{(trigger.offsetWidth?trigger:burger).focus({preventScroll:true})};
 function show(title,html){
  byId('quickHeading').textContent=title;body.innerHTML=html;dialog.showModal();dialog.scrollTop=0;close.focus();
 }
 const base='https://moje-masaze.jirijanousek.cz/';
 function card(){
  show(L[1],'<strong>Jiří Janoušek · '+L[8]+'</strong><p>Márova 8, Praha 5</p><p><a href="tel:+420777796148">+420 777 796 148</a><br><a href="mailto:info@jirijanousek.cz">info@jirijanousek.cz</a></p><a class="quickPrimary" download="Jiri-Janousek-Masaze.vcf">'+L[4]+'</a>');
  const data=['BEGIN:VCARD','VERSION:3.0','N:Janoušek;Jiří;;;','FN:Jiří Janoušek','ORG:Moje masáže','TEL;TYPE=CELL:+420777796148','EMAIL:info@jirijanousek.cz','ADR;TYPE=WORK:;;Márova 8;Praha 5;;;Česko','URL:'+base,'END:VCARD',''].join('\r\n');
  const url=URL.createObjectURL(new Blob([data],{type:'text/vcard;charset=utf-8'}));
  body.querySelector('[download]').href=url;
  dialog.addEventListener('close',()=>URL.revokeObjectURL(url),{once:true});
 }
 async function share(){
  const url=base+(lang==='cs'?'':'?lang='+encodeURIComponent(lang));
  if(navigator.share){
   try{await navigator.share({title:document.title,url});return}catch(err){if(err.name==='AbortError')return}
  }
  show(L[2],'<input readonly aria-label="URL"><button class="quickPrimary">'+L[5]+'</button><p role="status"></p>');
  const input=body.querySelector('input'),status=body.querySelector('p');input.value=url;
  body.querySelector('button').onclick=async()=>{
   try{await navigator.clipboard.writeText(url);status.textContent=L[6]}
   catch{input.focus();input.select();status.textContent=L[7]}
  };
 }
 more.querySelectorAll('[data-open]').forEach(btn=>btn.onclick=()=>{
  expand(false);nav.classList.remove('open');burger.setAttribute('aria-expanded','false');
  ({card,share})[btn.dataset.open]();
 });
})();
</script>
</body></html>
