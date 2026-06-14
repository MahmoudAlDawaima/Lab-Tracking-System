<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المختبرات</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* تعريف الألوان الخاصة فيك */
        :root {
            --color-primary: #f25c54;
            --color-secondary: #f27059;
            --color-light: #f4845f;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: white !important;
            font-weight: 500;
        }
        .navbar-custom .nav-link:hover {
            background-color: var(--color-light);
            border-radius: 5px;
            transition: 0.3s;
        }
        
        .btn-custom {
            background-color: var(--color-primary);
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background-color: var(--color-secondary);
            color: white;
        }

        .main-container {
            margin-top: 30px;
            margin-bottom: 50px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fa-solid fa-desktop me-2"></i> إدارة المختبرات
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="target="#navbarNav" style="border-color: white;">
            <i class="fa-solid fa-bars" style="color: white;"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="fa-solid fa-house me-1"></i> الرئيسية</a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-building me-1"></i> المختبرات
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="add_lab.php">إضافة مختبر</a></li>
                        <li><a class="dropdown-item" href="view_labs.php">عرض المختبرات</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-computer me-1"></i> الأجهزة
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="add_computer.php">إضافة جهاز</a></li>
                        <li><a class="dropdown-item" href="view_computers.php">عرض الأجهزة</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-compact-disc me-1"></i> البرمجيات
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="add_software.php">إضافة برنامج</a></li>
                        <li><a class="dropdown-item" href="view_software.php">عرض البرمجيات</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-download me-1"></i> التنزيلات
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="add_installation.php">إضافة تنزيل</a></li>
                        <li><a class="dropdown-item" href="view_installations.php">عرض التنزيلات</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-wrench me-1"></i> الصيانة
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="add_maintenance.php">إضافة بلاغ صيانة</a></li>
                        <li><a class="dropdown-item" href="view_maintenance.php">عرض بلاغات الصيانة</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="container main-container">