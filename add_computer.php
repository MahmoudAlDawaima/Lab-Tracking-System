<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';

$message = "";

// معالجة إضافة الجهاز
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comp_no = $_POST['comp_no'];
    $brand = $_POST['brand'];
    $specs = $_POST['specs'];
    $lab_no = $_POST['lab_no'];

    // إدخال البيانات لجدول الأجهزة
    $sql = "INSERT INTO computers (CompNo, Brand, Specs, LabNo) VALUES ('$comp_no', '$brand', '$specs', '$lab_no')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success text-center'><i class='fa-solid fa-check-circle'></i> تم إضافة الجهاز بنجاح!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>خطأ: رقم الجهاز موجود مسبقاً أو هناك مشكلة.</div>";
    }
}

// جلب المختبرات من الداتا بيس عشان نحطهم بالقائمة المنسدلة
$labs_query = "SELECT LabNo, LabName FROM labs";
$labs_result = $conn->query($labs_query);
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-computer me-2"></i> إضافة جهاز جديد</h4>
            </div>
            <div class="card-body p-4">
                
                <?php echo $message; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم الجهاز</label>
                        <input type="number" name="comp_no" class="form-control" placeholder="مثال: 1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">الشركة المصنعة (Brand)</label>
                        <input type="text" name="brand" class="form-control" placeholder="مثال: Dell, HP, Lenovo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">المواصفات (Specs)</label>
                        <textarea name="specs" class="form-control" rows="3" placeholder="مثال: Core i7, 16GB RAM, 512GB SSD" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">المختبر التابع له</label>
                        <select name="lab_no" class="form-select" required>
                            <option value="" disabled selected>-- اختر المختبر --</option>
                            <?php
                            // طباعة المختبرات كخيارات داخل القائمة
                            if ($labs_result->num_rows > 0) {
                                while($row = $labs_result->fetch_assoc()) {
                                    echo "<option value='" . $row['LabNo'] . "'>" . $row['LabName'] . " (رقم: " . $row['LabNo'] . ")</option>";
                                }
                            } else {
                                echo "<option value='' disabled>لا يوجد مختبرات! أضف مختبر أولاً</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">حفظ الجهاز</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>