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
?> 
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#1d271d">
<meta name="description" content="Osobní celostní, relaxační a regenerační masáže. Jiří Janoušek, kvalifikovaný masér. Vstupní konzultace, individuální péče a dárkové poukazy.">
<meta name="mm-csrf" content="<?=htmlspecialchars($_SESSION['mm_csrf'],ENT_QUOTES,'UTF-8')?>">
<title>Moje masáže | Dotyk & klid • Jiří Janoušek</title>
<link rel="canonical" href="https://moje-masaze.jirijanousek.cz/">
<link rel="alternate" hreflang="cs" href="https://moje-masaze.jirijanousek.cz/?lang=cs">
<link rel="alternate" hreflang="sk" href="https://moje-masaze.jirijanousek.cz/?lang=sk">
<link rel="alternate" hreflang="en" href="https://moje-masaze.jirijanousek.cz/?lang=en">
<link rel="alternate" hreflang="es" href="https://moje-masaze.jirijanousek.cz/?lang=es">
<meta property="og:type" content="website">
<meta property="og:locale" content="cs_CZ">
<meta property="og:title" content="Moje masáže | Dotyk & klid">
<meta property="og:description" content="Celostní, relaxační a regenerační masáže Jiří Janoušek. Objednejte si svůj čas pro klid nebo darujte masážní poukaz.">
<meta property="og:url" content="https://moje-masaze.jirijanousek.cz/">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"ProfessionalService","name":"Moje masáže – Jiří Janoušek","url":"https://moje-masaze.jirijanousek.cz/","description":"Masérské, rekondiční a regenerační služby. Celostní relaxační masáže a poukazy.","email":"info@jirijanousek.cz","priceRange":"<?=min($p60,$p180)?>–<?=max($p60,$p180)?> CZK","areaServed":{"@type":"City","name":"Praha"}}</script>
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://images.unsplash.com">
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
#moreLinks #extraItems .quickAction{border:1px solid #183f33;border-radius:9px;text-align:center;font-size:17px}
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
#quickDialog figure{margin:0;text-align:center}
#quickDialog figure img{width:100%;height:min(46vh,410px);object-fit:contain;background:#172b20;border-radius:10px}
#quickDialog figcaption{font-weight:600;margin:8px 0}
#quickDialog .arrows{display:flex;align-items:center;justify-content:space-between}
#quickDialog .arrows button{width:48px;height:44px;background:#163e32;color:white;border:0;border-radius:9px;font-size:22px}
@media(min-width:1151px){
 #moreLinks:not(.expanded) #extraItems{display:none}
 #navigation{gap:clamp(8px,1vw,18px)}
}
@media(max-width:1150px){
 #navigation.open{left:auto;right:8px;width:min(360px,calc(100vw - 16px));background:#fcf8ed;border-radius:0 0 16px 16px;padding:12px 20px 20px;overscroll-behavior:contain}
 #navigation.open>*{flex:none}
 #navigation.open>a{color:#193e33;font-weight:600;font-size:15px;white-space:normal;padding:10px;border-bottom:1px solid #163e3217}
 #navigation.open>a.nav-reserve{color:white;margin:8px 0}
 #moreLinks .moreToggle{display:none}
 #extraItems{position:static;width:auto;box-shadow:none;padding:0}
}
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
<button type="button" data-quick="1" data-open="gallery">Galerie</button>
<button type="button" data-quick="2" data-open="teams">Komunita, týmy a klienti</button>
<button type="button" class="quickAction" data-quick="3" data-open="card">Vizitka</button>
<button type="button" class="quickAction shareAction" data-quick="4" data-open="share">Sdílej web</button>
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
<div class="container hero-inner"><div class="hero-copy"><span class="eyebrow light" data-t="heroEyebrow">SOUKROMÝ PROSTOR PRO REGENERACI</span><h1 data-t="heroTitle">Prostor pro klid.<br>Čas pro sebe.</h1><p data-t="heroText">Celostní masáže, vědomý dotek a individuální péče pro tělo i mysl. V bezpečném prostředí, s respektem k vašim potřebám.</p><div class="hero-buttons"><a class="btn btn-gold" href="#rezervace" data-t="heroButton">Objednat masáž ↗</a><a class="btn btn-outline" href="#sluzby" data-t="heroExplore">Prohlédnout služby</a></div></div><div class="hero-note"><span>✦</span><span data-t="heroNote">Pečující dotek • Klid • Důvěra</span></div></div></section>
<section class="benefits"><div class="container benefits-grid"><div>❁ <span data-t="benefit1">Individuální přístup</span></div><div>≈ <span data-t="benefit2">Uvolnění napětí</span></div><div>♧ <span data-t="benefit3">Regenerace po sportu</span></div><div>♡ <span data-t="benefit4">Respekt a diskrétnost</span></div></div></section>
<section id="sluzby" class="section warm"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="servicesEyebrow">VĚDOMÁ PÉČE O TĚLO</span><h2 data-t="servicesTitle">Masáže & služby</h2><p data-t="servicesLead">Každé setkání přizpůsobuji tomu, co právě potřebujete – relaxaci, regeneraci nebo pozornost konkrétní oblasti.</p></div>
<div class="services-grid">
<article class="service-card"><?php if(mm_photo_state(1)!=='hidden'):?><img src="<?=mm_photo_display(1)?>" alt="Relaxační masáž" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagRelax">UVOLNĚNÍ</span><h3 data-t="s1">Celostní relaxační masáž</h3><p data-t="s1d">Harmonická masáž zaměřená na celkové zklidnění a hluboký odpočinek.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(2)!=='hidden'):?><img src="<?=mm_photo_display(2)?>" alt="Lávové kameny a wellness" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagWarm">TEPLO</span><h3 data-t="s2">Lávové kameny</h3><p data-t="s2d">Příjemné teplo a klidné tempo masáže podporující svalové uvolnění.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(3)!=='hidden'):?><img src="<?=mm_photo_display(3)?>" alt="Klidné prostředí spa" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagSense">SMYSLY</span><h3 data-t="s3">Smyslová a tantrická relaxace</h3><p data-t="s3d">Vědomý, respektující nesexuální dotek, dech a hluboké zklidnění.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(4)!=='hidden'):?><img src="<?=mm_photo_display(4)?>" alt="Péče o záda" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagFocus">CÍLENÁ PÉČE</span><h3 data-t="s4">Záda, šíje a svaly</h3><p data-t="s4d">Individuální zaměření na přetížené partie a svalové napětí.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(5)!=='hidden'):?><img src="<?=mm_photo_display(5)?>" alt="Relaxační péče" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagFocus">CÍLENÁ PÉČE</span><h3 data-t="s5">Hlava a obličej</h3><p data-t="s5d">Jemná relaxace hlavy, spánků a šíje.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(6)!=='hidden'):?><img src="<?=mm_photo_display(6)?>" alt="Masáž a regenerace" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagSport">SPORT</span><h3 data-t="s6">Nohy a lýtka sportovců</h3><p data-t="s6d">Regenerační péče pro namáhané nohy po sportu a aktivním dni.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(7)!=='hidden'):?><img src="<?=mm_photo_display(7)?>" alt="Horké ručníky a uvolnění" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagWarm">TEPLO</span><h3 data-t="s7">Horké ručníky</h3><p data-t="s7d">Hřejivý relaxační rituál s teplými ručníky.</p></div></article>
<article class="service-card"><?php if(mm_photo_state(8)!=='hidden'):?><img src="<?=mm_photo_display(8)?>" alt="Terapeutický dotek" loading="lazy"><?php endif;?><div class="service-body"><span class="service-tag" data-t="tagSense">KLID</span><h3 data-t="s8">Terapeutický dotek</h3><p data-t="s8d">Citlivá práce s dotekem a vnímáním těla v rámci nezdravotnické relaxace.</p></div></article>
</div></div></section>
<section id="cenik" class="section"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="pricingEyebrow">JASNÉ CENY BEZ PŘEKVAPENÍ</span><h2 data-t="pricingTitle">Ceník & výhodné balíčky</h2><p data-t="pricingLead">Vyberte délku a počet setkání. Konkrétní zaměření domluvíme během konzultace.</p></div><div class="pricing-grid">
<div class="price-card"><span class="pill" data-t="p1tag">CELOSTNÍ PÉČE</span><h3 data-t="p1title">Celostní masáž</h3><p class="duration">60 min</p><div class="big-price"><?=mm_money($p60*100)?></div><p data-t="p1desc">Individuální masáž podle aktuální potřeby. Vstupní rozhovor je součástí první návštěvy.</p><a href="#rezervace" class="btn btn-dark" data-select-duration="60" data-t="pButton">Vybrat masáž</a></div>
<div class="price-card featured"><span class="pill" data-t="p2tag">HLOUBKOVÉ UVOLNĚNÍ</span><h3 data-t="p2title">Kompletní masáž</h3><p class="duration">180 min</p><div class="big-price"><?=mm_money($p180*100)?></div><p data-t="p2desc">Tříhodinový prostor pro komplexní masážní péči v pohodovém tempu.</p><a href="#rezervace" class="btn btn-gold" data-select-duration="180" data-t="pButton">Vybrat masáž</a></div>
</div><div class="bundle"><div><span class="eyebrow" data-t="bundleEyebrow">PRAVIDELNÁ PÉČE</span><h3 data-t="bundleTitle">Čím více péče, tím výhodněji</h3><p data-t="bundleText">Jedna návštěva za standardní cenu, dvě se slevou 5 % a tři se slevou 10 %. Balíček je jednorázový nákup, nikoli automatické předplatné.</p></div><div class="bundle-choices"><span>1× <b data-t="bundleOne">běžná cena</b></span><span>2× <b>−5 %</b></span><span>3× <b>−10 %</b></span></div></div></div></section>
<section id="o-mne" class="section about-section"><div class="container about-grid"><div class="about-photo"><?php if(mm_photo_state(9)!=='hidden'):?><img src="<?=mm_photo_display(9)?>" alt="Jiří Janoušek – profilová fotografie" loading="lazy"><?php endif;?><div class="photo-caption" data-t="aboutPhotoCaption">Jiří Janoušek • osobní přístup</div></div><div><span class="eyebrow" data-t="aboutEyebrow">O MNĚ</span><h2 data-t="aboutTitle">Jsem Jiří Janoušek.<br>Masáže dělám s respektem.</h2><p data-t="aboutP1">Jsem kvalifikovaný masér s aktivním oprávněním pro masérské, rekondiční a regenerační služby. Celostní masážní praxi rozvíjím od roku 2024.</p><p data-t="aboutP2">Věřím, že dobrá masáž začíná nasloucháním. Každý člověk přichází s jinou zkušeností, potřebami a očekáváním. Proto nejprve mluvíme, teprve potom volíme vhodný postup.</p><div class="verified"><span>✓</span><div><strong data-t="verifiedTitle">Ověřitelné živnostenské oprávnění</strong><p data-t="verifiedText">Masérské, rekondiční a regenerační služby • vázaná živnost • vznik oprávnění 1. 12. 2022 • IČO 13798804</p><a href="https://ares.gov.cz/ekonomicke-subjekty" target="_blank" rel="noopener noreferrer" data-t="registry">Ověřit v ARES ↗</a></div></div></div></div></section>
<section id="prubeh" class="section warm"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="stepsEyebrow">JAK TO PROBÍHÁ</span><h2 data-t="stepsTitle">Začínáme rozhovorem</h2><p data-t="stepsLead">Vstupní konzultace je součástí první návštěvy. Během dalších setkání vždy krátce probereme aktuální potřeby.</p></div><div class="steps"><article><em>01</em><h3 data-t="step1">Krátká vstupní konzultace</h3><p data-t="step1d">Probereme pohybovou zátěž, každodenní návyky, pohodlí při masáži a oblasti, na které se chcete zaměřit.</p></article><article><em>02</em><h3 data-t="step2">Péče na míru</h3><p data-t="step2d">Například záda po dlouhém sezení, šíji při napětí nebo lýtka a nohy u sportovců. Vždy s vaším souhlasem.</p></article><article><em>03</em><h3 data-t="step3">Uvolnění a další plán</h3><p data-t="step3d">Po masáži probereme, jak se cítíte a zda dává smysl pravidelná regenerační péče.</p></article></div><p class="health-note" data-t="healthNote">Masáže jsou relaxační a regenerační služby. Nejde o lékařské vyšetření, fyzioterapii ani léčbu. Při akutních zdravotních obtížích se nejprve poraďte s lékařem.</p></div></section>
<section id="poukazy" class="gift-banner"><div class="container gift-inner"><div><span class="eyebrow light" data-t="giftEyebrow">DARUJTE CHVÍLI KLIDU</span><h2 data-t="giftTitle">Dárkový poukaz, který potěší.</h2><p data-t="giftText">Vyberte masáž nebo výhodný balíček, vyplňte své údaje a získejte QR platbu. Po ověřeném připsání platby obdržíte poukaz e-mailem.</p><a class="btn btn-gold" href="#rezervace" data-select-gift="yes" data-t="giftButton">Koupit dárkový poukaz ↗</a></div><div class="gift-mark">❁<small>MOJE MASÁŽE</small></div></div></section>
<section id="rezervace" class="section booking-section"><div class="container"><div class="section-heading"><span class="eyebrow" data-t="bookEyebrow">VAŠE CHVÍLE KLIDU</span><h2 data-t="bookTitle">Rezervace & objednávka poukazu</h2><p data-t="bookLead">Vyplňte jednoduchý formulář. Zobrazíme přesnou cenu, platební QR kód a další postup.</p></div><div class="booking-grid">
<form id="bookingForm" class="booking-card" novalidate><h3 data-t="choose">Vyberte si svoji péči</h3>
<div class="fields two"><label><span data-t="orderType">Typ objednávky</span><select name="kind" id="kind"><option value="booking" data-t="typeBooking">Rezervace termínu</option><option value="gift" data-t="typeGift">Dárkový poukaz</option></select></label><label><span data-t="massageFocus">Zaměření masáže</span><select name="focus" id="focus"><option value="sport" data-t="focusSport">Sportovní / nohy a lýtka</option><option value="back" data-t="focusBack">Záda, šíje a svaly</option><option value="stones" data-t="focusStones">Lávové kameny</option><option value="towels" data-t="focusTowels">Horké ručníky</option><option value="head" data-t="focusHead">Hlava a obličej</option><option value="touch" data-t="focusTouch">Terapeutický dotek</option><option value="sensual" data-t="focusSensual">Smyslová / tantrická relaxace</option><option value="holistic" data-t="focusHolistic">Celostní relaxační</option></select></label></div>
<div class="fields two"><label><span data-t="duration">Délka jedné masáže</span><select name="duration" id="duration" data-p60="<?=$p60?>" data-p180="<?=$p180?>"><option value="60" data-t="duration60">60 minut • <?=mm_money($p60*100)?></option><option value="180" data-t="duration180">180 minut • <?=mm_money($p180*100)?></option></select></label><label><span data-t="count">Počet masáží v balíčku</span><select name="count" id="count"><option value="1" data-t="count1">1 masáž • standardní cena</option><option value="2" data-t="count2">2 masáže • sleva 5 %</option><option value="3" data-t="count3">3 masáže • sleva 10 %</option></select></label></div>
<div class="currency-choice"><label for="currency"><span data-t="currencyLabel">Měna platby</span><select id="currency" name="currency" aria-describedby="currencyHelp"><option value="CZK">🇨🇿 CZK · česká koruna</option><option value="EUR">🇪🇺 EUR · euro</option></select></label><p id="currencyHelp" role="status" aria-live="polite">Cena v EUR se přepočítává podle kurzu ČNB a zaokrouhluje na celá eura.</p></div>
<div class="price-summary"><span data-t="totalPrice">Celková cena</span><strong id="total"><?=mm_money($p60*100)?></strong><small id="discountInfo"></small></div>
<h3 data-t="contactDetails">Kontaktní údaje</h3><div class="fields two"><label><span data-t="name">Jméno a příjmení *</span><input name="name" id="name" type="text" maxlength="100" required autocomplete="name"></label><label><span data-t="email">E-mail *</span><input name="email" id="email" type="email" maxlength="254" required autocomplete="email"></label></div><div class="fields two"><label><span data-t="phone">Telefon *</span><input name="phone" type="tel" maxlength="25" required autocomplete="tel" placeholder="+420"></label><label id="recipientBox" hidden><span data-t="recipient">Jméno obdarovaného (nepovinné)</span><input name="recipient" type="text" maxlength="100"></label><label id="dateBox"><span data-t="prefDate">Preferovaný termín</span><input name="date" id="date" type="date" aria-describedby="slotNotice" autocomplete="off"></label></div>
<label id="timeBox"><span data-t="prefTime">Preferovaná hodina</span><select name="time" id="time"><option value="" data-t="timeAny">Dle domluvy</option><option value="09:00">09:00</option><option value="10:00">10:00</option><option value="11:00">11:00</option><option value="12:00">12:00</option><option value="13:00">13:00</option><option value="14:00">14:00</option><option value="15:00">15:00</option><option value="16:00">16:00</option><option value="17:00">17:00</option><option value="18:00">18:00</option><option value="19:00">19:00</option></select></label>
<p id="slotNotice" class="booking-availability" aria-live="polite">Datum a hodinu můžete zvolit již nyní. Souhlas je potřeba až při odeslání objednávky.</p>
<label><span data-t="note">Poznámka nebo přání (nepovinné)</span><textarea name="note" maxlength="600" rows="3" data-ph="notePlaceholder" placeholder="Co by vám pomohlo cítit se při masáži dobře?"></textarea></label><p class="form-hint" data-t="noMedical">Citlivé zdravotní informace prosím neposílejte formulářem; probereme je osobně.</p>

