<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-list-check me-2"></i> سجل بلاغات الصيانة</h4>
            </div>
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>رقم التذكرة</th>
                                <th>الجهاز المعطل</th>
                                <th>وصف المشكلة</th>
                                <th>تاريخ البلاغ</th>
                                <th>حالة البلاغ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // دمج جدول الصيانة مع جدول الأجهزة لجلب اسم الجهاز بدل رقمه فقط
                            $sql = "SELECT maintenance.TicketNo, maintenance.IssueDesc, maintenance.Status, maintenance.ReportDate, 
                                           computers.CompNo, computers.Brand 
                                    FROM maintenance 
                                    LEFT JOIN computers ON maintenance.CompNo = computers.CompNo
                                    ORDER BY maintenance.TicketNo DESC";
                                    
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-primary'>#" . $row['TicketNo'] . "</td>";
                                    
                                    // التأكد إذا الجهاز لسا موجود أو انحذف
                                    $comp_info = $row['CompNo'] ? "جهاز " . $row['CompNo'] . " (" . $row['Brand'] . ")" : "<span class='text-danger'>جهاز محذوف</span>";
                                    echo "<td>" . $comp_info . "</td>";
                                    
                                    echo "<td>" . $row['IssueDesc'] . "</td>";
                                    echo "<td>" . date('Y-m-d', strtotime($row['ReportDate'])) . "</td>";
                                    
                                    // تلوين الحالة (Status) حسب نوعها
                                    $badge_class = "bg-secondary";
                                    if(strpos($row['Status'], 'قيد المراجعة') !== false) $badge_class = "bg-danger";
                                    if(strpos($row['Status'], 'جاري الإصلاح') !== false) $badge_class = "bg-warning text-dark";
                                    if(strpos($row['Status'], 'تم الإصلاح') !== false) $badge_class = "bg-success";
                                    
                                    echo "<td><span class='badge $badge_class fs-6'>" . $row['Status'] . "</span></td>";
                                    
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-danger fw-bold py-4'>لا يوجد بلاغات صيانة حتى الآن.</td></tr>";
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