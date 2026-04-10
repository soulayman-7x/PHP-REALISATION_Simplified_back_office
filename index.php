<?php
require_once 'classes/database.php';
require_once 'classes/Article.php';

$database = new Database();
$db = $database->getConnection();
$article = new Article($db);

$articles = $article->All();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X BLOG</title>

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Inter:wght@400;500;600&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-7x-purple: #6A0DAD;
            --color-7x-purple-light: #B829EA;
            --color-7x-blue: #00D4FF;
            --color-7x-cyan: #00FFFF;
            --color-7x-dark: #05050A;
            --text-light: #ffffff;
            --text-muted: #a0a0a0;
            --neon-green: #00ffcc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--color-7x-dark);
            color: var(--text-light);
            background-image:
                radial-gradient(circle at 10% 20%, rgba(106, 13, 173, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(0, 212, 255, 0.1) 0%, transparent 40%);
            background-attachment: fixed;
            line-height: 1.6;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--color-7x-dark);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--color-7x-purple-light);
            /* border-radius: 10px; */
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 999;
            background-color: rgba(5, 5, 10, 0.7);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 212, 255, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5%;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
        }

        .logo img {
            width: 40px;
            filter: drop-shadow(0 0 8px var(--color-7x-blue));
            transition: 0.3s;
        }

        .logo:hover img {
            transform: rotate(15deg) scale(1.1);
        }

        .logo h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 2px;
            color: var(--text-light);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        .logo span {
            color: var(--color-7x-cyan);
        }

        .container {
            padding: 50px 5%;
            max-width: 1300px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-family: 'Orbitron', sans-serif;
            font-size: 34px;
            font-weight: 700;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--color-7x-purple), var(--color-7x-cyan));
            margin: 15px auto 0;
            border-radius: 5px;
            box-shadow: 0 0 15px var(--color-7x-purple-light);
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 35px;
        }

        .article-card {
            background: rgba(15, 15, 20, 0.6);
            backdrop-filter: blur(5px);
            border-radius: 12px;
            border: 1px solid rgba(184, 41, 234, 0.2);
            /* حدود بنفسجية خفيفة */
            overflow: hidden;
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .article-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--neon-green), var(--color-7x-cyan));
            opacity: 0;
            transition: 0.4s;
            z-index: 10;
        }

        .article-card:hover {
            transform: translateY(-8px);
            border-color: var(--color-7x-cyan);
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.15), 0 0 15px rgba(184, 41, 234, 0.3);
        }

        .article-card:hover::before {
            opacity: 1;
        }

        .card-image {
            position: relative;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: transform 0.5s;
        }

        .article-card:hover .card-image img {
            transform: scale(1.08);
        }

        .card-content {
            padding: 25px;
        }

        .card-content h3 {
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 12px;
            font-size: 18px;
            font-weight: 700;
            color: var(--text-light);
            line-height: 1.4;
            transition: 0.3s;
        }

        .article-card:hover .card-content h3 {
            color: var(--color-7x-cyan);
            text-shadow: 0 0 8px rgba(0, 255, 255, 0.4);
        }

        .card-content p.excerpt {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.6;
            margin-bottom: 25px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 18px;
        }

        .author {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-7x-purple-light);
            font-family: 'Fira Code', monospace;
        }

        .btn-read {
            visibility: hidden;
            position: relative;
        }

        .btn-read::after {
            content: 'READ MORE';
            visibility: visible;
            position: absolute;
            right: 0;
            bottom: -15px;
            background: transparent;
            color: var(--neon-green);
            border: 1px solid var(--neon-green);
            padding: 6px 15px;
            border-radius: 4px;
            font-family: 'Orbitron', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-read:hover::after {
            background: var(--neon-green);
            color: var(--color-7x-dark);
            box-shadow: 0 0 15px rgba(0, 255, 204, 0.5);
        }

        .err-text {
            grid-column: 1 / -1;
            color: var(--color-7x-cyan);
            background-color: rgba(0, 255, 255, 0.05);
            border: 1px dashed var(--color-7x-cyan);
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            font-family: 'Fira Code', monospace;
            font-size: 15px;
            letter-spacing: 1px;
        }

        .nexus-admin-fab {
            position: fixed;
            bottom: 35px;
            right: 35px;
            z-index: 9999;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--color-7x-dark);
            color: var(--color-7x-purple-light);
            border: 2px solid var(--color-7x-purple-light);
            box-shadow: 0 0 15px rgba(184, 41, 234, 0.3);
            transition: all 0.4s ease;
        }

        .nexus-admin-fab:hover {
            transform: scale(1.1) rotate(90deg);
            background: var(--color-7x-purple-light);
            color: var(--text-light);
            box-shadow: 0 0 25px rgba(184, 41, 234, 0.6);
            border-color: transparent;
        }
    </style>
</head>

<body>
    <header class="navbar">
        <div class="logo">
            <img src="assets/7X-V5-02-26.png" alt="7x logo">
            <h1>7X BLOG<span>_</span></h1>
        </div>
    </header>

    <main class="container">
        <h2 class="section-title">All Articles</h2>
        <div class="articles-grid">
            <?php if (count($articles) > 0): ?>
                <?php foreach ($articles as $item): ?>
                    <article class="article-card">
                        <div class="card-image">
                            <img src="<?= $item['image_path'] ? $item['image_path'] : 'uploads/default.png'  ?>" alt="<?= $item['alt_text'] ?>">
                        </div>
                        <div class="card-content">
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="excerpt"><?= htmlspecialchars($item['content']) ?></p>
                            <div class="card-footer">
                                <span class="author"><?= htmlspecialchars($item['author']) ?></span>
                                <a href="read.php?id=<?= $item['id'] ?>" class="btn-read">Reade mor</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: echo "<p class='err-text'>NO DATA FOUND IN SCANNED SECTORS</p>"; ?>
            <?php endif; ?>
        </div>
    </main>

    <a href="admin/dashboard.php" class="nexus-admin-fab" title="Admin Dashboard">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
        </svg>
    </a>

</body>

</html>