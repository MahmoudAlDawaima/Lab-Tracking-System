<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-desktop me-2"></i> قائمة الأجهزة</h4>
            </div>
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الجهاز</th>
                                <th>الشركة المصنعة</th>
                                <th>المواصفات</th>
                                <th>المختبر (الموقع)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // استخدام JOIN لجلب اسم المختبر من جدول labs بدل ما نعرض بس رقمه
                            $sql = "SELECT computers.CompNo, computers.Brand, computers.Specs, labs.LabName 
                                    FROM computers 
                                    LEFT JOIN labs ON computers.LabNo = labs.LabNo";
                                    
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-primary'>" . $row['CompNo'] . "</td>";
                                    echo "<td>" . $row['Brand'] . "</td>";
                                    echo "<td>" . $row['Specs'] . "</td>";
                                    
                                    // إذا المختبر انحذف وكان الربط SET NULL، بنطبع "غير محدد"
                                    $lab_name = $row['LabName'] ? $row['LabName'] : "<span class='text-danger'>غير محدد</span>";
                                    echo "<td>" . $lab_name . "</td>";
                                    
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-danger fw-bold py-4'>لا يوجد أجهزة مضافة حتى الآن.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>