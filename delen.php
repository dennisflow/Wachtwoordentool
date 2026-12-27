<?php
declare(strict_types=1);
// Wachtwoordentool 2.26. PHP 8.2+. No external dependencies.
// Optional absolute, private directory outside the web root.
const STORAGE_DIR = '';
const TTL = ['5min'=>300,'10min'=>600,'1hour'=>3600,'1day'=>86400,'1week'=>604800];
ini_set('display_errors','0');
umask(0077);
$cli = PHP_SAPI === 'cli';
if (!$cli) {
    header_remove('X-Powered-By');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: no-referrer');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header('Cross-Origin-Resource-Policy: same-origin');
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");
}
function reply(int $status, array $data = []): never {
    if (PHP_SAPI === 'cli') exit($status === 200 ? 0 : 1);
    http_response_code($status);
    echo json_encode((object)$data);
    exit;
}
function encoded(mixed $value, int $min, int $max): bool {
    if (!is_string($value)) return false;
    $raw = base64_decode($value,true);
    return $raw !== false && strlen($raw) >= $min && strlen($raw) <= $max && base64_encode($raw) === $value;
}
function storage(string $root): string {
    $root = realpath($root);
    $app = realpath(__DIR__);
    if (!$root || !$app || $root === dirname($root)) reply(503);
    $dir = STORAGE_DIR;
    if ($dir === '') {
        $suffix = substr(hash('sha256',$app),0,20);
        $parent = dirname($root);
        $dir = $parent . '/.wwt-' . $suffix;
        $old = $parent . '/.intraflow-' . $suffix;
        if (is_link($dir) || is_link($old)) reply(503);
        if (is_dir($old)) {
            // On Unix, move the directory with its existing lock held. On Windows,
            // an open lock file itself prevents the directory from being renamed.
            $guard = null;
            if (PHP_OS_FAMILY !== 'Windows') {
                $guard = @fopen($old.'/lock','c');
                if ($guard && !flock($guard,LOCK_EX)) reply(503);
            }
            clearstatcache(true);
            if (is_dir($old)) {
                if ($guard === false || is_link($old) || is_link($dir)) reply(503);
                if (file_exists($dir)) {
                    // Do not silently overwrite or merge two stores.
                    if (file_exists($old.'/state.json')) reply(503);
                } elseif (!@rename($old,$dir)) {
                    clearstatcache(true);
                    // A concurrent request may have completed the rename.
                    if (!is_dir($dir)) {
                        if (!is_dir($old)) reply(503);
                        // Hosting allows reads/writes but may forbid a rename.
                        $dir = $old;
                    }
                }
            } elseif (!is_dir($dir)) reply(503);
            if ($guard) fclose($guard);
            clearstatcache(true);
        }
    }
    if (!is_dir($dir) && !@mkdir($dir,0700) && !is_dir($dir)) reply(503);
    $real = realpath($dir);
    if (!$real || str_starts_with($real.DIRECTORY_SEPARATOR,$root.DIRECTORY_SEPARATOR)
        || !is_writable($real) || is_link($dir)) reply(503);
    return $real;
}
function saveState(string $dir, array $state, string $name = 'state.json'): void {
    $json = json_encode($state,JSON_THROW_ON_ERROR);
    $tmp = $dir.'/pending';
    if (file_put_contents($tmp,$json) !== strlen($json) || !rename($tmp,$dir.'/'.$name)) {
        @unlink($tmp);
        reply(503);
    }
}
// Fixed UTC minute windows. All access is under the existing installation lock.
const REQUESTS_PER_MINUTE = 600;
const REQUESTS_PER_ADDRESS = 120;
const CREATES_PER_ADDRESS = 20;
function limitTraffic(string $dir, string $op, int $now): void {
    $file = $dir.'/traffic.json';
    $minute = intdiv($now,60);
    $r = is_file($file) ? json_decode(file_get_contents($file),true,8,JSON_THROW_ON_ERROR) : [];
    if (($r['minute'] ?? -1) !== $minute) {
        if ($op === 'cleanup') {
            if ($r) saveState($dir, [], 'traffic.json');
            return;
        }
        $r = ['minute'=>$minute,'salt'=>bin2hex(random_bytes(16)), 'total'=>0, 'clients'=>[], 'logged'=>[]];
    }
    if ($op === 'cleanup') return;
    // Use the address supplied by the web server, never client-supplied forwarding headers.
    $client = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown', $r['salt']);
    $c = $r['clients'][$client] ?? ['total'=>0,'create'=>0];
    $reason = null;
    if ($r['total'] >= REQUESTS_PER_MINUTE) $reason = 'total';
    elseif ($c['total'] >= REQUESTS_PER_ADDRESS) $reason = 'address';
    elseif ($op === 'create' && $c['create'] >= CREATES_PER_ADDRESS) $reason = 'create';
    if ($reason !== null) {
        if (empty($r['logged'][$reason])) {
            $r['logged'][$reason] = true;
            saveState($dir,$r,'traffic.json');
            error_log('WWT rate limit reached: '.$reason);
        }
        header('Retry-After: '.(60 - $now % 60));
        reply(429,['reason'=>'rate']);
    }
    $c['total']++;
    if ($op === 'create') $c['create']++;
    $r['clients'][$client] = $c;
    $r['total']++;
    saveState($dir,$r,'traffic.json');
}
try {
    if ($cli) {
        if (($argv[1]??'') !== 'cleanup' || empty($argv[2])) reply(400);
        $root = $argv[2];
        $op = 'cleanup';
    } else {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405);
        $host = $_SERVER['HTTP_HOST'] ?? '';
        $local = in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true)
            && preg_match('/^(localhost|127\.0\.0\.1)(:[0-9]+)?$/D',$host);
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if (!$host || ($origin !== 'https://'.$host && !($local && $origin === 'http://'.$host))
            || ($_SERVER['HTTP_X_REQUESTED_WITH']??'') !== 'JSONHttpRequest'
            || ($_SERVER['CONTENT_TYPE']??'') !== 'application/json') reply(403);
        if ((int)($_SERVER['CONTENT_LENGTH']??0)>17000) reply(413);
        $body = file_get_contents('php://input',false,null,0,17001);
        if ($body===false || strlen($body)>17000) reply(413);
        $input = json_decode($body,true,5);
        if (!is_array($input)) reply(400);
        $root = $_SERVER['DOCUMENT_ROOT'];
        $op = $_GET['op']??'';
        if ($op==='create') {
            $uses = $input['uses'] ?? 1;
            if (array_diff(array_keys($input),['uses','iv','ct','expire']) || !is_int($uses) || $uses<1 || $uses>100 || !encoded($input['iv']??null,12,12) || !encoded($input['ct']??null,17,12032)
                || !is_string($input['expire']??null) || !isset(TTL[$input['expire']])) reply(400);
        } elseif ($op==='read' || $op==='status') {
            if (count($input)!==1 || !is_string($input['id']??null) || !preg_match('/^[a-f0-9]{48}$/D',$input['id'])) reply(400);
        } else reply(400);
    }
    $dir = storage($root);
    // Keep the lock on a separate inode across atomic file replacement.
    $lock = fopen($dir.'/lock','c');
    if (!$lock || !flock($lock,LOCK_EX)) reply(503);
    limitTraffic($dir,$op,time());
    $file = $dir.'/state.json';
    $state = is_file($file) ? json_decode(file_get_contents($file),true,8,JSON_THROW_ON_ERROR)
                            : ['links'=>[],'minute'=>0,'count'=>0];
    if (!is_array($state['links']??null)) reply(503);
    $now = time();
    // Never retain message data in the short-lived reason index.
    $state['ended'] ??= [];
    $pruned = false;
    foreach ($state['ended'] as $key=>$record) {
        if ($record['purge'] <= $now) {
            unset($state['ended'][$key]);
            $pruned = true;
        }
    }
    $before = count($state['links']);
    foreach ($state['links'] as $name=>$item) {
        if ($item['until'] <= $now) {
            unset($state['links'][$name]);
            $purge = $item['until'] + 604800;
            if ($purge > $now) $state['ended'][hash('sha256',$name)] = ['reason'=>'expired','purge'=>$purge];
        }
    }
    $dirty = $pruned || count($state['links'])!==$before;
    $status = 200;
    $result = [];
    if ($op==='create') {
        $minute = intdiv($now,60);
        if ($minute!==$state['minute']) { $state['minute']=$minute; $state['count']=0; }
        $bytes = array_sum(array_map('strlen',array_column($state['links'],'ct')));
        if ($bytes+strlen($input['ct'])>4000000 || $state['count']>=60 || count($state['links'])>=2500) $status=429;
        else {
            $id = bin2hex(random_bytes(24));
            $state['links'][$id] = ['remaining'=>$uses,'until'=>$now+TTL[$input['expire']],'iv'=>$input['iv'],'ct'=>$input['ct']];
            $state['count']++;
            $result=['id'=>$id]; $status=201; $dirty=true;
        }
    } elseif ($op==='read' || $op==='status') {
        $id=$input['id'];
        if (!isset($state['links'][$id])) {
            $status=410;
            $result=['reason'=>$state['ended'][hash('sha256',$id)]['reason']??'unknown'];
        }
        elseif ($op==='status') {
            $result=['remaining'=>$state['links'][$id]['remaining']??1,'seconds'=>$state['links'][$id]['until']-$now];
        } else {
            $result=$state['links'][$id];
            unset($result['until']);
            $result['remaining']=($result['remaining']??1)-1;
            if ($result['remaining']===0) {
                unset($state['links'][$id]);
                $state['ended'][hash('sha256',$id)]=['reason'=>'used','purge'=>$now+604800];
            }
            else $state['links'][$id]['remaining']=$result['remaining'];
            $dirty=true;
        }
    }
    if (count($state['ended'])>10000) {
        $state['ended']=array_slice($state['ended'],-10000,null,true);
        $dirty=true;
    }
    if ($dirty) saveState($dir,$state);
    flock($lock,LOCK_UN);
    fclose($lock);
    if ($status === 429) {
        header('Retry-After: '.(60 - $now % 60));
        $result = ['reason'=>$state['count'] >= 60 ? 'rate' : 'capacity'];
    }
    reply($status,$result);
} catch (Throwable $e) { reply(503); }
