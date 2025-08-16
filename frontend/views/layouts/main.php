<?php
/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\helpers\Url;

AppAsset::register($this);

// Check if current route matches a specific one
function isActive($route)
{
    $currentRoute = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
    return $currentRoute === trim($route, '/');
}

// Check if any route in an array is active (for parent menus)
function isParentActive($routes = [])
{
    foreach ($routes as $route) {
        if (isActive($route)) {
            return true;
        }
    }
    return false;
}

// Hide layout elements on login and signup pages
$action = Yii::$app->controller->action->id;
$hideLayoutElements = in_array($action, ['login', 'signup','request-password-reset', 'reset-password', 'verify-email', 'resend-verification-email']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link rel="shortcut icon" href="<?= Yii::$app->request->baseUrl ?>/favicon.ico" type="image/x-icon">

    <?php $this->head() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            overflow-x: hidden;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .sidebar { 
            min-height: 100vh; 
            background-color: #343a40; 
            width: 70px; 
            transition: width 0.3s ease; 
            overflow-x: hidden; 
            position: fixed; 
            top: 0; 
            left: 0; 
            z-index: 1030; 
            padding-top: 10px;
        }
        .sidebar:hover { width: 220px; }
        .sidebar a, .sidebar button { 
            color: #fff; 
            display: flex; 
            align-items: center; 
            padding: 12px 15px; 
            text-decoration: none; 
            white-space: nowrap; 
            border: none; 
            background: none; 
            width: 100%; 
        }
        .sidebar a:hover, .sidebar button:hover { background-color: #495057; }
        .sidebar a i, .sidebar button i { font-size: 1.3rem; margin-right: 15px; min-width: 30px; text-align: center; }
        .sidebar a span, .sidebar button span { opacity: 0; transition: opacity 0.3s ease; }
        .sidebar:hover a span, .sidebar:hover button span { opacity: 1; }
        .sidebar a.active, .sidebar button.active { background-color: #0d6efd; }
        .submenu { display: none; background-color: #2c3034; }
        .submenu a { padding-left: 45px; font-size: 0.95rem; }
        .submenu.show { display: block; }
        
        /* Sidebar header styles */
        .sidebar-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px 10px;
            margin-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            overflow: hidden;
        }
        .sidebar-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        .sidebar:hover .sidebar-logo {
            width: 60px;
            height: 60px;
        }
        .company-name {
            color: white;
            font-weight: bold;
            font-size: 0;
            opacity: 0;
            transition: all 0.3s ease;
            white-space: nowrap;
            margin-top: 5px;
        }
        .sidebar:hover .company-name {
            font-size: 1.1rem;
            opacity: 1;
        }
        
        .topbar { 
            height: 60px; 
            background: #f8f9fa; 
            display: flex; 
            align-items: center; 
            padding: 0 15px; 
            border-bottom: 1px solid #ddd; 
            margin-left: 4px; 
            transition: margin-left 0.3s ease; 
            position: relative; 
        }
        
        /* Main content area with flex grow to push footer down */
        .main-content { 
            flex: 1 0 auto;
            margin-left: 70px; 
            transition: margin-left 0.3s ease; 
            display: flex;
            flex-direction: column;
        }
        
        /* Content wrapper that grows to fill space */
        .content-wrapper {
            flex: 1;
        }
        
        /* Footer styles */
        .footer {
            flex-shrink: 0;
            margin-top: auto;
            background-color: #f8f9fa;
            padding: 1rem 0;
            border-top: 1px solid #dee2e6;
        }
        
        /* Progress bar styles */
        .progress-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: transparent;
            z-index: 1000;
        }
        .progress-bar {
            height: 3px;
            background: #0d6efd;
            width: 0%;
            transition: width 0.4s ease;
        }
        
        @media (max-width: 768px) {
            .sidebar { 
                width: 220px; 
                transform: translateX(-100%); 
                padding-top: 0;
            }
            .sidebar.show { transform: translateX(0); }
            .sidebar a span, .sidebar button span { opacity: 1; }
            .sidebar-header {
                flex-direction: row;
                align-items: center;
                padding: 15px;
            }
            .sidebar-logo {
                width: 40px;
                height: 40px;
                margin-bottom: 0;
                margin-right: 10px;
            }
            .company-name {
                font-size: 1.1rem;
                opacity: 1;
                margin-top: 0;
            }
            .topbar { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
        .breadcrumb-item + .breadcrumb-item::before { content: " / "; }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<?php if (!$hideLayoutElements): ?>
<!-- Sidebar -->
<div class="sidebar" id="sidebarMenu">
    <!-- Sidebar Header with Company Logo and Name -->
    <div class="sidebar-header">
        <img src="<?= Yii::$app->request->baseUrl ?>/wise printing logo.png" alt="Company Logo" class="sidebar-logo">
        <div class="company-name">Wise Printing</div>
    </div>
    
    <!-- Menu Items -->
    <a href="<?= Yii::$app->homeUrl ?>" class="<?= isActive('site/index') ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>
    <a href="<?= Url::to(['/site/about']) ?>" class="<?= isActive('site/about') ? 'active' : '' ?>">
        <i class="bi bi-info-circle"></i> <span>About</span>
    </a>
    <button type="button" 
            class="<?= isParentActive(['product/index','product/create']) ? 'active' : '' ?>" 
            onclick="toggleSubmenu('productsMenu')">
        <i class="bi bi-box"></i> <span>Products</span>
    </button>
    <div id="productsMenu" class="submenu <?= isParentActive(['product/index','product/create']) ? 'show' : '' ?>">
        <a href="<?= Url::to(['/product/index']) ?>" class="<?= isActive('product/index') ? 'active' : '' ?>">All Products</a>
        <a href="<?= Url::to(['/product/create']) ?>" class="<?= isActive('product/create') ? 'active' : '' ?>">Add Product</a>
    </div>
    <a href="<?= Url::to(['/site/contact']) ?>" class="<?= isActive('site/contact') ? 'active' : '' ?>">
        <i class="bi bi-envelope"></i> <span>Contact</span>
    </a>
    <?php if (Yii::$app->user->isGuest): ?>
        <a href="<?= Url::to(['/site/signup']) ?>" class="<?= isActive('site/signup') ? 'active' : '' ?>">
            <i class="bi bi-person-plus"></i> <span>Signup</span>
        </a>
    <?php else: ?>
        <?= Html::beginForm(['/site/logout'], 'post') ?>
            <button type="submit" class="text-start text-white <?= isActive('site/logout') ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-right"></i> <span>Logout (<?= Yii::$app->user->identity->username ?>)</span>
            </button>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Main content -->
<div class="main-content">
    <?php if (!$hideLayoutElements): ?>
    <!-- Top bar with progress bar -->
    <div class="topbar d-flex align-items-center justify-content-between">
        <!-- Progress bar container -->
        <div class="progress-container">
            <div class="progress-bar" id="pageProgressBar"></div>
        </div>
        
        <button class="btn btn-outline-secondary d-md-none me-2" id="sidebarToggle">☰</button>

        <!-- Welcome message -->
        <?php if (!Yii::$app->user->isGuest): ?>
            <h5 class="mb-0 text-primary">Welcome, <?= Html::encode(Yii::$app->user->identity->username) ?>!</h5>
        <?php else: ?>
            <h5 class="mb-0">Welcome, Guest!</h5>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="content-wrapper container mt-3">
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>

    <?php if (!$hideLayoutElements): ?>
    <footer class="footer mt-auto py-3 text-muted bg-light">
        <div class="container d-flex justify-content-between">
            <p class="mb-0">&copy; Wise Printing <?= date('Y') ?></p>
            <p class="mb-0">Developed By Allen Mashiku</p>
        </div>
    </footer>
    <?php endif; ?>
</div>

<!-- Sidebar toggle scripts -->
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('sidebarMenu').classList.toggle('show');
    });

    document.addEventListener('click', function (e) {
        if (window.innerWidth <= 768) {
            let sidebar = document.getElementById('sidebarMenu');
            if (!sidebar.contains(e.target) && !document.getElementById('sidebarToggle')?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });

    function toggleSubmenu(id) {
        let menu = document.getElementById(id);
        menu.classList.toggle('show');
    }
    
    // Progress bar functionality
    document.addEventListener('DOMContentLoaded', function() {
        const progressBar = document.getElementById('pageProgressBar');
        
        // Simulate progress on page load
        if (progressBar) {
            // Start progress
            progressBar.style.width = '30%';
            
            // Simulate progress completion
            setTimeout(() => {
                progressBar.style.width = '70%';
            }, 500);
            
            // Complete when page is fully loaded
            window.addEventListener('load', () => {
                progressBar.style.width = '100%';
                setTimeout(() => {
                    progressBar.style.opacity = '0';
                    setTimeout(() => {
                        progressBar.style.width = '0%';
                        progressBar.style.opacity = '1';
                    }, 300);
                }, 300);
            });
            
            // Show progress during AJAX requests (if you use them)
            document.addEventListener('ajaxStart', () => {
                progressBar.style.width = '30%';
            });
            
            document.addEventListener('ajaxComplete', () => {
                progressBar.style.width = '100%';
                setTimeout(() => {
                    progressBar.style.opacity = '0';
                    setTimeout(() => {
                        progressBar.style.width = '0%';
                        progressBar.style.opacity = '1';
                    }, 300);
                }, 300);
            });
        }
    });
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>