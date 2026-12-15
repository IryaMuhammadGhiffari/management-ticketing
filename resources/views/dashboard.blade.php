<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0A0A0A">
    <title>Support Center — EGZY</title>
    <script>
        (function () {
            var t = localStorage.getItem('egzy-theme');
            var dark = t ? t === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
            var m = document.querySelector('meta[name="theme-color"]');
            if (m) m.setAttribute('content', dark ? '#0A0A0A' : '#f6f7f8');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />
    @vite(['resources/js/app.jsx'])
</head>
<body class="egzy-body">
    <div id="dashboard-root"></div>
    <script>
        window.__DASHBOARD__ = <?php echo json_encode([
            'filters' => $filters,
            'summary' => $summary,
            'serviceTypes' => $serviceTypes,
            'topIssues' => $topIssues,
            'trend' => $trend,
            'tickets' => $tickets,
            'monthOptions' => $monthOptions,
            'locationOptions' => $locationOptions,
            'serviceTypeOptions' => $serviceTypeOptions,
            'statusOptions' => $statusOptions,
            'openTicketId' => $openTicketId,
            'csrf' => $csrf,
            'updateUrlTemplate' => $updateUrlTemplate,
            'statusSaved' => $statusSaved,
            'currentMonth' => $currentMonth,
            'logoUrl' => $logoUrl,
            'logoutUrl' => route('logout'),
            'passwordUrl' => route('password.edit'),
            'userName' => auth()->user()?->name,
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script>
      window.addEventListener('pageshow', function (e) {
        if (e.persisted) { window.location.reload(); return; }
        try {
          var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
          if (nav && nav.type === 'back_forward') { window.location.reload(); }
        } catch (_) {}
      });
    </script>
</body>
</html>

