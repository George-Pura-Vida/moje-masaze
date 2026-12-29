<?php
declare(strict_types=1);
require_once __DIR__.'/lib.php';
header('Content-Type: text/html; charset=utf-8');
$price = (int)mm_tariff()['p60'];
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masáž zad a šíje u vás doma | Praha 5 – Stodůlky</title>
<meta name="description" content="Masáž zad, ramen a šíje u vás doma v Praze 5. Přijedu do Stodůlek i Nových Butovic. Výjezd a případný příplatek si domluvíme předem.">
<link rel="canonical" href="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php">
<link rel="icon" href="/favicon.svg">
<meta property="og:type" content="website">
<meta property="og:locale" content="cs_CZ">
<meta property="og:title" content="Masáž zad a šíje u vás doma | Praha 5 – Stodůlky">
<meta property="og:description" content="Masáž zad, ramen a šíje u vás doma v Praze 5. Přijedu do Stodůlek i Nových Butovic. Výjezd a případný příplatek si domluvíme předem.">
<meta property="og:url" content="https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php">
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
  "name": "Masáž zad a šíje",
  "serviceType": "Masáž zad, ramen a šíje",
  "url": "https://moje-masaze.jirijanousek.cz/masaz-zad-a-sije.php",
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
    "url": "https://moje-masaze.jirijanousek.cz/?focus=back#rezervace"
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
</style>
</head>
<body>
<header><nav class="container bar" aria-label="Navigace"><a href="/"><span class="wordmark">❁ Dotyk &amp; klid</span></a><a href="/#sluzby">Všechny masáže</a></nav></header>
<main>
<section class="container intro">
<div>
<div class="kicker">Praha 5 · Stodůlky a Nové Butovice</div>
<h1>Masáž zad a šíje u vás doma</h1>
<p>Po dni u počítače nebo dlouhé cestě autem možná nejvíc oceníte chvíli klidu. Přijedu za vámi a společně vybereme, kolik času věnujeme šíji, ramenům, prostoru mezi lopatkami nebo bedrům.</p>
<p class="fee">60 minut · <?=mm_money($price*100)?></p>
<p>Výjezd a případný příplatek za dopravu domluvíme předem. QR platba zahrnuje jen masáž.</p>
<a class="cta" href="/?focus=back#rezervace">Vybrat termín masáže zad a šíje ↗</a>
</div>
<?php if(mm_photo_state(1)!=='hidden'):?>
<img src="<?=mm_photo_display(1)?>" alt="Masáž zad" fetchpriority="high" width="720" height="640">
<?php endif;?>
</section>
<section class="info"><div class="container columns">
<div><h2>Jak návštěva probíhá?</h2>
<p>Na začátku mi řeknete, kde cítíte napětí a kterým místům se mám vyhnout. Domluvíme se na síle tlaku. Kdykoliv během masáže můžete požádat o změnu nebo přestávku.</p>
<p>Doma si vyberte klidné místo, kde budete mít soukromí. Před návštěvou spolu probereme, kolik prostoru bude potřeba.</p></div>
<div><h2>Kam přijedu?</h2>
<p>Jezdím za klienty do Stodůlek a Nových Butovic v Praze 5. Při rezervaci stačí do poznámky napsat čtvrť. Přesnou adresu a čas si potvrdíme osobně.</p>
<p>Po předchozí domluvě můžete přijít i ke mně na adresu Márova 8, Praha 5. V rezervačním formuláři zvolte tuto možnost místo výjezdu.</p></div>
</div></section>
<section class="container end">
<h2>Chcete se nejdřív domluvit?</h2>
<p>Zavolejte mi na <a href="tel:+420777796148">+420 777 796 148</a> nebo <a href="/#kontaktni-formular">napište zprávu</a>. Rád s vámi proberu místo i zaměření masáže.</p>
<a class="cta" href="/?focus=back#rezervace">Domluvit masáž ↗</a>
</section>
</main>
<footer><div class="container bar"><span>Jiří Janoušek · IČO 13798804</span><a href="/#cenik">Ceník a balíčky</a><a href="/privacy.php">Podmínky a soukromí</a></div></footer>
</body></html>
