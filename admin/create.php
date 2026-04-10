<?php
require_once '../classes/database.php';
require_once '../classes/Article.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $article = new Article($db);

    $article->title = $_POST['title'];
    $article->content = $_POST['content'];
    $article->author = $_POST['author'];

    $new_id = $article->create();

    if ($new_id) {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $filename = time() . '_7X_' . $_FILES['image']['name'];

            $physical_path = '../uploads/' . $filename;
            $db_path = 'uploads/' . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $physical_path)) {
                $article->addImage($new_id, $db_path);
            }
        }
    }

    header("Location: dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X BLOG // DATA INJECTION</title>

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&display=swap');

        :root {
            --color-7x-purple: #6A0DAD;
            --color-7x-purple-light: #B829EA;
            --color-7x-blue: #00D4FF;
            --color-7x-cyan: #00FFFF;
            --color-7x-dark: #05050A;
            --text-light: #ffffff;
            --text-muted: #a0a0a0;
            --neon-green: #00ffcc;
            --danger-neon: #ff0055;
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
            background-image: radial-gradient(circle at 50% 50%, rgba(106, 13, 173, 0.08) 0%, transparent 60%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--color-7x-purple-light);
            border-radius: 10px;
        }

        .modal-container {
            min-height: 100vh;
            width: 100%;
            background-color: rgba(5, 5, 10, 0.6);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
        }

        .modal-box {
            background-color: rgba(15, 15, 20, 0.85);
            backdrop-filter: blur(15px);
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7), 0 0 20px rgba(184, 41, 234, 0.15);
            border: 1px solid rgba(184, 41, 234, 0.3);
            position: relative;
            margin: auto;
        }

        .modal-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--color-7x-purple), var(--color-7x-cyan));
            border-radius: 12px 12px 0 0;
            box-shadow: 0 0 10px var(--color-7x-cyan);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
            padding-bottom: 15px;
        }

        .modal-header h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--text-light);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        .btn-back {
            text-decoration: none;
            color: var(--neon-green);
            font-family: 'Fira Code', monospace;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border: 1px solid transparent;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(0, 255, 204, 0.1);
            border-color: var(--neon-green);
            box-shadow: 0 0 10px rgba(0, 255, 204, 0.3);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--color-7x-cyan);
            font-family: 'Fira Code', monospace;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            padding: 12px 15px;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(160, 160, 160, 0.4);
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--color-7x-cyan);
            background-color: rgba(0, 255, 255, 0.02);
            box-shadow: inset 0 0 10px rgba(0, 255, 255, 0.05), 0 0 10px rgba(0, 255, 255, 0.2);
        }

        .editor-toolbar {
            background-color: rgba(0, 0, 0, 0.6);
            padding: 8px;
            border-radius: 6px 6px 0 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: none;
            display: flex;
            gap: 5px;
        }

        .editor-toolbar button {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid transparent;
            color: var(--text-light);
            padding: 4px 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .editor-toolbar button:hover {
            background: rgba(184, 41, 234, 0.2);
            border-color: var(--color-7x-purple-light);
            color: var(--color-7x-cyan);
        }

        .add-article-form textarea {
            border-radius: 0 0 6px 6px;
            resize: vertical;
            min-height: 120px;
        }

        .upload-area {
            border: 1px dashed rgba(184, 41, 234, 0.5);
            background: rgba(184, 41, 234, 0.03);
            padding: 25px;
            text-align: center;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .upload-area:hover {
            border-color: var(--color-7x-cyan);
            background: rgba(0, 255, 255, 0.03);
        }

        .btn-upload {
            display: inline-block;
            background-color: transparent;
            color: var(--color-7x-purple-light);
            border: 1px solid var(--color-7x-purple-light);
            padding: 8px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Fira Code', monospace;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-upload:hover {
            background-color: var(--color-7x-purple-light);
            color: var(--text-light);
            box-shadow: 0 0 15px rgba(184, 41, 234, 0.4);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: transparent;
            color: var(--color-7x-cyan);
            border: 1px solid var(--color-7x-cyan);
            border-radius: 6px;
            font-family: 'Orbitron', sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: var(--color-7x-cyan);
            color: var(--color-7x-dark);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        }
    </style>
</head>

<body>
    <div class="modal-container">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Add Article</h2>
                <a href="dashboard.php" class="btn-back">← RETURN</a>
            </div>

            <form action="" method="POST" enctype="multipart/form-data" class="add-article-form">
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" required placeholder="Write a title...">
                </div>

                <div class="form-group">
                    <label>Author:</label>
                    <input type="text" name="author" placeholder="Leave empty for 'SOULAYMAN 7X'">
                </div>

                <div class="form-group">
                    <label>The Content:</label>
                    <div class="editor-toolbar">
                        <button type="button"><b>B</b></button>
                        <button type="button"><i>I</i></button>
                        <button type="button"><u>U</u></button>
                    </div>
                    <textarea name="content" rows="6" placeholder="Write your thought here..."></textarea>
                </div>

                <div class="form-group">
                    <div class="upload-area">
                        <input type="file" id="featured-image" name="image" accept="image/*" hidden>
                        <label for="featured-image" class="btn-upload">Select Image</label>
                    </div>
                </div>
                <button type="submit" class="btn-submit">INITIALIZE</button>
            </form>
        </div>
    </div>
</body>

</html>