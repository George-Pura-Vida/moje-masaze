<?php
declare(strict_types=1);
if(!defined('MM_FOCUS'))exit;
function mm_tariff(): array {
  $path=mm_private_dir().'/tariff.json';
  if(!file_exists($path))return [
    'rev'=>0,'p60'=>2000,'p180'=>3000,'fixed'=>12000,'hours'=>60,
    'supply'=>80,'gap'=>15,'target'=>650,'fee'=>0,'margin'=>10,
    'c0'=>750,'c1'=>800,'c2'=>990,'c3'=>1250,'c4'=>1150,'date'=>'2026-12-28'
  ];
  return json_decode(file_get_contents($path),true,16,JSON_THROW_ON_ERROR);
}

function mm_update_tariff(array $input): void {
  $path=mm_private_dir().'/tariff.json';
  $lock=fopen($path.'.lock','c');
  if(!$lock || !flock($lock,LOCK_EX))throw new RuntimeException('Lock failed');
  try{
    clearstatcache(true,$path);
    $old=mm_tariff();
    if((string)$old['rev']!==($input['rev']??null))
      throw new InvalidArgumentException('Ceník se mezitím změnil. Obnovte stránku.');
    $next=$old;
    foreach($old as $key=>$v){
      if($key==='rev'||$key==='date')continue;
      $min=in_array($key,['fixed','supply','gap','target','fee','margin'],true)?0:1;
      $max=['fixed'=>1000000,'gap'=>180,'hours'=>744,'fee'=>30,'margin'=>60][$key]??99999;
      $value=$input[$key]??'';
      if(!is_string($value)||!preg_match('/^[0-9]{1,7}$/D',$value)||(int)$value<$min||(int)$value>$max)
        throw new InvalidArgumentException('Zkontrolujte rozsah čísel v kalkulaci.');
      $next[$key]=(int)$value;
    }
    $date=$input['date']??'';
    $d=is_string($date)?DateTimeImmutable::createFromFormat('!Y-m-d',$date):false;
    if(!$d || $d->format('Y-m-d')!==$date)throw new InvalidArgumentException('Neplatné datum kontroly.');
    $next['date']=$date;
    if(($next['p60']!==$old['p60']||$next['p180']!==$old['p180'])&&($input['publish']??'')!=='yes')
      throw new InvalidArgumentException('Změnu cen je nutné potvrdit.');
    $next['rev']++;
    $tmp=$path.'.'.bin2hex(random_bytes(8));
    $json=json_encode($next,JSON_THROW_ON_ERROR);
    if(file_put_contents($tmp,$json)!==strlen($json)||!rename($tmp,$path))
      throw new RuntimeException('Write failed');
  }finally{
    if(isset($tmp)&&file_exists($tmp))unlink($tmp);
    fclose($lock);
  }
}

