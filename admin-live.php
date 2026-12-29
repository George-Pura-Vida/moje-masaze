<?php
declare(strict_types=1);
if(!defined('MM_AUTHENTICATED')||MM_AUTHENTICATED!==true){http_response_code(404);exit;}

// Split half-open intervals at Prague midnights, including DST changes.
function mm_admin_ranges(array $busy,DateTimeImmutable $start,DateTimeImmutable $next): array {
 $days=[];
 foreach($busy as [$from,$to]){
  $at=$start->setTimestamp(max($from,$start->getTimestamp()));
  $end=$start->setTimestamp(min($to,$next->getTimestamp()));
  while($at<$end){
   $midnight=$at->modify('tomorrow')->setTime(0,0);
   $days[$at->format('Y-m-d')][]=$at->format('H:i').'–'.($end>=$midnight?'24:00':$end->format('H:i'));
   $at=$midnight;
  }
 }
 return $days;
}
function mm_admin_fio(PDO $db): array {
 // Only read the committed reconciliation timestamp, never request bank data here.
 $ts=(int)$db->query("SELECT value FROM meta WHERE key='last_bank_sync'")->fetchColumn();
 if($ts<=0)return ['label'=>'Bez záznamu o kontrole','stale'=>true];
 $at=(new DateTimeImmutable('@'.$ts))->setTimezone(new DateTimeZone('Europe/Prague'));
 return ['label'=>$at->format('j. n. Y · H:i:s'),'stale'=>time()-$ts>900];
}
function mm_admin_snapshot(PDO $db,DateTimeImmutable $start): array {
 $result=['month'=>$start->format('Y-m'),'state'=>'offline','days'=>[],'stamp'=>''];
 try{
  if(mm_google_connected()){
   $next=$start->modify('first day of next month');
   $result['days']=mm_admin_ranges(mm_google_busy_range($start,$next),$start,$next);
   $result['stamp']=(new DateTimeImmutable('now',$start->getTimezone()))->format('j. n. · H:i:s');
   $result['state']='ok';
  }
 }catch(Throwable $e){$result['state']='error';error_log('MM calendar availability: '.get_class($e));}
 $result['fio']=mm_admin_fio($db);
 return $result;
}
