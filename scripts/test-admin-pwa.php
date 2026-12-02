<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__ . '/../config/conexao.php';require __DIR__.'/../lib/admin-orders.php';
require_once __DIR__.'/../lib/product-uploads.php';

const TEST_SITE_ROOT = '/SOLID/';
function verify(bool $v,string $message): void {if(!$v)throw new RuntimeException($message);}
function request(string $path, ?array $data = null, string $cookie = '', bool $multipart = false): array {
 $ch = curl_init('http://localhost'.TEST_SITE_ROOT.$path);
 curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_HEADER=>true, CURLOPT_FOLLOWLOCATION=>false, CURLOPT_COOKIE=>$cookie]);
 if ($data !== null) {
  curl_setopt($ch, CURLOPT_POSTFIELDS, $multipart ? $data : json_encode($data, JSON_THROW_ON_ERROR));
  if (!$multipart) curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
 }
 $raw = curl_exec($ch);
 if ($raw === false) throw new RuntimeException(curl_error($ch));
 $size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
 $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
 $mime = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
 curl_close($ch);
 $head = substr($raw, 0, $size);
 $body = substr($raw, $size);
 preg_match_all('/Set-Cookie: (PHPSESSID=[^;]+)/i', $head, $m);
 return ['status'=>$status, 'json'=>json_decode($body, true), 'cookie'=>$m[1] ? end($m[1]) : $cookie, 'body'=>$body, 'headers'=>$head, 'mime'=>$mime];
}

function testProductImages(array $products, int $id): array {
 foreach ($products as $product) {
  if ((int)$product['id'] === $id) return $product['images'];
 }
 throw new RuntimeException('Temporary product is missing from the response');
}

function storefrontImages(int $id): array {
 $response = request('api/catalog.php');
 $prefix = 'const PRODUCTS = ';
 verify($response['status'] === 200 && str_starts_with($response['body'], $prefix) && str_ends_with($response['body'], ';'), 'Public catalog is unavailable');
 return testProductImages(json_decode(substr($response['body'], strlen($prefix), -1), true, 512, JSON_THROW_ON_ERROR), $id);
}

function verifyPublicImage(string $url, string $mime, string $expectedBytes): void {
 verify(str_starts_with($url, TEST_SITE_ROOT), 'Unexpected public image URL');
 $response = request(substr($url, strlen(TEST_SITE_ROOT)));
 verify($response['status'] === 200 && $response['mime'] === $mime && $response['body'] === $expectedBytes, 'Public image does not match the uploaded file: '.$url);
}

