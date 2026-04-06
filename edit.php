<?php 
require_once 'database.php';
require_once 'article.php';

$database = new Database();
$db = $database->getConnection();
$articleManager = new Article($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $articleManager->id = $_POST['id'];
    $articleManager->title = $_POST['title'];
    $articleManager->content = $_POST['content'];
    $articleManager->author = $_POST['author'];

    if ($articleManager->update()) {
        header("Location: index.php");
        exit;
    }
} elseif (isset($_GET['id'])) {
    $currentArticle = $articleManager->find($_GET['id']);

    if (!$currentArticle) {
        header("Location: index.php");
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X_NEXUS // DATA_MODIFICATION</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* المتغيرات الأساسية (الداكن الفاخر والبسيط) */
        :root {
            --bg-base: #09090b;
            --bg-surface: #121214;
            --bg-input: rgba(255, 255, 255, 0.03);
            
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-focus: rgba(59, 130, 246, 0.5); /* التركيز هنا باللون الأزرق لتمييز التعديل */
            
            --text-primary: #fafafa;
            --text-secondary: #a1a1aa;
            
            --accent-purple: #9333ea;
            --accent-blue: #3b82f6; /* الأزرق الفاخر */
        }

        /* الإعدادات العامة وخلفية الصفحة */
        body {
            background-color: var(--bg-base);
            background-image: radial-gradient(circle at 50% 0%, rgba(59, 130, 246, 0.08) 0%, transparent 40%),
                              radial-gradient(circle at 50% 100%, rgba(147, 51, 234, 0.03) 0%, transparent 40%);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        /* بطاقة النموذج */
        .form-card {
            background: var(--bg-surface);
            padding: 40px;
            border-radius: 12px;
            border: 1px solid var(--border-subtle);
            width: 100%;
            max-width: 480px;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.5), 0 8px 32px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
        }

        /* خط إضاءة علوي دقيق يميل للأزرق */
        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-blue), var(--accent-purple), transparent);
            opacity: 0.6;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0 0 8px 0;
            letter-spacing: -0.02em;
        }

        .subtitle {
            font-family: 'Fira Code', monospace;
            color: var(--text-secondary);
            font-size: 0.8rem;
            margin: 0 0 30px 0;
            letter-spacing: 0.05em;
        }

        .input-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            padding: 12px 14px;
            border-radius: 8px;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            box-sizing: border-box;
            outline: none;
            transition: all 0.2s ease;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* تأثيرات التركيز زرقاء لتمييز وضع التعديل */
        input[type="text"]:focus,
        textarea:focus {
            border-color: var(--border-focus);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        /* زر الإرسال (أزرق فاخر) */
        .btn-submit {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%), var(--accent-blue);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
            width: 100%;
            padding: 14px;
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-submit:hover {
            background: linear-gradient(180deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 100%), #2563eb;
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            margin-top: 20px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: var(--text-primary);
        }

        .back-link svg {
            width: 16px;
            height: 16px;
        }
    </style>
</head>
<body>

    <div class="form-card">
        <h2>Modify Record</h2>
        <p class="subtitle">// UPDATE DATA IN NEXUS CORE</p>
        
        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($currentArticle['id']) ?>">

            <div class="input-group">
                <label>Designation (Title)</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($currentArticle['title']) ?>">
            </div>

            <div class="input-group">
                <label>Operator (Author)</label>
                <input type="text" name="author" required value="<?= htmlspecialchars($currentArticle['author']) ?>">
            </div>

            <div class="input-group">
                <label>Data Payload (Content)</label>
                <textarea name="content" rows="6" required><?= htmlspecialchars($currentArticle['content']) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">
                Execute Modification
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </form>

        <a href="index.php" class="back-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Cancel Operation
        </a>
    </div>

</body>
</html>