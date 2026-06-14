<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';

// استعلامات لجلب إحصائيات سريعة للنظام
$labs_count = $conn->query("SELECT COUNT(*) as count FROM labs")->fetch_assoc()['count'];
$comps_count = $conn->query("SELECT COUNT(*) as count FROM computers")->fetch_assoc()['count'];
?>

<div class="row mt-4">
    <div class="col-12 text-center mb-5">
        <h1 class="fw-bold" style="color: var(--color-primary);">نظام إدارة المختبرات</h1>
        <p class="text-muted fs-5">مرحباً بك في لوحة التحكم الرئيسية، يمكنك التنقل بين أقسام النظام من القائمة العلوية.</p>
    </div>
</div>

<div class="row justify-content-center text-center">
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 h-100" style="border-bottom: 5px solid var(--color-primary) !important;">
            <div class="card-body py-5">
                <i class="fa-solid fa-building fa-3x mb-3" style="color: var(--color-secondary);"></i>
                <h3 class="fw-bold">المختبرات</h3>
                <h2 class="display-4 fw-bold text-dark"><?php echo $labs_count; ?></h2>
                <a href="view_labs.php" class="btn btn-outline-dark mt-3">عرض التفاصيل</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 h-100" style="border-bottom: 5px solid var(--color-primary) !important;">
            <div class="card-body py-5">
                <i class="fa-solid fa-computer fa-3x mb-3" style="color: var(--color-secondary);"></i>
                <h3 class="fw-bold">الأجهزة</h3>
                <h2 class="display-4 fw-bold text-dark"><?php echo $comps_count; ?></h2>
                <a href="view_computers.php" class="btn btn-outline-dark mt-3">عرض التفاصيل</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>