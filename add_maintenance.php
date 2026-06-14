<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';

$message = "";

// معالجة إضافة بلاغ الصيانة
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comp_no = $_POST['comp_no'];
    $issue_desc = $_POST['issue_desc'];
    $status = $_POST['status'];
    $report_date = $_POST['report_date'];

    // إدخال البيانات لجدول الصيانة (رقم التذكرة TicketNo بيزيد لحاله AUTO_INCREMENT)
    $sql = "INSERT INTO maintenance (CompNo, IssueDesc, Status, ReportDate) 
            VALUES ('$comp_no', '$issue_desc', '$status', '$report_date')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success text-center'><i class='fa-solid fa-check-circle'></i> تم تسجيل بلاغ الصيانة بنجاح!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>حدث خطأ أثناء تسجيل البلاغ. تأكد من البيانات.</div>";
    }
}

// جلب الأجهزة من الداتا بيس عشان نختار منها الجهاز الخربان
$comps_query = "SELECT CompNo, Brand FROM computers";
$comps_result = $conn->query($comps_query);
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-wrench me-2"></i> تسجيل بلاغ صيانة جديد</h4>
            </div>
            <div class="card-body p-4">
                
                <?php echo $message; ?>

                <form method="POST" action="">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر الجهاز الذي به مشكلة</label>
                        <select name="comp_no" class="form-select" required>
                            <option value="" disabled selected>-- حدد الجهاز --</option>
                            <?php
                            if ($comps_result->num_rows > 0) {
                                while($row = $comps_result->fetch_assoc()) {
                                    echo "<option value='" . $row['CompNo'] . "'>جهاز رقم " . $row['CompNo'] . " (" . $row['Brand'] . ")</option>";
                                }
                            } else {
                                echo "<option value='' disabled>لا يوجد أجهزة مضافة بالنظام</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">وصف المشكلة (Issue Description)</label>
                        <textarea name="issue_desc" class="form-control" rows="3" placeholder="مثال: الشاشة لا تعمل، أو الجهاز بطيء جداً" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">حالة البلاغ (Status)</label>
                        <select name="status" class="form-select" required>
                            <option value="قيد المراجعة">قيد المراجعة (New)</option>
                            <option value="جاري الإصلاح">جاري الإصلاح (In Progress)</option>
                            <option value="تم الإصلاح">تم الإصلاح (Fixed)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">تاريخ التقرير</label>
                        <input type="date" name="report_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">تسجيل البلاغ</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>