<?php
if(empty($authenticated))exit;
$tar=mm_tariff();$design=mm_design();
function mm_hidden(string $action): void { ?>
<input type="hidden" name="csrf" value="<?=h(mm_csrf())?>"><input type="hidden" name="action" value="<?=$action?>">
<?php }
function mm_num($k,$label,$min=0,$max=99999){
 global $tar; ?>
<label><?=h($label)?><input type="number" name="<?=$k?>" required min="<?=$min?>" max="<?=$max?>" value="<?=$tar[$k]?>"></label>
<?php } ?>
<style>
#studio details{background:white;border:1px solid #dfd6c6;border-radius:14px;padding:17px;margin:12px 0}
#studio summary{cursor:pointer;font:bold 1.05rem system-ui;color:#254331}
#studio h3{margin:22px 0 10px}
#studio label{display:grid;gap:6px;min-width:0;font:600 14px system-ui;align-content:end}
#studio input:not([type=hidden]),#studio select{width:100%;min-width:0;height:44px;background:white;color:#243527;border:1px solid #b7c5b9;border-radius:8px;padding:8px;font-size:16px}
#studio input[type=checkbox]{width:20px;height:20px;vertical-align:middle}
#studio .gridInputs{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));gap:14px;margin:12px 0}
#studio .rowPrice{display:grid;grid-template-columns:2fr 1fr 1fr 1.3fr;gap:14px;align-items:center;padding:12px 0;border-bottom:1px solid #e8e4de}
#studio a{color:#315c41;font-weight:bold}
#studio output{display:block;color:#264531;font-weight:bold}
#studio .calcBox{padding:16px;background:#eff4ed;border-radius:12px;line-height:1.6}
#studio button{margin:6px 0;white-space:normal}
#studio .muted{color:#59645b;font-size:.92rem;line-height:1.5}
#studio .warn{color:#983d1b}
#studio iframe{display:block;border:1px solid #aaa;border-radius:8px;margin:auto;background:white;width:100%;height:650px}
#studio .layout{display:grid;grid-template-columns:310px minmax(0,1fr);gap:18px}
#studio .controls{max-height:660px;overflow:auto;padding-right:10px}
#studio .controls .gridInputs{grid-template-columns:repeat(2,minmax(0,1fr))}
@media(max-width:800px){#studio .layout{display:block}#studio .controls{max-height:330px}#studio .rowPrice{grid-template-columns:1.35fr 1fr}#studio iframe{height:470px}}
#studio .shapes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;padding:4px;margin:6px 0 16px}
#studio .shapes button{padding:9px 3px;min-height:44px;background:white;color:#243b2b;border:1px solid #90a28d;margin:0;font-size:14px}
#studio .shapes button[aria-pressed=true]{background:#243b2b;color:white;outline:2px solid #b5824d;outline-offset:2px}
#studio .shapeLine{display:grid;grid-template-columns:minmax(0,1fr) 76px;align-items:center;gap:12px;margin:4px 0 12px}
#studio .shapeLine input[type=range]{accent-color:#305135;padding:0;cursor:pointer}
#studio .shapeLine input[type=number]{padding:6px}
#studio .shapeDemo{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin:10px 0 16px}
#studio .shapeDemo div{padding:14px 5px;text-align:center;border:1px solid #decfb9;background:#fff}
#studio .shapeDemo div+div{background:#29382b}
#studio .shapeDemo span{display:inline-block;font:600 13px system-ui;padding:9px 7px;background:#18241d;color:white;border:1px solid transparent}
#studio .shapeDemo div+div span{background:linear-gradient(125deg,#c99a64,#8a562f);border-color:#e0b989}
</style>
<div id="studio">
<details id="pricing"><summary>Ceny, náklady a konkurence</summary>
<form method="post" id="tariff">
<?php mm_hidden('save_tariff'); ?>
<input type="hidden" name="rev" value="<?=$tar['rev']?>">
<h3>Praha 5 · srovnání pěti nabídek</h3>
<p class="muted">Jde o různé druhy masáží. Přepočet na 60 minut slouží pro orientaci. Kontrola webů pouze nabídne nová čísla. Pro uložení je převezměte a potvrďte datum.</p>
<button type="button" id="marketCheck">Zkontrolovat 5 ceníků</button>
<?php foreach(mm_sources() as $i=>[$name,$kind,$minutes,$url]):?>
<div class="rowPrice" data-min="<?=$minutes?>">
<div><a href="<?=h($url)?>" target="_blank" rel="noopener noreferrer"><?=h($name)?> ↗</a><br><?=h($kind)?></div>
<?php mm_num('c'.$i,$minutes.' min · Kč',1);?><output></output><div class="muted" role="status">Uložená cena</div>
</div><?php endforeach;?>
<div class="gridInputs"><label>Datum srovnání<input type="date" name="date" required value="<?=h($tar['date'])?>"></label><div class="calcBox" id="median"></div></div>
<h3>Kolik stojí jedna návštěva</h3>
<p class="muted">Výchozí náklady jsou modelové. Fixní náklady zahrnují například nájem a energie. Placené hodiny počítejte bez přípravy. Odměna za práci zahrnuje i přípravu. Marže je podíl z ceny po odečtení všech zadaných nákladů včetně odměny. Výpočet nezohledňuje daně.</p>
<div class="gridInputs"><?php
mm_num('fixed','Fixní náklady · Kč/měsíc',0,1000000);
mm_num('hours','Placené hodiny/měsíc',1,744);
mm_num('supply','Olej, prádlo aj. · Kč/návštěva');
mm_num('gap','Příprava a úklid · min',0,180);
mm_num('target','Odměna · Kč/h práce');
mm_num('fee','Poplatek z tržby · %',0,30);
mm_num('margin','Cílová marže · %',0,60);
?></div>
<h3>Prodejní ceny a výsledek</h3>
<div class="gridInputs">
<?php foreach([60,180] as $minutes):?>
<div class="calcBox">
<?php mm_num('p'.$minutes,$minutes.' minut · cena v Kč',1);?>
<p id="report<?=$minutes?>"></p>
<button type="button" data-use="<?=$minutes?>">Použít návrh</button>
</div>
<?php endforeach;?>
</div>
<p class="muted">Návrh bere vyšší z mediánu za odpovídající čas a ceny potřebné pro cílovou marži. Zaokrouhluje nahoru na 10 Kč. U 180 minut jde o trojnásobek hodinového srovnání. Slevy 5 a 10 % se počítají zvlášť.</p>
<button id="savePrices">Uložit kalkulaci a ceny</button>
</form></details>
<details id="createOrder"><summary>+ Přidat objednávku nebo poukaz</summary>
<form method="post" id="manualOrder"><?php mm_hidden('manual_order');?>
<div class="gridInputs">
<label>Typ<select name="kind"><option value="booking">Rezervace</option><option value="gift">Dárkový poukaz</option></select></label>
<label>Služba<select name="focus"><?php foreach(MM_FOCUS as $key=>$label):?><option value="<?=$key?>"><?=h($label)?></option><?php endforeach;?></select></label>
<label>Délka<select name="duration"><?php foreach([60,180] as $m):?><option value="<?=$m?>" data-price="<?=$tar['p'.$m]?>"><?=$m?> min · <?=mm_money($tar['p'.$m]*100)?></option><?php endforeach;?></select></label>
<label>Počet<select name="count"><option value="1">1</option><option value="2">2 (−5 %)</option><option value="3">3 (−10 %)</option></select></label>
<label>Jméno klienta<input name="name" required maxlength="120"></label>
<label>E-mail<input type="email" name="email" required></label>
<label>Telefon<input name="phone" type="tel" required maxlength="25"></label>
<label>Obdarovaný<input name="recipient" maxlength="120"></label>
<label>Datum (volitelné)<input type="date" name="date"></label>
<label>Čas (volitelný)<select name="time"><option value="">Po dohodě</option><?php for($i=9;$i<=19;$i++)echo '<option>'.sprintf('%02d:00',$i).'</option>';?></select></label>
<label>Poznámka<input name="note" maxlength="650"></label></div>
<input type="hidden" name="expected_amount_cents" disabled>
<output id="manualTotal"></output>
<p><input id="termsManual" required type="checkbox" name="terms"> <label style="display:inline" for="termsManual">Klient souhlasil s objednávkou a podmínkami.</label></p>
<button>Vytvořit a odeslat platební údaje</button>
<p class="muted">Termín následně potvrďte v přehledu objednávek. Zrušení termínu samo nevrací platbu.</p>
</form></details>
<details id="photos"><summary>Fotografie · nahrát, vyměnit nebo smazat</summary>
<p>Vyberte umístění a obrázek JPG, PNG nebo WebP do 25 MB. Před odesláním se zmenší a převede na WebP. Polohu a zvětšení upravíte v části Vzhled.</p>
<form method="post" id="photoManager" enctype="multipart/form-data">
<?php mm_hidden('edit_photo');?>
<div class="gridInputs"><label>Umístění<select name="slot" id="slot">
<?php foreach(mm_images() as $id=>$name):?>
<option data-url="<?=mm_photo_display($id)?>" value="<?=$id?>"><?=h($name)?> · <?=match(mm_photo_state($id)){'hidden'=>'bez fotky','original'=>'původní',default=>'vlastní WebP'}?></option>
<?php endforeach;?></select></label>
<label>Nová fotografie<input type="file" id="photoFile" accept="image/jpeg,image/png,image/webp"></label></div>
<img id="photoPreview" style="display:block;max-width:100%;max-height:290px;border-radius:12px" alt="Náhled fotografie">
<output id="photoStatus" aria-live="polite"></output>
<button name="mode" value="upload" disabled>Nahrát a zveřejnit</button>
<button name="mode" value="hidden" style="background:#943928">Smazat fotografii</button>
<button name="mode" value="original">Obnovit původní</button>
</form></details>
<details id="appearance"><summary>Vzhled · tvar tlačítek, barvy a fotografie</summary>
<form method="post" id="look"><?php mm_hidden('save_design');?>
<input type="hidden" name="version" value="<?=$design['rev']?>">
<p class="muted">Změny se projeví v náhledu. Zkontrolujte čitelnost na světlém i tmavém pozadí.</p>
<div class="layout"><div class="controls">
<div id="shapeSettings">
<h3 style="margin-top:0">Tvar tlačítek</h3>
<div class="shapes" role="group" aria-label="Předvolby zaoblení">
<?php foreach([0=>'Hranatá',6=>'Jemné rohy',14=>'Zaoblená',50=>'Oválná'] as $r=>$title):?>
<button type="button" data-radius="<?=$r?>" style="border-radius:<?=$r?>px"><?=$title?></button>
<?php endforeach;?>
</div>
<?php $shapeFields=['radius','cardRadius','edgeWidth'];foreach($shapeFields as $key):
 $field=mm_fields()[$key];$cur=$design[$key]??$field[1];?>
<label for="px-<?=$key?>"><?=$field[0]?> (px)</label>
<div class="shapeLine">
<input type="range" min="0" max="<?=$field[3]?>" value="<?=$cur?>" aria-label="<?=$field[0]?> v pixelech" data-slide="<?=$key?>">
<input type="number" id="px-<?=$key?>" name="<?=$key?>" required min="0" max="<?=$field[3]?>" data-default="<?=$field[1]?>" value="<?=$cur?>">
</div>
<?php endforeach;?>
<div class="shapeDemo" aria-hidden="true"><div><span>Vybrat masáž</span></div><div><span>Vybrat masáž</span></div></div>
<button type="button" id="showCards">Ukázat ceník v náhledu</button>
</div>
<h3>Písmo a barvy</h3><div class="gridInputs">
<?php foreach(mm_fields() as $k=>$f):
 if(in_array($k,$shapeFields,true))continue;
 if($k==='x0'):?></div><label>Upravit fotografii<select id="photoPick"><?php foreach(mm_images() as $i=>$name):?><option value="<?=$i?>"><?=h($name)?></option><?php endforeach;?></select></label><div class="gridInputs"><?php endif;
 $v=$design[$k]??$f[1];$photo=preg_match('/^(x|y|zoom)(\d+)$/',$k,$match); ?>
<label <?=$photo?'data-photo="'.$match[2].'"':''?>><?=h($f[0])?>
<?php if(is_array($f[2]??null)):?>
<select name="<?=$k?>" data-default="<?=$f[1]?>"><?php foreach($f[2] as $j=>$font):?><option value="<?=$j?>" <?=$v===$j?'selected':''?>><?=$font?></option><?php endforeach;?></select>
<?php else:?>
<input name="<?=$k?>" data-default="<?=$f[1]?>" value="<?=h($v)?>" required <?=is_string($v)?'type="color"':'type="number" min="'.$f[2].'" max="'.$f[3].'"'?>>
<?php endif;?></label>
<?php endforeach;?></div></div>
<div><button type="button" id="desktopView">Počítač</button> <button type="button" id="phoneView">Mobil</button>
<iframe id="preview" title="Náhled webu" sandbox="allow-scripts allow-same-origin"></iframe></div></div>
<button>Uložit vzhled na web</button> <button type="reset">Zahodit úpravy</button> <button name="restore" value="1" formnovalidate>Obnovit původní vzhled</button>
</form></details>
</div>
<script src="studio-admin.js?v=<?=filemtime(__DIR__.'/studio-admin.js')?>" defer></script>
