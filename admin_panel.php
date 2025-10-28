<?php
session_start();
require_once 'includes/functions.php';

requireAdminLogin();

// Handle form submissions
$message = '';
$messageType = '';

if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_main_news') {
        $title = $_POST['title'] ?? '';
        $news_date = $_POST['news_date'] ?? '';
        $content = $_POST['content'] ?? '';
        $currentNews = getMainNews();
        
        $imagePath = $currentNews['image_path'] ?? '';
        $videoPath = $currentNews['video_path'] ?? '';
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadedImage = uploadFile($_FILES['image'], 'uploads/images/');
            if ($uploadedImage) {
                $imagePath = $uploadedImage;
            }
        }
        
        // Handle video upload
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $uploadedVideo = uploadFile($_FILES['video'], 'uploads/videos/');
            if ($uploadedVideo) {
                $videoPath = $uploadedVideo;
            }
        }
        
        if ($title && $news_date && $content) {
            $pdo = getDbConnection();
            
            if ($currentNews) {
                // Update existing news
                $stmt = $pdo->prepare("UPDATE main_news SET title = ?, news_date = ?, content = ?, image_path = ?, video_path = ?, updated_at = NOW() WHERE id = ?");
                $success = $stmt->execute([$title, $news_date, $content, $imagePath, $videoPath, $currentNews['id']]);
            } else {
                // Insert new news
                $stmt = $pdo->prepare("INSERT INTO main_news (title, news_date, content, image_path, video_path) VALUES (?, ?, ?, ?, ?)");
                $success = $stmt->execute([$title, $news_date, $content, $imagePath, $videoPath]);
            }
            
            if ($success) {
                $message = 'تم حفظ البيانات بنجاح';
                $messageType = 'success';
            } else {
                $message = 'حدث خطأ أثناء حفظ البيانات';
                $messageType = 'error';
            }
        } else {
            $message = 'يرجى ملء جميع الحقول المطلوبة';
            $messageType = 'error';
        }
    }
}

// Get current main news for editing
$mainNews = getMainNews();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم الإدارية - القنصلية العامة</title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #11216a;
            --secondary-color: #ede523;
            --accent-color: #bfb80d;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --text-color: #333;
            --white: #ffffff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --success-color: #28a745;
            --error-color: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Amiri', serif;
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .header {
            background: linear-gradient(to right, var(--primary-color), #1a2980);
            color: var(--white);
            padding: 20px 0;
            box-shadow: var(--shadow);
        }

        .header .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 1.8rem;
        }

        .header .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--secondary-color);
            color: var(--primary-color);
            text-decoration: none;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Amiri', serif;
            font-size: 1rem;
        }

        .btn:hover {
            background-color: var(--accent-color);
        }

        .btn-danger {
            background-color: var(--error-color);
            color: var(--white);
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background: var(--white);
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 20px;
            font-size: 1.3rem;
            font-weight: bold;
        }

        .card-body {
            padding: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: var(--primary-color);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: 'Amiri', serif;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .file-input-group {
            position: relative;
            display: inline-block;
            cursor: pointer;
            width: 100%;
        }

        .file-input-group input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: block;
            padding: 12px;
            background: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 5px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-input-label:hover {
            border-color: var(--primary-color);
            background: #e9ecef;
        }

        .current-file {
            margin-top: 10px;
            padding: 10px;
            background: #e8f5e8;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .preview-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #eee;
        }

        .preview-section h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .preview-card {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #f8f9fa;
        }

        .preview-card .card-header {
            background: var(--primary-color);
            color: var(--white);
            padding: 15px;
            margin: -20px -20px 20px -20px;
            border-radius: 6px 6px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .preview-card img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin: 10px 0;
        }

        .preview-card video {
            width: 100%;
            max-height: 300px;
            border-radius: 5px;
            margin: 10px 0;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .header .container {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-cogs"></i> لوحة التحكم الإدارية</h1>
            <div class="user-info">
                <span>مرحباً، <?php echo h($_SESSION['admin_username']); ?></span>
                <a href="index.php" class="btn" target="_blank">
                    <i class="fas fa-eye"></i> عرض الموقع
                </a>
                <a href="admin_logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> خروج
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo h($message); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-newspaper"></i> إدارة الخبر الرئيسي
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_main_news">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title"><i class="fas fa-heading"></i> عنوان الخبر *</label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo $mainNews ? h($mainNews['title']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="news_date"><i class="fas fa-calendar"></i> تاريخ الخبر *</label>
                            <input type="date" id="news_date" name="news_date" required 
                                   value="<?php echo $mainNews ? $mainNews['news_date'] : date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content"><i class="fas fa-align-right"></i> محتوى الخبر *</label>
                        <textarea id="content" name="content" rows="8" required><?php echo $mainNews ? h($mainNews['content']) : ''; ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-image"></i> صورة الخبر</label>
                            <div class="file-input-group">
                                <input type="file" id="image" name="image" accept="image/*">
                                <label for="image" class="file-input-label">
                                    <i class="fas fa-cloud-upload-alt"></i> اختر صورة الخبر
                                </label>
                            </div>
                            <?php if ($mainNews && $mainNews['image_path'] && file_exists($mainNews['image_path'])): ?>
                                <div class="current-file">
                                    <i class="fas fa-image"></i> الصورة الحالية: <?php echo basename($mainNews['image_path']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-video"></i> فيديو الخبر</label>
                            <div class="file-input-group">
                                <input type="file" id="video" name="video" accept="video/*">
                                <label for="video" class="file-input-label">
                                    <i class="fas fa-cloud-upload-alt"></i> اختر فيديو الخبر
                                </label>
                            </div>
                            <?php if ($mainNews && $mainNews['video_path']): ?>
                                <div class="current-file">
                                    <i class="fas fa-video"></i> الفيديو الحالي: <?php echo basename($mainNews['video_path']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn" style="font-size: 1.2rem; padding: 15px 30px;">
                        <i class="fas fa-save"></i> حفظ التغييرات
                    </button>
                </form>

                <?php if ($mainNews): ?>
                <div class="preview-section">
                    <h3><i class="fas fa-eye"></i> معاينة الخبر الحالي</h3>
                    <div class="preview-card">
                        <div class="card-header">
                            <h3><?php echo h($mainNews['title']); ?></h3>
                            <span><?php echo formatArabicDate($mainNews['news_date']); ?></span>
                        </div>
                        
                        <?php if ($mainNews['image_path'] && file_exists($mainNews['image_path'])): ?>
                            <img src="<?php echo h($mainNews['image_path']); ?>" alt="<?php echo h($mainNews['title']); ?>">
                        <?php endif; ?>
                        
                        <p><?php echo nl2br(h($mainNews['content'])); ?></p>
                        
                        <?php if ($mainNews['video_path'] && file_exists($mainNews['video_path'])): ?>
                            <video controls>
                                <source src="<?php echo h($mainNews['video_path']); ?>" type="video/mp4">
                                متصفحك لا يدعم تشغيل الفيديو.
                            </video>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // File input preview functionality
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const label = e.target.nextElementSibling;
            if (file) {
                label.innerHTML = '<i class="fas fa-check"></i> تم اختيار: ' + file.name;
                label.style.borderColor = 'var(--success-color)';
                label.style.color = 'var(--success-color)';
            }
        });

        document.getElementById('video').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const label = e.target.nextElementSibling;
            if (file) {
                label.innerHTML = '<i class="fas fa-check"></i> تم اختيار: ' + file.name;
                label.style.borderColor = 'var(--success-color)';
                label.style.color = 'var(--success-color)';
            }
        });
    </script>
</body>
</html>
