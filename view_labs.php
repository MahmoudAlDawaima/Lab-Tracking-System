<?php
// الاتصال بقاعدة البيانات واستدعاء الترويسة
require_once 'config.php';
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header text-white" style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));">
                <h4 class="mb-0"><i class="fa-solid fa-list me-2"></i> قائمة المختبرات</h4>
            </div>
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>رقم المختبر</th>
                                <th>اسم المختبر</th>
                                <th>السعة (عدد الأجهزة)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // جملة الاستعلام لجلب كل البيانات من جدول المختبرات
                            $sql = "SELECT * FROM labs";
                            $result = $conn->query($sql);

                            // فحص إذا في بيانات راجعة من الداتا بيس
                            if ($result->num_rows > 0) {
                                // طباعة البيانات سطر بسطر جوا الجدول
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-primary'>" . $row['LabNo'] . "</td>";
                                    echo "<td>" . $row['LabName'] . "</td>";
                                    echo "<td>" . $row['Capacity'] . " جهاز</td>";
                                    echo "</tr>";
                                }
                            } else {
                                // إذا الجدول فاضي
                                echo "<tr><td colspan='3' class='text-danger fw-bold py-4'>لا يوجد مختبرات مضافة حتى الآن.</td></tr>";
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
// استدعاء الفوتر لتسكير الصفحة
include 'footer.php';
?>