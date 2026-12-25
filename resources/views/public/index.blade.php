<!doctype html>
<html lang="id">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#090b12">
  <title>Party Shoutout</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
  <main class="public-shell">
    <header class="brand-row">
      <a class="brand" href="/" aria-label="Party Shoutout home"><span class="brand-mark">✳</span> PARTY<span>SHOUTOUT</span></a>
      <span class="live-pill"><i></i> LIVE EVENT</span>
    </header>

    <section class="hero">
      <div class="eyebrow">YOUR MOMENT. YOUR MESSAGE.</div>
      <h1>Make some<br><span>noise tonight.</span></h1>
      <p class="hero-copy">Kirim pesan, shoutout, atau ucapan untuk ditampilkan di layar malam ini.</p>
    </section>

    <section class="form-card">
      <div class="card-heading">
        <div>
          <p class="section-kicker">SEND A SHOUTOUT</p>
          <h2>Drop your message</h2>
        </div>
        <span class="sparkle">✦</span>
      </div>
      <form id="shoutout-form">
        <label for="name">Nama kamu</label>
        <input id="name" name="name" type="text" placeholder="Masukkan nama" autocomplete="name" required maxlength="100">
        <label for="message">Pesan kamu</label>
        <textarea id="message" name="message" placeholder="Tulis ucapanmu di sini..." rows="5" required></textarea>
        <button class="primary-button" id="send-button" type="submit">
          <span>KIRIM UCAPAN</span><span aria-hidden="true">↗</span>
        </button>
        <p class="form-note">Pastikan pesanmu seru dan tetap respectful ✨</p>
      </form>
      <div id="form-feedback" class="feedback" role="status" aria-live="polite"></div>
    </section>
    <footer class="public-footer"><span>DEVELOPED BY</span><svg class="github-mark" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.55.1.76-.24.76-.54v-2.1c-3.1.68-3.75-1.32-3.75-1.32-.5-1.3-1.24-1.65-1.24-1.65-1.01-.69.08-.68.08-.68 1.12.08 1.7 1.15 1.7 1.15.99 1.7 2.6 1.21 3.23.92.1-.72.39-1.21.7-1.49-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.14a10.6 10.6 0 0 1 5.55 0c2.11-1.44 3.05-1.14 3.05-1.14.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3.01 0 4.29-2.61 5.23-5.1 5.5.4.35.75 1.02.75 2.06v3.12c0 .3.2.65.76.54A11.1 11.1 0 0 0 12 .9Z"/></svg><a href="https://github.com/lordzlasher" target="_blank" rel="noopener noreferrer">PRMN</a></footer>
  </main>
  <script src="{{ asset('assets/js/public.js') }}"></script>
</body>
</html>