function mm_sources(): array {
 return [
 ['Denisa Absolonová · Radotín','Sportovně-relaxační',60,'https://www.bellastudio.cz/masaze.html','~Klasická sportovně.{0,30}relaxační masáž.{0,420}?60 min\s*(\d[\d .]*),-~iu'],
 ['Beluška · Stodůlky','Klasická',60,'https://www.beluska.cz/masaze/klasicka-masaz/','~60 min\s*[.…]+\s*(\d[\d .]*)\s*Kč~iu'],
 ['Balneo Lípa · Stodůlky','Klasická relaxační',60,'https://www.balneolipa.cz/cenik','~30 minut\s*45 minut\s*60 minut\s*90 minut\s*120 minut\s*Klasická relaxační masáž\s+[\d.]+\s+[\d.]+\s+([\d.]+)\s~iu'],
 ['Essence Thai Spa · Smíchov','Švédská',60,'https://essencethaispamassage.cz/cz/masaze/swedish-massage/','~60 min\s*(\d[\d .]*)\s*Kč~iu'],
 ['Kinisi · Nové Butovice','Klasická',55,'https://www.kinisi.cz/sluzby/masaze/klasicka-masaz/','~Klasická masáž 55 minut:\s*(\d[\d .]*)\s*Kč~iu']
 ];
}
function mm_extract(string $html,string $pattern): ?int {
 $html=preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is',' ',$html);
 $plain=preg_replace('/[\s\p{Z}]+/u',' ',html_entity_decode(strip_tags(str_replace('<',' <',$html)),ENT_QUOTES|ENT_HTML5,'UTF-8'));
 if(!$plain||!preg_match_all($pattern,$plain,$m))return null;
 $numbers=array_unique(str_replace([' ','.'],'',$m[1]));
 $n=(int)$numbers[0];
 return count($numbers)===1&&$n>=250&&$n<=6000?$n:null;
}
function mm_check_market(int $id): array {
 $s=mm_sources()[$id]??null;
 if(!$s)throw new InvalidArgumentException();
 $file=mm_private_dir().'/market-'.$id.'.json';
 if(is_file($file)&&filemtime($file)>time()-300)return json_decode(file_get_contents($file),true);
 $result=['time'=>time(),'price'=>null];
 if(function_exists('curl_init')){
   $ch=curl_init($s[3]);
   curl_setopt_array($ch,[CURLOPT_TIMEOUT=>9,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_MAXFILESIZE=>3000000,CURLOPT_ENCODING=>'',CURLOPT_USERAGENT=>'MojeMasaze/1.0 (+https://moje-masaze.jirijanousek.cz/)']);
   $html=curl_exec($ch);
   if(is_string($html)&&curl_getinfo($ch,CURLINFO_RESPONSE_CODE)===200)$result['price']=mm_extract($html,$s[4]);
 }
 file_put_contents($file,json_encode($result),LOCK_EX);
 return $result;
}
function mm_images(): array {
 return ['Úvod','Celostní masáž','Lávové kameny','Smyslová relaxace','Záda','Hlava','Nohy','Ručníky','Dotek','O mně','Rezervace'];
}
function mm_fields(): array {
 $fonts=['DM Sans','Playfair Display','Arial','Georgia','Verdana','Trebuchet MS','Tahoma'];
 $fields=[
 'bodyFont'=>['Běžný text',0,$fonts],'titleFont'=>['Nadpisy',1,$fonts],
 'size'=>['Základ písma (px)',16,14,22],'buttonSize'=>['Písmo tlačítek (px)',16,12,24],
 'radius'=>['Zaoblení tlačítek (px)',50,0,60],'pad'=>['Výplň tlačítek (px)',12,6,26],
 'photoRadius'=>['Zaoblení fotek (px)',15,0,60],'shade'=>['Přitmavení úvodu (%)',0,0,75],
 'cream'=>['Pozadí','#faf7f0'],'sand'=>['Plochy sekcí','#f1e9dc'],'ink'=>['Text','#1d271f'],'heading'=>['Nadpisy sekcí','#263427'],
 'primary'=>['Hlavní tlačítko','#986031'],'primaryText'=>['Text na hlavním tlačítku','#ffffff'],
 'secondary'=>['Další tlačítka','#18241d'],'secondaryText'=>['Text dalších tlačítek','#ffffff'],
 'columns'=>['Fotky v řadě na PC',4,2,4],'height'=>['Výška fotek na PC (px)',166,120,420]
 ];
 foreach(mm_images() as $i=>$name){
   $fields['x'.$i]=['Vodorovně (%)',50,0,100];
   $fields['y'.$i]=['Svisle (%)',50,0,100];
   $fields['zoom'.$i]=['Zvětšení (%)',100,100,200];
 }
 return $fields;
}
function mm_design(): array {
 $path=mm_private_dir().'/design.json';
 return is_file($path)?json_decode(file_get_contents($path),true,16,JSON_THROW_ON_ERROR):['rev'=>0];
}
function mm_save_design(array $in): void {
 $path=mm_private_dir().'/design.json';
 $lock=fopen($path.'.lock','c');
 if(!$lock||!flock($lock,LOCK_EX))throw new RuntimeException();
 try{
  clearstatcache(true,$path);
  $old=mm_design();
  if(($in['version']??null)!==(string)$old['rev'])throw new InvalidArgumentException('Vzhled se změnil. Obnovte stránku.');
  $data=['rev'=>$old['rev']+1];
  if(!isset($in['restore'])){
   foreach(mm_fields() as $key=>$f){
    $v=$in[$key]??null;
    if(!is_string($v))throw new InvalidArgumentException('Chybí nastavení vzhledu.');
    if(is_string($f[1])){
     if(!preg_match('/^#[a-f0-9]{6}$/iD',$v))throw new InvalidArgumentException('Neplatná barva.');
    }else{
     $v=filter_var($v,FILTER_VALIDATE_INT);
     if($v===false||(is_array($f[2])?!isset($f[2][$v]):($v<$f[2]||$v>$f[3])))throw new InvalidArgumentException('Neplatné nastavení vzhledu.');
    }
    if($v!==$f[1])$data[$key]=$v;
   }
  }
  $tmp=$path.'.'.bin2hex(random_bytes(6));
  $json=json_encode($data,JSON_THROW_ON_ERROR);
  if(file_put_contents($tmp,$json)!==strlen($json)||!rename($tmp,$path))throw new RuntimeException();
 }finally{if(isset($tmp)&&file_exists($tmp))unlink($tmp);fclose($lock);}
}

