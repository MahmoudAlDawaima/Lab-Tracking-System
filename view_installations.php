<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-download me-2"></i> سجل التنزيلات</h4>
            </div>
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>الرقم التسلسلي</th>
                                <th>الجهاز (رقم - نوع)</th>
                                <th>البرنامج المُثبت</th>
                                <th>تاريخ التنزيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // استعلام لربط 3 جداول ببعض عشان نجيب الأسماء الحقيقية بدل الأرقام
                            $sql = "SELECT installations.Serial, installations.InstallDate, 
                                           computers.CompNo, computers.Brand, 
                                           software.SoftName 
                                    FROM installations
                                    LEFT JOIN computers ON installations.CompNo = computers.CompNo
                                    LEFT JOIN software ON installations.SoftNo = software.SoftNo
                                    ORDER BY installations.Serial DESC"; // ترتيب تنازلي عشان الأحدث يبين فوق
                                    
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-primary'>" . $row['Serial'] . "</td>";
                                    
                                    // فحص إذا الجهاز موجود أو انحذف
                                    $comp_info = $row['CompNo'] ? "جهاز " . $row['CompNo'] . " (" . $row['Brand'] . ")" : "<span class='text-danger'>جهاز محذوف</span>";
                                    echo "<td>" . $comp_info . "</td>";
                                    
                                    // فحص إذا البرنامج موجود أو انحذف
                                    $soft_info = $row['SoftName'] ? $row['SoftName'] : "<span class='text-danger'>برنامج محذوف</span>";
                                    echo "<td>" . $soft_info . "</td>";
                                    
                                    echo "<td>" . date('Y-m-d', strtotime($row['InstallDate'])) . "</td>";
                                    
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-danger fw-bold py-4'>لا يوجد أي سجل تنزيلات حتى الآن.</td></tr>";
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