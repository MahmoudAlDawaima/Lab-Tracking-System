<?php
// 1. الاتصال بقاعدة البيانات
require_once 'config.php';

// 2. استدعاء الترويسة (الشريط العلوي)
include 'header.php';

$message = ""; // متغير لتخزين رسالة النجاح أو الخطأ

// 3. التحقق إذا المستخدم ضغط على زر "حفظ البيانات"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lab_no = $_POST['lab_no'];
    $lab_name = $_POST['lab_name'];
    $capacity = $_POST['capacity'];

    // 4. جملة الإدخال (INSERT) لقاعدة البيانات
    $sql = "INSERT INTO labs (LabNo, LabName, Capacity) VALUES ('$lab_no', '$lab_name', '$capacity')";

    // تنفيذ الجملة والتأكد من النتيجة
    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success text-center'><i class='fa-solid fa-check-circle'></i> تم إضافة المختبر بنجاح!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>خطأ: رقم المختبر موجود مسبقاً أو هناك مشكلة بالاتصال.</div>";
    }
}
?>

<!-- واجهة المستخدم (HTML) -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-plus me-2"></i> إضافة مختبر جديد</h4>
            </div>
            <div class="card-body p-4">
                
                <!-- عرض رسالة النجاح أو الخطأ هنا -->
                <?php echo $message; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم المختبر</label>
                        <input type="number" name="lab_no" class="form-control" placeholder="مثال: 101" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم المختبر</label>
                        <input type="text" name="lab_name" class="form-control" placeholder="مثال: مختبر البرمجة" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">السعة (عدد الأجهزة)</label>
                        <input type="number" name="capacity" class="form-control" placeholder="مثال: 30" required>
                    </div>
                    
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">حفظ البيانات</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// 5. استدعاء الفوتر لتسكير الصفحة
include 'footer.php';
?>