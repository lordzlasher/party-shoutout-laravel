<!doctype html>
<html lang="id">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#090b12">
  <title>Admin — Party Shoutout</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700;800&family=Montserrat:wght@400;500;600;700;800;900&family=Oswald:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&family=Noto+Color+Emoji&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">
  @guest<section id="login-view" class="login-wrap"><div class="login-card">
    <a class="brand" href="/"><span class="brand-mark">✳</span> PARTY<span>SHOUTOUT</span></a><p class="section-kicker">ADMIN ACCESS</p><h1>Welcome back.</h1><p class="muted">Login untuk mengelola shoutout event.</p>
    <form id="login-form"><label for="username">Username</label><input id="username" autocomplete="username" required><label for="password">Password</label><input id="password" type="password" autocomplete="current-password" required><button class="primary-button" type="submit">LOGIN <span>→</span></button><p id="login-error" class="error-text" role="alert">@error('username'){{ $message }}@enderror</p></form>
  </div></section>@endguest

  @auth<main id="dashboard-view" class="dashboard">
    <aside class="sidebar">
      <a class="brand" href="/"><span class="brand-mark">✳</span> PARTY<span>SHOUTOUT</span></a>
      <div class="sidebar-label">WORKSPACE</div>
      <button class="side-link active" type="button" data-workspace="messages">▦ <span>Messages</span></button>
      <button class="side-link" type="button" data-workspace="submission">◷ <span>Submission Settings</span></button>
      <button class="side-link" type="button" data-workspace="appearance">◈ <span>Display Appearance</span></button>
      <a class="side-link" href="/display" target="_blank" rel="noopener">▣ <span>LED Display</span><b>↗</b></a>
      <div class="sidebar-bottom"><div class="admin-avatar">A</div><div><strong>Administrator</strong><small>Event control</small></div><button id="logout-button" class="icon-button" title="Logout">↪</button></div>
    </aside>

    <section class="main-panel">
      <header class="topbar"><div><p class="section-kicker">EVENT CONTROL</p><h1 id="workspace-title">Messages</h1></div><div class="top-actions"><span class="connection"><i></i> Connected</span><a class="outline-button" href="/display" target="_blank" rel="noopener">OPEN DISPLAY ↗</a></div></header>

      <section id="messages-workspace" class="workspace-panel">
        <section class="settings-card" style="margin-bottom:22px"><div class="section-toolbar"><div><p class="section-kicker">ADMIN COMPOSER</p><h2>Send a shoutout as admin</h2><small>Admin login is exempt from visitor cooldown.</small></div></div><form id="admin-send-form"><div class="setting-grid"><div class="setting-group"><label for="admin-send-name">Name</label><input id="admin-send-name" maxlength="100" required placeholder="Nama pengirim"></div><div class="setting-group"><label for="admin-send-message">Message</label><textarea id="admin-send-message" maxlength="5000" required rows="2" placeholder="Tulis shoutout..."></textarea></div></div><div class="settings-actions"><button class="primary-button" type="submit" id="admin-send-button">SEND MESSAGE ↗</button></div></form></section>
        <section class="stats-grid">
          <article class="stat-card"><span>Total messages</span><strong id="stat-total">—</strong><small>All submissions</small></article>
          <article class="stat-card"><span>New messages</span><strong id="stat-new">—</strong><small>Not displayed yet</small></article>
          <article class="stat-card"><span>Displayed</span><strong id="stat-displayed">—</strong><small>Previously displayed</small></article>
        </section>
        <section class="messages-workspace-grid">
          <div class="messages-column">
            <div class="section-toolbar"><div><p class="section-kicker">INBOX</p><h2>Incoming shoutouts</h2></div><div class="toolbar-actions"><input id="search-input" class="search-input" type="search" placeholder="Search messages..."><button id="clear-all-button" class="danger-outline">CLEAR ALL</button></div></div>
            <div class="filter-row"><button class="filter-button active" data-filter="all">All <span id="count-all">0</span></button><button class="filter-button" data-filter="new">New <span id="count-new">0</span></button><button class="filter-button" data-filter="displayed">Displayed <span id="count-displayed">0</span></button></div>
            <div class="table-wrap"><table><thead><tr><th>SENDER</th><th>MESSAGE</th><th>SUBMITTED</th><th>STATUS</th><th>ACTION</th></tr></thead><tbody id="messages-body"><tr><td colspan="5" class="empty-cell">Loading messages...</td></tr></tbody></table></div>
            <p class="refresh-note"><span class="refresh-dot"></span> Auto-refreshing every 3 seconds</p>
          </div>
          <aside class="active-preview-card"><div class="preview-heading"><div><p class="section-kicker">NOW ON SCREEN</p><h2>Live Preview</h2></div><button id="clear-display-button" class="danger-outline">CLEAR DISPLAY</button></div>
            <div class="preview-frame"><div id="display-preview" class="display-preview"><div id="preview-content" class="display-preview-content hidden"><div id="preview-message" class="display-preview-message"></div><div id="preview-name" class="display-preview-name"></div></div></div></div>
            <div class="active-message-meta"><strong id="current-name">No message displayed</strong><p id="current-message">LED screen is currently clear.</p></div>
            <p class="preview-note">Preview mengikuti pesan aktif dan pengaturan tampilan LED.</p>
          </aside>
        </section>
      </section>

      <section id="submission-workspace" class="workspace-panel hidden"><div class="section-toolbar"><div><p class="section-kicker">RATE LIMIT</p><h2>Submission Settings</h2></div></div><div class="settings-card"><div class="setting-group"><label for="cooldown-minutes">Visitor cooldown (minutes)</label><input id="cooldown-minutes" type="number" min="0" max="10080" value="10"><small>Set 0 to disable cooldown. Logged-in admins are always exempt.</small></div><div class="settings-actions"><button id="save-cooldown" class="primary-button" type="button">SAVE COOLDOWN</button><span id="cooldown-saved" class="muted"></span></div></div></section>
      <section id="appearance-workspace" class="workspace-panel hidden">
        <div class="section-toolbar appearance-toolbar"><div><p class="section-kicker">VISUAL CONTROL</p><h2>Display Appearance</h2><p class="muted small-copy">Atur tampilan LED dan lihat hasilnya sebelum diterapkan.</p></div><span class="settings-saved" id="settings-saved">Pengaturan tersimpan setelah APPLY.</span></div>
        <div class="settings-layout">
          <div class="settings-card">
            <div class="setting-group"><label>Background</label><div class="color-presets"><button type="button" class="color-preset active" data-bg="#00ff00"><i style="background:#00ff00"></i>Green</button><button type="button" class="color-preset" data-bg="#0000ff"><i style="background:#0000ff"></i>Blue</button><button type="button" class="color-preset" data-bg="#000000"><i style="background:#000000"></i>Black</button><button type="button" class="color-preset" data-bg="#ffffff"><i style="background:#ffffff"></i>White</button></div><div class="custom-color"><span>Custom color</span><input id="setting-bg" type="color" value="#00ff00" aria-label="Custom background color"></div></div>
            <div class="setting-grid">
              <div class="setting-group"><label for="setting-text-color">Text color</label><div class="custom-color"><span>Choose any color</span><input id="setting-text-color" type="color" value="#ffffff"></div></div>
              <div class="setting-group"><label for="setting-font">Font family</label><select id="setting-font"><option value="Arial">Arial</option><option value="Anton">Anton</option><option value="Bebas Neue">Bebas Neue</option><option value="Montserrat">Montserrat</option><option value="Oswald">Oswald</option><option value="Poppins">Poppins</option></select></div>
              <div class="setting-group"><label for="setting-message-size">Message size <b id="message-size-value">100 px</b></label><input id="setting-message-size" type="range" min="32" max="180" value="100"></div>
              <div class="setting-group"><label for="setting-name-size">Name size <b id="name-size-value">42 px</b></label><input id="setting-name-size" type="range" min="18" max="90" value="42"></div>
              <div class="setting-group"><label for="setting-text-case">Text case</label><select id="setting-text-case"><option value="none">Normal</option><option value="uppercase">UPPERCASE</option><option value="lowercase">lowercase</option><option value="capitalize">Capitalize Every Word</option></select></div>
            </div>
            <div class="shadow-heading"><label class="toggle-line"><input id="setting-shadow-enabled" type="checkbox" checked> Text shadow</label></div>
            <div class="setting-grid shadow-controls">
              <div class="setting-group"><label for="setting-shadow-blur">Blur <b id="shadow-blur-value">10 px</b></label><input id="setting-shadow-blur" type="range" min="0" max="40" value="10"></div>
              <div class="setting-group"><label for="setting-shadow-opacity">Intensity <b id="shadow-opacity-value">50%</b></label><input id="setting-shadow-opacity" type="range" min="0" max="100" value="50"></div>
              <div class="setting-group"><label for="setting-shadow-distance">Distance <b id="shadow-distance-value">3 px</b></label><input id="setting-shadow-distance" type="range" min="0" max="20" value="3"></div>
              <div class="setting-group"><label for="setting-shadow-angle">Angle <b id="shadow-angle-value">135°</b></label><input id="setting-shadow-angle" type="range" min="0" max="360" value="135"></div>
            </div>
            <div class="settings-actions"><button id="reset-settings" class="outline-button" type="button">RESET DEFAULT</button><button id="apply-settings" class="primary-button" type="button">APPLY TO DISPLAY <span>↗</span></button></div>
          </div>
          <div class="appearance-preview-card"><div class="preview-label">DISPLAY PREVIEW</div><div class="appearance-preview-frame"><div id="appearance-preview" class="display-preview"><div id="appearance-preview-content" class="display-preview-content hidden"><div id="appearance-preview-message" class="display-preview-message"></div><div id="appearance-preview-name" class="display-preview-name"></div></div></div></div><p class="preview-note">Menggunakan pesan yang sedang aktif. Perubahan di sini adalah preview sampai kamu menekan APPLY TO DISPLAY.</p></div>
        </div>
      </section>
    </section>
  </main>@endauth

  <footer class="admin-footer"><span>DEVELOPED BY</span><svg class="github-mark" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.55.1.76-.24.76-.54v-2.1c-3.1.68-3.75-1.32-3.75-1.32-.5-1.3-1.24-1.65-1.24-1.65-1.01-.69.08-.68.08-.68 1.12.08 1.7 1.15 1.7 1.15.99 1.7 2.6 1.21 3.23.92.1-.72.39-1.21.7-1.49-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.14a10.6 10.6 0 0 1 5.55 0c2.11-1.44 3.05-1.14 3.05-1.14.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3.01 0 4.29-2.61 5.23-5.1 5.5.4.35.75 1.02.75 2.06v3.12c0 .3.2.65.76.54A11.1 11.1 0 0 0 12 .9Z"/></svg><a href="https://github.com/lordzlasher" target="_blank" rel="noopener noreferrer">PRMN</a></footer>
  <div id="clear-all-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="clear-modal-title"><div class="confirm-modal"><div class="modal-icon">!</div><p class="section-kicker">DANGER ZONE</p><h2 id="clear-modal-title">Clear all messages?</h2><p>Semua pesan yang masuk akan dihapus permanen dan layar LED akan dikosongkan. Tindakan ini tidak bisa dibatalkan.</p><div class="modal-actions"><button id="cancel-clear-all" class="outline-button" type="button">CANCEL</button><button id="confirm-clear-all" class="danger-solid" type="button">YES, DELETE ALL</button></div></div></div>
  <div id="toast" class="toast" role="status"></div>
  <form id="logout-form" method="POST" action="{{ route('admin.logout') }}" hidden>@csrf</form>
  <script src="https://cdn.jsdelivr.net/npm/@twemoji/api@latest/dist/twemoji.min.js" crossorigin="anonymous"></script>
  <script src="{{ asset('assets/js/admin.js') }}"></script>
</body></html>
