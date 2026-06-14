<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-list-ul me-2"></i> قائمة البرمجيات</h4>
            </div>
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>رقم البرنامج</th>
                                <th>اسم البرنامج</th>
                                <th>نوع الرخصة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM software";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-primary'>" . $row['SoftNo'] . "</td>";
                                    echo "<td>" . $row['SoftName'] . "</td>";
                                    
                                    // تنسيق نوع الرخصة بلون مختلف حسب نوعها (لمسة جمالية للبوتستراب)
                                    $badge_class = "bg-secondary";
                                    if(strpos($row['LicenseType'], 'مفتوح') !== false) $badge_class = "bg-success";
                                    if(strpos($row['LicenseType'], 'مجاني') !== false) $badge_class = "bg-info text-dark";
                                    if(strpos($row['LicenseType'], 'تجاري') !== false) $badge_class = "bg-warning text-dark";
                                    if(strpos($row['LicenseType'], 'تعليمي') !== false) $badge_class = "bg-primary";
                                    
                                    echo "<td><span class='badge $badge_class fs-6'>" . $row['LicenseType'] . "</span></td>";
                                    
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-danger fw-bold py-4'>لا يوجد برمجيات مضافة حتى الآن.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>