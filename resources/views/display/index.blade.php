<!doctype html>
<html lang="id">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#00ff00">
  <title>LED Display</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=Montserrat:wght@400;500;600;700;800;900&family=Oswald:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&family=Noto+Color+Emoji&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/display.css') }}">
</head>
<body>
  <main id="display-stage" class="display-stage">
    <div id="display-content" class="display-content hidden">
      <div id="display-message" class="display-message"></div>
      <div id="display-name" class="display-name"></div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/@twemoji/api@latest/dist/twemoji.min.js" crossorigin="anonymous"></script>
  <script src="{{ asset('assets/js/display.js') }}"></script>
</body>
</html>
