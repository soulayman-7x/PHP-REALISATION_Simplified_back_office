<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X BLOG</title>

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0f0f1a;
            --card-bg: #1a1a2e;
            --primary-purple: #6a0dad;
            --primary-blue: #00ffff;
            --text-light: #e0e0e0;
            --text-muted: #a0a0b5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
        }

        .navbar {
            background-color: #0a0a12;
            border-bottom: 1px solid rgba(13, 128, 173, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .logo img {
            width: 100%;
            max-width: 50px;
        }

        .logo span {
            color: var(--primary-purple);
        }

        .btn-add {
            padding: 8px 18px;
            border: 1px solid var(--primary-blue);
            color: var(--primary-blue);
            text-decoration: none;
            z-index: 1;
            position: relative;
        }

        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 10px;
            height: 100%;
            background-color: #00ffff;
            transition: width 0.4s ease;
            z-index: -1;
        }

        .btn-add:hover::before {
            width: 100%;
        }

        .btn-add:hover {
            color: #000;
            font-weight: 600;
        }

        .container {
            padding: 40px 50px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            color: var(--text-light);
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .article-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(106, 13, 173, 0.3);
            transition: transform 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-blue);
        }

        .card-image img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: var(--text-light);
        }

        .card-content p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
        }

        .author {
            font-size: 12px;
            color: var(--primary-purple);
            font-weight: bold;
        }

        .btn-read {
            background: var(--primary-purple);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-read:hover {
            background: var(--primary-blue);
        }
    </style>
</head>

<body>
    <header class="navbar">
        <div class="logo">
            <img src="7X-V5-02-26.png" alt="7x logo">
            <h1>7X BLOG<span>.</span></h1>
        </div>
        <a href="create.php" class="btn-add">+ ADD NEW ARTICLE</a>
    </header>

    <main class="container">
        <h2 class="section-title">All Articles</h2>
        <div class="articles-grid">
            <article class="article-card">
                <div class="card-image">
                    <img src="7X-V5-02-26.png" alt="image">
                </div>
                <div class="card-content">
                    <h3>Philosophy of personal writing</h3>
                    <p>أهمية الكتابة في التعبير عن الذات وتوثيق الأفكار وتأثيرها على رحلتنا الفكرية...</p>
                    <div class="card-footer">
                        <span class="author">Author : me</span>
                        <button class="btn-read">Reade mor</button>
                    </div>
                </div>
            </article>
        </div>
    </main>

</body>

</html>