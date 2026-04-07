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

    header("Location: ../index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X BLOG // DATA INJECTION</title>

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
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

        .modal-container {
            height: 100%;
            width: 100%;
            background-color: rgba(15, 15, 26, 0.85);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-box {
            background-color: var(--card-bg);
            width: 90%;
            max-width: 500px;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            border: 1px solid var(--primary-purple);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 15px;
        }

        .btn-back {
            text-decoration: none;
            color: var(--primary-blue);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            padding: 12px;
            border-radius: 8px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-blue);
        }

        .editor-toolbar {
            background-color: rgba(0, 0, 0, 0.5);
            padding: 5px;
            border-radius: 8px 8px 0 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: none;
        }

        .editor-toolbar button {
            background: none;
            border: none;
            color: var(--text-light);
            padding: 5px 10px;
            cursor: pointer;
        }

        .add-article-form textarea {
            border-radius: 0 0 8px 8px;
        }

        .upload-area {
            border: 2px dashed rgba(106, 13, 173, 0.5);
            padding: 20px;
            text-align: center;
            border-radius: 8px;
        }

        .btn-upload {
            display: inline-block;
            background-color: transparent;
            color: var(--primary-purple);
            border: 1px solid var(--primary-purple);
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-upload:hover {
            background-color: var(--primary-purple);
            color: white;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, var(--primary-purple) 0%, var(--primary-blue) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="modal-container">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Add Article</h2>
                <a href="../index.php" class="btn-back">← RETURN</a>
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