function mm_remove_record(string $action,string $id): void {
 if(!preg_match('/^[a-f0-9]{24}$/D',$id))throw new InvalidArgumentException('Neplatné ID.');
 $db=mm_db();
 $db->exec('BEGIN IMMEDIATE');
 try{
  if($action==='delete_client'){
   $db->prepare("UPDATE orders SET client_id='removed' WHERE client_id=?")->execute([$id]);
   $db->prepare("UPDATE inquiries SET client_id='' WHERE client_id=?")->execute([$id]);
   $q=$db->prepare('DELETE FROM clients WHERE id=?');
  }elseif($action==='delete_order'){
   $db->prepare("DELETE FROM email_queue WHERE order_id=? AND status!='sending'")->execute([$id]);
   $q=$db->prepare("DELETE FROM orders WHERE id=? AND status='pending' AND paid_at IS NULL AND fio_id IS NULL AND redeemed_count=0 AND (appointment_status='cancelled' OR (appointment_status='requested' AND confirmed_date='')) AND NOT EXISTS(SELECT 1 FROM email_queue WHERE order_id=orders.id)");
  }else throw new InvalidArgumentException('Neplatná akce.');
  $q->execute([$id]);
  if($q->rowCount()!==1)throw new InvalidArgumentException('Záznam nelze smazat. Objednávka musí být nepotvrzená nebo zrušená, bez platby a bez probíhajícího odesílání.');
  $db->exec('COMMIT');
 }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}

function mm_client_buttons(array $client): void { ?>
<div class="recordActions">
<form method="post">
<input type="hidden" name="csrf" value="<?=h(mm_csrf())?>">
<input type="hidden" name="client_id" value="<?=h($client['id'])?>">
<button name="action" value="<?=$client['archived']?'restore_client':'archive_client'?>"><?=$client['archived']?'Obnovit klienta':'Zrušit klienta'?></button>
</form>
<form method="post" onsubmit="return confirm('Trvale smazat kartu klienta i poznámky? Objednávky, platby a zprávy včetně kontaktních údajů zůstanou v evidenci. Tuto akci nelze vrátit.')">
<input type="hidden" name="csrf" value="<?=h(mm_csrf())?>">
<input type="hidden" name="client_id" value="<?=h($client['id'])?>">
<input type="hidden" name="confirmation" value="delete_client">
<button class="erase" name="action" value="delete_client">Smazat klienta</button>
</form></div>
<?php }
function mm_order_buttons(array $order): void {
 $state=$order['appointment_status'];
 $paid=$order['status']==='paid';
 $gift=$order['kind']==='gift';
 ?>
<div class="recordActions">
<?php if(!in_array($state,['cancelled','completed'],true)&&(!$gift||!$paid||$state==='confirmed')):?>
<form method="post" onsubmit="return confirm('Zrušit a informovat klienta e-mailem? Případná platba se nevrací a uhrazený poukaz zůstane platný.')">
<input type="hidden" name="csrf" value="<?=h(mm_csrf())?>">
<input type="hidden" name="order_id" value="<?=h($order['id'])?>">
<button class="cancelVisit" name="action" value="cancel"><?=$gift&&$paid?'Zrušit termín poukazu':'Zrušit objednávku'?></button>
</form>
<?php endif; ?>
<?php if($state==='cancelled'):?><strong><?=$gift&&$paid?'Termín zrušen':'Zrušeno'?></strong><?php endif;?>
<?php if(!$paid&&($state==='cancelled'||($state==='requested'&&$order['confirmed_date']===''))):?>
<form method="post" onsubmit="return confirm('Trvale smazat objednávku bez e-mailu klientovi? VS <?=h($order['vs'])?>? Zkontrolujte, že klient nic nezaplatil. Smazání nelze vrátit.')">
<input type="hidden" name="csrf" value="<?=h(mm_csrf())?>">
<input type="hidden" name="order_id" value="<?=h($order['id'])?>">
<input type="hidden" name="confirmation" value="delete_order">
<button class="erase" name="action" value="delete_order">Smazat objednávku</button>
</form>
<?php elseif($paid):?><small>Uhrazeno · platba zůstává v evidenci.</small>
<?php elseif($state!=='completed'):?><small>Po zrušení lze objednávku smazat.</small><?php endif;?>
</div>
<?php }
