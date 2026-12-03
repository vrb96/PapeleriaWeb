<?php
declare(strict_types=1);
$config=require __DIR__.'/config.php';
date_default_timezone_set($config['timezone']);
$secure=(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off');
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'secure'=>$secure,'samesite'=>'Lax']);
session_start();
header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: no-referrer'); header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
if ($config['auth_mode']==='demo' && !in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true)) {http_response_code(403);exit('Modo demo exclusivamente local.');}
if ($config['auth_mode']==='firebase' && !$secure && !in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true)) {http_response_code(403);exit('Se requiere HTTPS.');}
class RuleError extends RuntimeException {}
function db(): PDO {global $config; static $db; if(!$db){$db=new PDO('mysql:host='.$config['db_host'].';port='.$config['db_port'].';dbname='.$config['db_name'].';charset=utf8mb4',$config['db_user'],$config['db_password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); $db->exec("SET time_zone='".date('P')."'");}return $db;}
function query(string $sql,array $args=[]): PDOStatement {$s=db()->prepare($sql);$s->execute($args);return $s;}
function rows(string $sql,array $args=[]):array{return query($sql,$args)->fetchAll();}
function one(string $sql,array $args=[]):?array{return query($sql,$args)->fetch()?:null;}
function h(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function money(mixed $v):string{return '$'.number_format((float)$v,2);}
function csrf():string{return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function token():void{echo '<input type="hidden" name="csrf" value="'.h(csrf()).'">';}
function checkCsrf():void{if(!hash_equals(csrf(),(string)($_POST['csrf']??'')))throw new RuleError('Sesión de formulario inválida. Recarga la página.');}
function redirect(string $p='dashboard'):never{header('Location: index.php?p='.$p);exit;}
function flash(string $m,string $type='ok'):void{$_SESSION['flash']=[$m,$type];}
function user():array{return $_SESSION['user']??[];}
function admin():bool{return (user()['role']??'')==='administrador';}
function requireAdmin():void{if(!admin())throw new RuleError('No tienes permisos para esta operación.');}
function audit(string $file,array $data):void{$headers=['bitacora_operaciones'=>['fecha','usuario','operacion','detalle'],'historial_reportes'=>['fecha','usuario','reporte','filtros'],'registro_errores'=>['fecha','usuario','contexto','mensaje']];$f=fopen(__DIR__.'/../storage/'.$file.'.csv','a+');if(!$f)throw new RuntimeException('No se pudo abrir bitácora.');try{if(!flock($f,LOCK_EX))throw new RuntimeException('No se pudo bloquear bitácora.');if(fstat($f)['size']===0)fputcsv($f,$headers[$file],',','"','');$safe=array_map(fn($v)=>preg_match('/^[=+@\-\t\r]/',(string)$v)?"'".$v:(string)$v,[date('Y-m-d H:i:s'),user()['uid']??'anonimo',...$data]);if(fputcsv($f,$safe,',','"','')===false)throw new RuntimeException('No se pudo escribir bitácora.');fflush($f);}finally{flock($f,LOCK_UN);fclose($f);}}
function logSafe(string $f,array $data):void{try{audit($f,$data);}catch(Throwable $e){error_log('Auditoría: '.$e->getMessage());}}
function txt(string $key,int $max=150,bool $required=true):string{$v=trim((string)($_POST[$key]??''));if(($required&&$v==='')||strlen($v)>$max)throw new RuleError('Revisa el campo '.$key.'.');return $v;}
function checkedInt(mixed $v,int $min=0,int $max=100000000):int{$n=filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>$min,'max_range'=>$max]]);if($n===false)throw new RuleError('Cantidad o identificador inválido.');return $n;}
function cents(mixed $v):int{if(!preg_match('/^\d{1,9}(?:\.\d{1,2})?$/D',(string)$v))throw new RuleError('Precio inválido.');$p=explode('.',(string)$v);return (int)$p[0]*100+(int)str_pad($p[1]??'',2,'0');}
function decimal(int $n):string{return intdiv($n,100).'.'.str_pad((string)($n%100),2,'0',STR_PAD_LEFT);}
function dateVal(mixed $s):string{$s=(string)$s;$d=DateTimeImmutable::createFromFormat('!Y-m-d',$s);if(!$d||$d->format('Y-m-d')!==$s)throw new RuleError('Fecha inválida.');return $s;}
function rangeDates():array{$a=dateVal($_GET['desde']??date('Y-m-01'));$b=dateVal($_GET['hasta']??date('Y-m-d'));if($a>$b)throw new RuleError('Rango de fechas inválido.');return [$a,$b];}
function transaction(callable $fn):mixed{$d=db();$d->beginTransaction();try{$r=$fn();$d->commit();return $r;}catch(Throwable $e){if($d->inTransaction())$d->rollBack();throw $e;}}
require __DIR__.'/firebase.php';