$db=database();$uid=0;$pid=0;$cookie='';$email='admin-test-'.bin2hex(random_bytes(6)).'@example.invalid';$password=bin2hex(random_bytes(16));
$sku = 'ADMIN-TEST-'.bin2hex(random_bytes(8));
$uploadedPaths = [];
$jpegFixture = __DIR__.'/../assets/images/products/M1.jpeg';
$pngFixture = __DIR__.'/../admin/icon-192.png';
try{
 $db->prepare("INSERT INTO users(name,email,password_hash,phone,zip,address,address_number,neighborhood,city,is_admin) VALUES('TESTE TEMPORÁRIO',?,?,'','','','','','',1)")->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);$uid=(int)$db->lastInsertId();
 verify(request('admin/api.php')['status']===403,'Anonymous API access allowed');verify(request('admin/')['status']===302,'Anonymous panel access allowed');
 $r=request('api/account.php',['action'=>'login','email'=>$email,'password'=>$password]);verify($r['status']===200,'Login failed');$cookie=$r['cookie'];

 $form = request('pages/admin.php?tab=products', null, $cookie);
 verify($form['status'] === 200 && preg_match('/name="csrf" value="([a-f0-9]{64})"/', $form['body'], $csrf) === 1, 'Product form or CSRF token is missing');
 $productForm = [
  'action'=>'product', 'csrf'=>$csrf[1], 'name'=>'TESTE TEMPORÁRIO', 'sku'=>$sku,
  'category'=>'Teste', 'description'=>'Teste removido ao finalizar', 'price'=>'50.25',
  'stock'=>'10', 'rating'=>'5', 'reviews'=>'0', 'sizes'=>'M', 'colors'=>'Preto', 'active'=>'1',
  'image_order'=>'["new:1","new:0"]',
  'product_images[0]'=>new CURLFile($jpegFixture, 'image/jpeg'),
  'product_images[1]'=>new CURLFile($pngFixture, 'image/png'),
 ];
 $saved = [];
 try {
  $upload = request('pages/admin.php?tab=products', $productForm, $cookie, multipart: true);
 } finally {
  // Identify cleanup targets only through the product created by this test.
  $query = $db->prepare("SELECT id, data FROM products WHERE JSON_UNQUOTE(JSON_EXTRACT(data, '$.sku')) = ?");
  $query->execute([$sku]);
  $row = $query->fetch();
  if ($row) {
   $pid = (int)$row['id'];
   $saved = json_decode($row['data'], true, 512, JSON_THROW_ON_ERROR);
   foreach ($saved['images'] as $reference) {
    if (preg_match('~\A\.\./assets/images/uploads/([a-f0-9]{32}\.(?:jpg|png))\z~', $reference, $matches)) {
     $uploadedPaths[] = PRODUCT_UPLOAD_DIRECTORY.'/'.$matches[1];
    }
   }
  }
 }
 verify($upload['status'] === 302 && $pid > 0 && count($uploadedPaths) === 2, 'Multipart product upload failed: '.$upload['body']);
 $photoUrls = array_map(static fn(string $path): string => TEST_SITE_ROOT.'api/product-image.php?file='.rawurlencode(basename($path)), $uploadedPaths);
 verify(storefrontImages($pid) === $photoUrls, 'Published catalog lost uploaded photos or their chosen order');
 $pngBytes = file_get_contents($pngFixture);
 $jpegBytes = file_get_contents($jpegFixture);
 verifyPublicImage($photoUrls[0], 'image/png', $pngBytes);
 verifyPublicImage($photoUrls[1], 'image/jpeg', $jpegBytes);
 $preview = request('pages/admin.php?tab=products&edit='.$pid, null, $cookie);
 $coverPosition = strpos($preview['body'], 'src="'.$photoUrls[0].'"');
 $secondPosition = strpos($preview['body'], 'src="'.$photoUrls[1].'"');
 verify($preview['status'] === 200 && $coverPosition !== false && $secondPosition !== false && $coverPosition < $secondPosition, 'Admin preview lost uploaded photos or their chosen order');

 $r=request('admin/api.php',null,$cookie);verify($r['status']===200,'Admin GET failed: '.$r['body']);$token=$r['json']['token'];
 verify(testProductImages($r['json']['products'], $pid) === $photoUrls, 'Admin PWA products did not use the public image URLs');
 verify(request('admin/api.php',['action'=>'manual','token'=>'bad'],$cookie)['status']===403,'Invalid CSRF accepted');
 $siteToken=request('api/orders.php',null,$cookie)['json']['token'];
 $site=['token'=>$siteToken,'requestKey'=>bin2hex(random_bytes(16)),'customer'=>['name'=>'TESTE TEMPORÁRIO','phone'=>'11999999999','email'=>'site@example.invalid','address'=>'Rua teste','number'=>'1','neighborhood'=>'Centro','zip'=>'01001000','city'=>'São Paulo / SP','delivery'=>'Entrega','payment'=>'Pix'],'items'=>[['id'=>$pid,'size'=>'M','color'=>'Preto','quantity'=>1,'price'=>0.01]]];
 $r=request('api/orders.php',$site,$cookie);verify($r['status']===200,'Site checkout failed: '.$r['body']);$siteId=(int)$r['json']['order']['id'];$siteCode=$r['json']['order']['code'];
 $r=request('admin/api.php?origin=site&q='.$siteCode,null,$cookie);verify(count($r['json']['orders'])===1&&(int)$r['json']['orders'][0]['id']===$siteId&&$r['json']['orders'][0]['payment_status']==='pending'&&(int)$r['json']['orders'][0]['total_cents']===5025,'Site order missing or trusted client price/payment');
 verify($r['json']['orders'][0]['items'][0]['image'] === $photoUrls[0], 'Order items did not use the public cover URL');
 adminUpdateOrder($db,$siteId,$uid,['status'=>'cancelled','confirm_cancel'=>true]);

 $data=['action'=>'manual','token'=>$token,'requestKey'=>bin2hex(random_bytes(16)),'customer'=>['name'=>'TESTE TEMPORÁRIO','phone'=>'11999999999','email'=>'','address'=>'Rua teste','zip'=>'01001000','city'=>'São Paulo','state'=>'SP','payment'=>'Pix'],'items'=>[['id'=>$pid,'size'=>'M','color'=>'Preto','quantity'=>2,'price'=>'50.25']],'discount'=>'5.00','shipping'=>'10.00','payment_status'=>'pending','status'=>'pending'];
 $r=request('admin/api.php',$data,$cookie);verify($r['status']===200,'Manual creation failed: '.$r['body']);$id=(int)$r['json']['id'];
 verify((int)request('admin/api.php',$data,$cookie)['json']['id']===$id,'Idempotency failed');
 $get=function()use($db,$id){$q=$db->prepare('SELECT * FROM orders WHERE id=?');$q->execute([$id]);return $q->fetch();};$stock=function()use($db,$pid){$q=$db->prepare('SELECT data FROM products WHERE id=?');$q->execute([$pid]);return json_decode($q->fetchColumn(),true)['stock'];};
 verify((int)$get()['total_cents']===10550&&$get()['payment_status']==='pending'&&$get()['origin']==='whatsapp','Incorrect totals or origin/payment');verify($stock()===8,'Manual stock failed');
 $edit=$data;$edit['id']=$id;$edit['revision']=1;$edit['items'][0]['quantity']=3;$r=request('admin/api.php',$edit,$cookie);verify($r['status']===200,'Manual edit failed');verify($stock()===7,'Edit stock delta failed');verify(request('admin/api.php',$edit,$cookie)['status']===422,'Stale revision accepted');
 $bad=$data;$bad['requestKey']=bin2hex(random_bytes(16));$bad['items'][0]['quantity']=11;verify(request('admin/api.php',$bad,$cookie)['status']===422,'Overselling accepted');verify($stock()===7,'Rejected operation modified stock');
 $status=['action'=>'status','token'=>$token,'id'=>$id,'revision'=>2,'status'=>'delivered'];verify(request('admin/api.php',$status,$cookie)['status']===422,'Invalid status transition accepted');
 $status['status']='confirmed';verify(request('admin/api.php',$status,$cookie)['status']===200,'Confirmation failed');verify($get()['payment_status']==='pending','Order confirmation incorrectly approved payment');
 $status['revision']=3;$status['payment_status']='paid';verify(request('admin/api.php',$status,$cookie)['status']===200,'Payment update failed');
 $r=request('admin/api.php?origin=whatsapp&q=TESTE%20TEMPOR%C3%81RIO&id='.$id,null,$cookie);verify($r['status']===200&&count($r['json']['history'])>=4&&(int)$r['json']['metrics']['revenue']===15575,'Filters/history failed');
 $status['revision']=4;$status['status']='cancelled';verify(request('admin/api.php',$status,$cookie)['status']===422,'Cancellation without confirmation accepted');$status['confirm_cancel']=true;verify(request('admin/api.php',$status,$cookie)['status']===200,'Cancellation failed');verify($stock()===10,'Cancellation stock restore failed');
 $status['revision']=5;verify(request('admin/api.php',$status,$cookie)['status']===200&&$stock()===10,'Repeated cancel restocked twice');
 $r=request('admin/api.php?origin=whatsapp&q=TESTE%20TEMPOR%C3%81RIO',null,$cookie);verify((int)$r['json']['metrics']['revenue']===0,'Cancelled paid order counted as revenue');

 $legacyName = 'foto antiga '.bin2hex(random_bytes(8)).'.jpeg';
 $legacyPath = PRODUCT_UPLOAD_DIRECTORY.'/'.$legacyName;
 $legacyFile = fopen($legacyPath, 'xb');
 verify($legacyFile !== false, 'Could not create the temporary legacy photo');
 $uploadedPaths[] = $legacyPath;
 try {
  verify(fwrite($legacyFile, $jpegBytes) === strlen($jpegBytes), 'Could not write the temporary legacy photo');
 } finally {
  fclose($legacyFile);
 }
 $legacyUrl = TEST_SITE_ROOT.'api/product-image.php?file='.rawurlencode($legacyName);
 $saved['images'] = ['../assets/images/uploads/'.$legacyName, $photoUrls[0]];
 $db->prepare('UPDATE products SET data=? WHERE id=?')->execute([json_encode($saved, JSON_THROW_ON_ERROR), $pid]);
 verify(storefrontImages($pid) === [$legacyUrl, $photoUrls[0]], 'Catalog dropped a legacy filename or already-saved image URL');
 verifyPublicImage($legacyUrl, 'image/jpeg', $jpegBytes);
 $r = request('admin/api.php?origin=site&q='.$siteCode, null, $cookie);
 verify($r['status'] === 200 && $r['json']['orders'][0]['items'][0]['image'] === $photoUrls[0], 'Changing the catalog cover changed the historical order image');

 $html=request('admin/',null,$cookie);verify($html['status']===200&&str_contains($html['body'],'manifest.json')&&str_contains($html['headers'],'no-store'),'Authenticated panel failed');
 $db->prepare('UPDATE users SET is_admin=0 WHERE id=?')->execute([$uid]);verify(request('admin/api.php',null,$cookie)['status']===403,'Revoked admin retained API access');verify(request('admin/',null,$cookie)['status']===302,'Revoked admin retained page access');
 echo "PASS: multipart image upload, ordered URLs and correct bytes, legacy photo references, admin preview and order cover, HTTP login, anonymous/non-admin access, CSRF, manual create/edit, totals, origin, idempotency, stock, stale revisions, workflow/payment separation, history, filters, cancellation and protected panel.\n";
}finally{
 try {
  if($uid){$db->prepare('DELETE FROM order_history WHERE order_id IN (SELECT id FROM orders WHERE user_id=?)')->execute([$uid]);$db->prepare('DELETE FROM admin_events WHERE user_id=?')->execute([$uid]);$db->prepare('DELETE FROM orders WHERE user_id=?')->execute([$uid]);$db->prepare('DELETE FROM users WHERE id=?')->execute([$uid]);}if($pid)$db->prepare('DELETE FROM products WHERE id=?')->execute([$pid]);
  if($cookie)request('api/account.php',['action'=>'logout'],$cookie);
 } finally {
  foreach ($uploadedPaths as $path) if (is_file($path)) unlink($path);
 }
}
