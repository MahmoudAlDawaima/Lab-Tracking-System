<?php
require_once 'config.php';
include 'header.php';

$message = "";

// معالجة إضافة التنزيل
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comp_no = $_POST['comp_no'];
    $soft_no = $_POST['soft_no'];
    $install_date = $_POST['install_date'];

    // إدخال البيانات لجدول التنزيلات (رقم التسلسل Serial بيزيد لحاله)
    $sql = "INSERT INTO installations (CompNo, SoftNo, InstallDate) VALUES ('$comp_no', '$soft_no', '$install_date')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success text-center'><i class='fa-solid fa-check-circle'></i> تم ربط البرنامج بالجهاز بنجاح!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>حدث خطأ أثناء عملية الربط. تأكد من البيانات.</div>";
    }
}

// جلب الأجهزة للقائمة المنسدلة
$comps_query = "SELECT CompNo, Brand FROM computers";
$comps_result = $conn->query($comps_query);

// جلب البرمجيات للقائمة المنسدلة
$softs_query = "SELECT SoftNo, SoftName FROM software";
$softs_result = $conn->query($softs_query);
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-download me-2"></i> تنزيل برنامج على جهاز</h4>
            </div>
            <div class="card-body p-4">
                
                <?php echo $message; ?>

                <form method="POST" action="">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر الجهاز</label>
                        <select name="comp_no" class="form-select" required>
                            <option value="" disabled selected>-- حدد الجهاز --</option>
                            <?php
                            if ($comps_result->num_rows > 0) {
                                while($row = $comps_result->fetch_assoc()) {
                                    echo "<option value='" . $row['CompNo'] . "'>جهاز رقم " . $row['CompNo'] . " (" . $row['Brand'] . ")</option>";
                                }
                            } else {
                                echo "<option value='' disabled>لا يوجد أجهزة! أضف جهازاً أولاً</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر البرنامج</label>
                        <select name="soft_no" class="form-select" required>
                            <option value="" disabled selected>-- حدد البرنامج --</option>
                            <?php
                            if ($softs_result->num_rows > 0) {
                                while($row = $softs_result->fetch_assoc()) {
                                    echo "<option value='" . $row['SoftNo'] . "'>" . $row['SoftName'] . "</option>";
                                }
                            } else {
                                echo "<option value='' disabled>لا يوجد برمجيات! أضف برنامجاً أولاً</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">تاريخ التنزيل</label>
                        <input type="date" name="install_date" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">حفظ التوثيق</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>