<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';

$message = "";

// معالجة إضافة البرنامج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $soft_no = $_POST['soft_no'];
    $soft_name = $_POST['soft_name'];
    $license_type = $_POST['license_type'];

    // إدخال البيانات لجدول البرمجيات
    $sql = "INSERT INTO software (SoftNo, SoftName, LicenseType) VALUES ('$soft_no', '$soft_name', '$license_type')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success text-center'><i class='fa-solid fa-check-circle'></i> تم إضافة البرنامج بنجاح!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>خطأ: رقم البرنامج موجود مسبقاً أو هناك مشكلة.</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-compact-disc me-2"></i> إضافة برنامج جديد</h4>
            </div>
            <div class="card-body p-4">
                
                <?php echo $message; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم البرنامج</label>
                        <input type="number" name="soft_no" class="form-control" placeholder="مثال: 10" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم البرنامج</label>
                        <input type="text" name="soft_name" class="form-control" placeholder="مثال: Visual Studio Code, MATLAB" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">نوع الرخصة (License Type)</label>
                        <select name="license_type" class="form-select" required>
                            <option value="" disabled selected>-- اختر نوع الرخصة --</option>
                            <option value="مفتوح المصدر (Open Source)">مفتوح المصدر (Open Source)</option>
                            <option value="مجاني (Freeware)">مجاني (Freeware)</option>
                            <option value="تجاري (Commercial)">تجاري (Commercial)</option>
                            <option value="تعليمي (Educational)">تعليمي (Educational)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">حفظ البرنامج</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>