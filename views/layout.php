<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Diet AI</title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <div class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2 3 3 0 0 0 3-3V2a.3.3 0 0 0-.2-.3z"></path><path d="M4 11v8a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-4"></path><path d="M11 2v9"></path><path d="M21 8.8A.3.3 0 1 0 21 9h-1a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2 3 3 0 0 0 3-3V9a.3.3 0 0 0-.1-.2z"></path><path d="M21 16v3a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-5"></path><path d="M14 2v14a2 2 0 0 0 2 2h4"></path></svg>
            Smart Diet AI
        </div>
        <nav>
            <a href="/" class="<?= $page === 'home' ? 'active' : '' ?>">Dashboard</a>
            <a href="/entry" class="<?= $page === 'entry' ? 'active' : '' ?>">Food Log</a>
            <a href="/profile" class="<?= $page === 'profile' ? 'active' : '' ?>">Profile</a>
        </nav>
    </header>

    <main class="fade-in">
        <?php include $view; ?>
    </main>
    
    <script src="/js/app.js"></script>
</body>
</html>
