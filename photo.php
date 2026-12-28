<?php
declare(strict_types=1);
require_once __DIR__.'/lib.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT);
if(!is_int($id)||!isset(mm_images()[$id])){http_response_code(404);exit;}
$rev=mm_photo_state($id);
$dir=mm_private_dir();
if($id===9&&$rev==='original'){
 $src='https://avatars.githubusercontent.com/u/249615689?v=4';
 $path=$dir.'/portrait-original.webp';
 if(!is_file($path)&&function_exists('imagewebp')&&function_exists('curl_init')){
  $ch=curl_init($src);
  curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>5,CURLOPT_MAXFILESIZE=>3000000,CURLOPT_USERAGENT=>'MojeMasaze']);
  $bytes=curl_exec($ch);
  $im=$bytes?@imagecreatefromstring($bytes):false;
  if($im){
   $tmp=$path.'.'.bin2hex(random_bytes(6));
   if(imagewebp($im,$tmp,86)&&filesize($tmp)>0)rename($tmp,$path);
  }
 }
 if(!is_file($path)){header('Location: '.$src);exit;}
}elseif(preg_match('/^[a-f0-9]{20}$/D',$rev)){
 $path=$dir.'/'.$rev.($id===0&&isset($_GET['small'])?'-sm':'').'.webp';
}else{http_response_code(404);exit;}
if(!is_file($path)){http_response_code(404);exit;}
header('Content-Type: image/webp');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache');
readfile($path);