<label class="check"><input name="terms" type="checkbox" required><span><span data-t="agreeText">Beru na vědomí zpracování údajů za účelem objednávky a platebního potvrzení.</span> <a href="privacy.php" data-t="privacyLink">Ochrana údajů a podmínky</a>.</span></label><button class="btn btn-dark submit" type="submit" id="sendOrder" data-t="submit">Vytvořit objednávku a QR platbu ↗</button><p id="formStatus" role="status" aria-live="polite"></p></form>
<aside class="booking-side"><div style="<?=mm_photo_state(10)==='hidden'?'display:none':'background-image:url('.mm_photo_display(10).')'?>" class="side-image" role="img" aria-label="Relaxační prostředí"></div><div class="side-content"><span class="eyebrow" data-t="sideEyebrow">VÁŠ ČAS PATŘÍ VÁM</span><h3 data-t="sideTitle">Péče, která začíná nasloucháním.</h3><p data-t="sideText">Rezervace je požadavek na termín; konkrétní čas potvrdím osobně. Poukaz vznikne po potvrzené platbě.</p><div class="side-line">✓ <span data-t="sideOne">Vstupní rozhovor v ceně</span></div><div class="side-line">✓ <span data-t="sideTwo">Transparentní cena</span></div><div class="side-line">✓ <span data-t="sideThree">Přehledná QR platba</span></div></div></aside>
</div><section id="paymentResult" class="payment-result" hidden><div class="payment-info"><span class="eyebrow" data-t="paymentEyebrow">OBJEDNÁVKA VYTVOŘENA</span><h3 data-t="paymentHeading">Vaše platební údaje</h3><p data-t="paymentLead">QR kód načtěte ve své bankovní aplikaci. Platba je dokončena až po připsání na účet a ověření v bance.</p><dl><dt data-t="payAmount">Částka</dt><dd id="payAmountValue"></dd><dt data-t="payAccount">Účet</dt><dd id="payAccountValue">223366333/2010</dd><dt>IBAN</dt><dd id="payIbanValue">CZ82 2010 0000 0002 2336 6333</dd><dt data-t="payVs">Variabilní symbol</dt><dd id="payVsValue"></dd><dt data-t="payStatus">Stav platby</dt><dd id="payState" data-t="pending">Čeká na platbu</dd></dl><button type="button" id="copyPay" class="btn btn-dark" data-t="copy">Kopírovat platební údaje</button><button type="button" id="checkPay" class="btn btn-quiet" data-t="check">Ověřit stav platby</button><a id="paymentPage" class="btn btn-quiet" href="#" target="_blank" rel="noopener noreferrer" hidden>Platební stránka / SEPA instrukce ↗</a><p id="payFeedback" aria-live="polite"></p></div><div class="qr-box"><div id="qrCode"></div><p data-t="qrNote">Naskenujte v mobilním bankovnictví.</p></div></section>
</div></section>
<section id="kontakt" class="contact-section"><div class="container contact-grid"><div><span class="eyebrow light" data-t="contactEyebrow">KONTAKT</span><h2 data-t="contactTitle">Rád vám odpovím na otázky.</h2><p data-t="contactDesc">Masáže a konzultace nabízím podle domluvy u vás nebo na adrese Márova 8, Praha 5.</p></div><div class="contact-links"><a href="mailto:info@jirijanousek.cz">✉ info@jirijanousek.cz</a><a href="tel:+420777796148">☎ +420 777 796 148</a><a href="https://jirijanousek.cz" target="_blank" rel="noopener">↗ jirijanousek.cz</a></div></div></section>
<section class="section contact-form-section" id="kontaktni-formular">
 <div class="container contact-form-layout">
  <div class="contact-form-intro">
   <span class="eyebrow" data-contact="eyebrow">OSOBNÍ KONTAKT</span>
   <h2 data-contact="title">Napište mi. Rád odpovím.</h2>
   <p data-contact="description">Máte otázku k masážím, volným termínům nebo dárkovým poukazům? Nechte mi zprávu. Odpověď dostanete osobně.</p>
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
 cs:['Další','Galerie','Komunita, týmy a klienti','Vizitka','Sdílej web','Zavřít','Předchozí','Další','Domlouváte masáže pro skupinu nebo hledáte dárek pro svůj tým či klienty? Napište mi počet osob, místo a preferovaný termín. Společně probereme možnosti.','Napsat zprávu','Uložit do kontaktů','Kopírovat odkaz','Odkaz zkopírován','Označený odkaz zkopírujte ručně.','Fotografie zatím nejsou k dispozici.','Moje masáže'],
 sk:['Ďalšie','Galéria','Komunita, tímy a klienti','Vizitka','Zdieľať web','Zavrieť','Predchádzajúca','Ďalšia','Plánujete masáže pre skupinu alebo hľadáte darček pre tím či klientov? Napíšte mi počet osôb, miesto a termín. Spoločne preberieme možnosti.','Napísať správu','Uložiť do kontaktov','Kopírovať odkaz','Odkaz skopírovaný','Označený odkaz skopírujte ručne.','Fotografie zatiaľ nie sú k dispozícii.','Moje masáže'],
 en:['More','Gallery','Community, teams and clients','Contact card','Share website','Close','Previous','Next','Planning massages for a group or looking for a gift for your team or clients? Send me the group size, location and preferred date so we can discuss the options.','Send an enquiry','Save to contacts','Copy link','Link copied','Copy the selected link manually.','No photos available yet.','My Massages'],
 es:['Más','Galería','Comunidad, equipos y clientes','Tarjeta de contacto','Compartir web','Cerrar','Anterior','Siguiente','¿Organizas masajes para un grupo o buscas un regalo para tu equipo o tus clientes? Dime cuántas personas son, el lugar y la fecha que prefieres para que veamos las opciones.','Escribirme','Guardar contacto','Copiar enlace','Enlace copiado','Copia el enlace seleccionado.','Aún no hay fotos disponibles.','Mis masajes']
 };
 let lang,L;
 function translate(){
  lang=document.documentElement.lang;L=labels[lang]||labels.cs;
  more.querySelectorAll('[data-quick]').forEach(x=>x.textContent=L[x.dataset.quick]);
  close.setAttribute('aria-label',L[5]);
 }
 translate();new MutationObserver(translate).observe(document.documentElement,{attributes:true,attributeFilter:['lang']});
 function expand(open){more.classList.toggle('expanded',open);trigger.setAttribute('aria-expanded',String(open))}
 trigger.onclick=()=>expand(!more.classList.contains('expanded'));
 document.addEventListener('click',e=>{if(!more.contains(e.target)||e.target.closest('a'))expand(false)});
 document.addEventListener('focusin',e=>{if(!more.contains(e.target))expand(false)});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&more.classList.contains('expanded')){expand(false);trigger.focus()}});
 close.onclick=()=>dialog.close();
 dialog.onclose=()=>{dialog.onkeydown=null;(trigger.offsetWidth?trigger:burger).focus({preventScroll:true})};
 function show(title,html){
  byId('quickHeading').textContent=title;body.innerHTML=html;dialog.showModal();dialog.scrollTop=0;close.focus();
 }
 function gallery(){
  const imgs=[...document.querySelectorAll('.service-card img')];
  if(!imgs.length)return show(L[1],L[14]);
  show(L[1],'<figure><img><figcaption aria-live="polite"></figcaption></figure><div class="arrows"><button>←</button><span></span><button>→</button></div>');
  const photo=body.querySelector('img'),buttons=body.querySelectorAll('button');
  let i=0;
  function move(delta){
   i=(i+delta+imgs.length)%imgs.length;photo.src=imgs[i].src;
   photo.alt=imgs[i].closest('article').querySelector('h3').textContent;
   body.querySelector('figcaption').textContent=photo.alt;
   body.querySelector('span').textContent=(i+1)+' / '+imgs.length;
  }
  buttons.forEach((b,j)=>{b.setAttribute('aria-label',L[6+j]);b.onclick=()=>move(j?1:-1)});
  dialog.onkeydown=e=>{if(e.key==='ArrowRight')move(1);if(e.key==='ArrowLeft')move(-1)};
  move(0);
 }
 function teams(){
  show(L[2],'<p>'+L[8]+'</p><a class="quickPrimary" href="#kontaktni-formular">'+L[9]+'</a>');
  body.querySelector('a').onclick=()=>{
   dialog.close();
   const form=byId('messageForm');
   if(!form.elements.message.value.trim()&&form.elements.subject.selectedIndex===0)form.elements.subject.value='Jiný dotaz';
  };
 }
 const base='https://moje-masaze.jirijanousek.cz/';
 function card(){
  show(L[3],'<strong>Jiří Janoušek · '+L[15]+'</strong><p>Márova 8, Praha 5</p><p><a href="tel:+420777796148">+420 777 796 148</a><br><a href="mailto:info@jirijanousek.cz">info@jirijanousek.cz</a></p><a class="quickPrimary" download="Jiri-Janousek-Masaze.vcf">'+L[10]+'</a>');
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
  show(L[4],'<input readonly aria-label="URL"><button class="quickPrimary">'+L[11]+'</button><p role="status"></p>');
  const input=body.querySelector('input'),status=body.querySelector('p');input.value=url;
  body.querySelector('button').onclick=async()=>{
   try{await navigator.clipboard.writeText(url);status.textContent=L[12]}
   catch{input.focus();input.select();status.textContent=L[13]}
  };
 }
 more.querySelectorAll('[data-open]').forEach(btn=>btn.onclick=()=>{
  expand(false);nav.classList.remove('open');burger.setAttribute('aria-expanded','false');
  ({gallery,teams,card,share})[btn.dataset.open]();
 });
})();
</script>
</body></html>
