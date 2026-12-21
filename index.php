<?php
declare(strict_types=1);
$configFile = __DIR__ . '/config.php';
$config = is_file($configFile) ? require $configFile : [];
function json_out(array $data, int $status=200): never {
  http_response_code($status); header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store'); echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit;
}
function cfg(array $c,string $k,string $d=''): string { $v=$c[$k]??$d; return is_string($v)?trim($v):$d; }
function ai_ready(array $c): bool { $key=cfg($c,'api_key'); return $key!=='' && $key!=='MASUKKAN_API_KEY_OPENROUTER_DI_SINI'; }
if ($_SERVER['REQUEST_METHOD']==='GET' && ($_GET['api']??'')==='health') {
  json_out(['status'=>'ok','mode'=>ai_ready($config)?'ai':'demo','model'=>cfg($config,'model','openrouter/free')]);
}
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_GET['api']??'')==='chat') {
  $body=json_decode(file_get_contents('php://input')?:'',true);
  if (!is_array($body)) json_out(['error'=>'Format permintaan tidak valid.'],400);
  $message=trim((string)($body['message']??'')); $mode=trim((string)($body['mode']??'tanya'));
  $profile=is_array($body['profile']??null)?$body['profile']:[];
  if ($message==='') json_out(['error'=>'Pesan tidak boleh kosong.'],400);
  if (mb_strlen($message)>6000) json_out(['error'=>'Pesan maksimal 6.000 karakter.'],413);
  $key=ai_ready($config)?cfg($config,'api_key'):''; $base=rtrim(cfg($config,'base_url','https://openrouter.ai/api/v1'),'/');
  $model=cfg($config,'model','openrouter/free');
  if ($key==='') {
    json_out(['answer'=>"MODE DEMO CERDASAI\n\nTopik: {$message}\n\nMulailah dengan memahami pengertian dasar, catat konsep penting, pelajari contoh penerapan, lalu uji pemahamanmu dengan menjelaskan kembali menggunakan bahasamu sendiri.\n\nCatatan: ini respons demo lokal, bukan hasil generasi model AI. Isi API Key pada config.php untuk mengaktifkan AI sungguhan.",'demo'=>true]);
  }
  $instructions=[
    'tanya'=>'Jawab pertanyaan mahasiswa dengan jelas, bertahap, dan mudah dipahami.',
    'ringkas'=>'Ringkas materi menjadi inti pembahasan, konsep penting, dan kesimpulan tanpa menghilangkan informasi utama.',
    'kuis'=>'Buat latihan soal dari topik. Sertakan pilihan jawaban, kunci jawaban, dan pembahasan singkat.',
    'rencana'=>'Susun rencana belajar realistis dan terstruktur berdasarkan target dan waktu pengguna.'
  ];
  $context=[];
  foreach(['program'=>'Program studi','semester'=>'Semester','goal'=>'Target belajar'] as $k=>$label) {
    $v=trim((string)($profile[$k]??'')); if($v!=='') $context[]=$label.': '.mb_substr($v,0,120);
  }
  $system='Kamu adalah CerdasAI, asisten belajar akademik untuk mahasiswa Indonesia. '.($instructions[$mode]??$instructions['tanya']).' Gunakan bahasa Indonesia yang alami, sopan, dan mudah dipahami. Berikan contoh bila relevan. Jangan mengarang fakta atau referensi. Jika tidak yakin, katakan dengan jujur. '.(count($context)?'Konteks pengguna: '.implode('; ',$context):'');
  if (!function_exists('curl_init')) json_out(['error'=>'Ekstensi PHP cURL belum aktif. Aktifkan extension=curl pada php.ini lalu restart Apache.'],500);
  $payload=['model'=>$model,'temperature'=>0.65,'messages'=>[['role'=>'system','content'=>$system],['role'=>'user','content'=>$message]]];
  $ch=curl_init($base.'/chat/completions');
  curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$key,'Content-Type: application/json','HTTP-Referer: http://localhost','X-Title: CerdasAI Smart Learning Assistant'],
    CURLOPT_POSTFIELDS=>json_encode($payload,JSON_UNESCAPED_UNICODE),CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_TIMEOUT=>75]);
  $raw=curl_exec($ch); $err=curl_error($ch); $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
  if($raw===false) json_out(['error'=>'Tidak dapat menghubungi penyedia AI: '.$err],502);
  $result=json_decode($raw,true);
  if($code<200||$code>=300) json_out(['error'=>(string)($result['error']['message']??'Penyedia AI mengembalikan HTTP '.$code)],502);
  $answer=$result['choices'][0]['message']['content']??'';
  if(!is_string($answer)||trim($answer)==='') json_out(['error'=>'Respons AI kosong atau format tidak dikenali.'],502);
  json_out(['answer'=>trim($answer),'demo'=>false]);
}
if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);header('Allow: GET, POST');exit('Method Not Allowed');}
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="CerdasAI adalah asisten belajar mahasiswa berbasis kecerdasan buatan.">
<meta name="theme-color" content="#10152b"><title>CerdasAI — Smart Learning Assistant</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
<a class="brand" href="index.php"><span class="brand-mark">✳</span><span class="brand-name">Cerdas<span>AI</span><small>SMART LEARNING</small></span></a>
<button class="new-chat" id="newChat"><span>＋</span> Percakapan baru</button>
<div class="side-caption">WORKSPACE</div>
<nav class="nav-menu" aria-label="Menu fitur">
<button class="nav-item active" data-mode="tanya"><span>✧</span> Tanya AI</button>
<button class="nav-item" data-mode="ringkas"><span>▤</span> Ringkas materi</button>
<button class="nav-item" data-mode="kuis"><span>☷</span> Latihan soal</button>
<button class="nav-item" data-mode="rencana"><span>◷</span> Rencana belajar</button>
</nav><div class="sidebar-spacer"></div>
<section class="profile-card"><div class="profile-heading"><span>✦</span><strong>Profil belajar</strong></div>
<label>Program studi<input id="programInput" placeholder="Contoh: Sistem Informasi" maxlength="80"></label>
<label>Semester<input id="semesterInput" placeholder="Contoh: 3" maxlength="20"></label>
<label>Target belajar<textarea id="goalInput" rows="2" placeholder="Contoh: Memahami pemrograman dasar" maxlength="160"></textarea></label>
<button class="save-profile" id="saveProfile">Simpan profil</button><p class="profile-note" id="profileNote">Profil tersimpan di browser ini.</p></section>
<div class="sidebar-footer"><i></i> AI Learning Workspace <span>v1.0</span></div>
</aside>
<main class="main-area"><header class="topbar"><button class="mobile-menu" id="mobileMenu" aria-label="Buka menu">☰</button>
<div class="crumb">Workspace <span>/</span> <strong id="modeTitle">Tanya AI</strong></div>
<div class="top-actions"><div class="connection" id="connection"><i></i><span id="connectionText">Memeriksa server</span></div><button class="clear-button" id="clearHistory" title="Hapus riwayat">⌫</button></div></header>
<section class="page-content"><div class="welcome" id="welcome">
<div class="hero-kicker">✦ YOUR PERSONAL AI STUDY PARTNER</div>
<h1>Ubah rasa ingin tahu<br>menjadi <em>pemahaman.</em></h1>
<p class="hero-description">Teman belajar digital untuk membantumu memahami materi kuliah, merangkum catatan, berlatih soal, dan menyusun strategi belajar.</p>
<div class="feature-grid">
<button class="feature-card" data-prompt="Jelaskan konsep dasar kecerdasan buatan dengan bahasa sederhana dan berikan contoh penerapannya."><span class="feature-icon violet">✧</span><b>Pahami konsep</b><small>Pelajari materi sulit dengan penjelasan sederhana.</small><i>↗</i></button>
<button class="feature-card" data-mode="ringkas" data-prompt="Bantu saya merangkum materi jaringan komputer. Buat poin-poin penting dan kesimpulan."><span class="feature-icon blue">▤</span><b>Ringkas materi</b><small>Temukan inti dari catatan dan materi panjang.</small><i>↗</i></button>
<button class="feature-card" data-mode="kuis" data-prompt="Buatkan 5 soal pilihan ganda tentang dasar pemrograman, sertakan kunci dan pembahasan."><span class="feature-icon amber">☷</span><b>Latihan soal</b><small>Uji pemahaman sebelum menghadapi ujian.</small><i>↗</i></button>
<button class="feature-card" data-mode="rencana" data-prompt="Buatkan rencana belajar 7 hari untuk persiapan ujian pemrograman dasar, 2 jam setiap hari."><span class="feature-icon mint">◷</span><b>Atur jadwal</b><small>Susun target belajar yang terarah dan realistis.</small><i>↗</i></button>
</div></div>
<section class="chat-section" aria-label="Percakapan CerdasAI"><div class="chat-messages" id="chatMessages" aria-live="polite"></div>
<form class="composer" id="chatForm"><label class="sr-only" for="messageInput">Tulis pertanyaan</label>
<textarea id="messageInput" rows="1" maxlength="6000" placeholder="Tanyakan sesuatu atau tempel materi kuliahmu..." required></textarea>
<div class="composer-bottom"><span class="composer-hint">↵ Enter untuk mengirim · Shift + Enter untuk baris baru</span><button class="send-button" id="sendButton" type="submit"><span>Kirim</span><b>↑</b></button></div></form>
<p class="disclaimer">CerdasAI dapat melakukan kesalahan. Periksa kembali informasi penting dari sumber tepercaya.</p></section>
</section></main></div><script src="app.js" defer></script></body></html>
