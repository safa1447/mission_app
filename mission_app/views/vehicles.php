<?php
// 1. إعداد البيانات
$vehicles = $vehicles ?? [];
$today = date('Y-m-d');

// 2. حساب الإحصائيات
$total_vehicles = count($vehicles);
$services = array_unique(array_column($vehicles, 'department'));
$total_services = count($services);

// 3. نظام التنبيهات (المتطابق مع صفحة الموظفين)
$alert_msg = ""; $alert_class = ""; $alert_icon = "";
if (isset($_GET['success'])) {
    $alert_class = "success"; $alert_icon = "fa-check-circle";
    switch($_GET['success']) {
        case 'added': $alert_msg = "تم تسجيل المركبة في الحظيرة بنجاح!"; break;
        case 'updated': $alert_msg = "تم تحديث بيانات المركبة بنجاح!"; break;
        case 'deleted': $alert_msg = "تم حذف المركبة من النظام!"; $alert_class = "error"; break;
    }
}
?>

<?php if ($alert_msg): ?>
    <div id="alert-msg" class="alert-box <?= $alert_class ?>">
        <i class="fas <?= $alert_icon ?>"></i>
        <span><?= $alert_msg ?></span>
    </div>
<?php endif; ?>

<div class="content-wrapper" style="animation: fadeIn 0.5s ease-in-out; padding: 1.5rem;">
    
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem;">
        <div>
            <h1 style="font-size: 1.2rem; font-weight: 900; color: var(--text-main);">إدارة الحظيرة</h1>
            <p style="color: var(--text-dim);">تسيير أسطول المركبات والمصالح المستفيدة</p>
        </div>
        <button class="btn-primary" onclick="openModal('addVehicleModal')" style="padding: 12px 25px; border-radius: 16px; background: var(--accent); color: white; border: none; font-weight: 700; display: flex; align-items: center; gap: 10px; cursor: pointer;">
            <i class="fas fa-plus-circle"></i> <span>إضافة مركبة جديدة</span>
        </button>
    </div>

    <div class="stats-mini-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2.5rem;">
        <div class="glass-card-pro">
            <div class="card-content">
                <div class="icon-wrapper dark-gradient"><i class="fas fa-car-side"></i></div>
                <div class="stat-details">
                    <span class="stat-label">إجمالي الحظيرة</span>
                    <h2 class="stat-value"><?= $total_vehicles ?></h2>
                </div>
            </div>
            <div class="card-bg-icon"><i class="fas fa-car"></i></div>
        </div>
        <div class="glass-card-pro">
            <div class="card-content">
                <div class="icon-wrapper blue-gradient"><i class="fas fa-building"></i></div>
                <div class="stat-details">
                    <span class="stat-label">المصالح المستفيدة</span>
                    <h2 class="stat-value"><?= $total_services ?></h2>
                </div>
            </div>
            <div class="card-bg-icon"><i class="fas fa-sitemap"></i></div>
        </div>
    </div>

    <div class="main-card" style="background: var(--bg-card); border-radius: 30px; border: 1px solid var(--border); overflow: hidden; box-shadow: var(--shadow-sm);">
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse; text-align: right;">
                <thead>
                    <tr style="background: var(--bg-body); border-bottom: 1px solid var(--border);">
                        <th style="padding: 20px; color: var(--text-dim);">المركبة (الطراز)</th>
                        <th style="padding: 20px; color: var(--text-dim);">رقم التسجيل</th>
                        <th style="padding: 20px; color: var(--text-dim);">المصلحة</th>
                        <th style="padding: 20px; color: var(--text-dim);">الوقود</th>
                        <th style="padding: 20px; color: var(--text-dim); text-align: center;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vehicles)): ?>
                        <tr><td colspan="5" style="padding: 60px; text-align: center; opacity: 0.5;">لا توجد مركبات مسجلة حالياً</td></tr>
                    <?php else: foreach ($vehicles as $v): ?>
                        <tr class="mission-row" style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 15px 20px;">
                                <div style="font-weight: 800; color: var(--text-main);"><?= htmlspecialchars($v['model']) ?></div>
                                <div class="id-badge">SN: <?= $v['serial_number'] ?></div>
                            </td>
                            <td style="padding: 15px 20px;">
                                <div style="font-weight: 700; color: var(--accent);"><?= $v['plate_number'] ?></div>
                                <?php if($v['temporary_plate']): ?>
                                <small style="color: var(--text-dim);">مؤقت: <?= $v['temporary_plate'] ?></small>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 15px 20px;">
                                <span class="status-badge success" style="background: rgba(99, 102, 241, 0.1); color: var(--accent); border: none;">
                                    <?= htmlspecialchars($v['department']) ?>
                                </span>
                            </td>
                            <td style="padding: 15px 20px;"><?= $v['fuel_type'] ?></td>
                            <td style="padding: 15px 20px; text-align: center;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <button class="action-circle edit" onclick='openEditVehicleModal(<?= json_encode($v) ?>)'><i class="fas fa-pen"></i></button>
                                    <a href="index.php?action=delete_vehicle&id=<?= $v['id'] ?>" class="action-circle delete" style="color:#ef4444;" onclick="return confirm('هل أنت متأكد من الحذف؟')"><i class="fas fa-trash-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="addVehicleModal" class="modal-overlay">
    <div class="modal-content solid-card" style="max-width: 800px;">
        <h2 style="margin-bottom: 2rem; color: var(--text-main); font-weight: 900; border-bottom: 2px solid var(--border); padding-bottom: 10px;">تسجيل مركبة جديدة</h2>
        <form action="index.php?action=save_vehicle" method="POST" class="validation-form">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group-custom" style="grid-column: span 2;">
                    <label>نوع وطراز المركبة</label>
                    <select name="model" required>
                        <option value="">-- اختر الطراز --</option>
                        <option value="Mercedes">Mercedes (مرسيدس)</option>
                        <option value="Hyundai Accent">Hyundai Accent (هيونداي أكسنت)</option>
                        <option value="Peugeot">Peugeot (بيجو)</option>
                        <option value="Mini Bus">Mini Bus (حافلة صغيرة)</option>
                    </select>
                </div>
                <div class="form-group-custom"><label>الرقم التسلسلي (Serial Number)</label><input type="text" name="serial_number" required></div>
                <div class="form-group-custom"><label>رقم التسجيل (Plate Number)</label><input type="text" name="plate_number" required placeholder="00000-000-00"></div>
                <div class="form-group-custom"><label>الترقيم المؤقت (اختياري)</label><input type="text" name="temporary_plate"></div>
                <div class="form-group-custom">
                    <label>المصلحة المستفيدة</label>
                    <select name="department" required>
                        <option value="">-- اختر المصلحة --</option>
                        <option value="حظيرة الولاية">حظيرة الولاية</option>
                        <option value="التشريفات">التشريفات</option>
                        <option value="مديرية التربية">مديرية التربية</option>
                        <option value="مديرية التجارة">مديرية التجارة</option>
                        <option value="المجلس الشعبي الولائي">المجلس الشعبي الولائي</option>
                    </select>
                </div>
                <div class="form-group-custom">
                    <label>نوع الوقود</label>
                    <select name="fuel_type">
                        <option value="Gazole">مازوت (Gazole)</option>
                        <option value="Essence">بنزين (Essence)</option>
                    </select>
                </div>
                <div class="form-group-custom"><label>معدل الاستهلاك (لتر/100كم)</label><input type="number" step="0.01" name="consumption_rate" value="0.00"></div>
            </div>
            <div style="display: flex; gap: 15px; margin-top: 2.5rem;">
                <button type="submit" class="btn-save submit-btn" disabled style="background:#ccc; flex:2; border-radius:12px; color:white; border:none; font-weight:800; padding:15px; cursor:pointer;">تأكيد الحفظ</button>
                <button type="button" class="btn-cancel" onclick="closeModal('addVehicleModal')" style="flex:1; border:1px solid var(--border); border-radius:12px;">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<div id="addVehicleModal" class="modal-overlay">
    <div class="modal-content solid-card" style="max-width: 800px;">
        <h2 style="margin-bottom: 2rem; color: var(--text-main); font-weight: 900; border-bottom: 2px solid var(--border); padding-bottom: 10px;">تسجيل مركبة جديدة</h2>
        <form action="index.php?action=save_vehicle" method="POST" class="validation-form">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group-custom"><label>الماركة (مثلاً: مرسيدس)</label><input type="text" name="brand" required></div>
                <div class="form-group-custom"><label>الطراز (Model)</label><input type="text" name="model" required></div>
                
                <div class="form-group-custom"><label>الرقم التسلسلي في الطراز</label><input type="text" name="serial_number" class="numeric-input" required placeholder="أرقام فقط"></div>
                <div class="form-group-custom">
                    <label>المصلحة المستفيدة</label>
                    <select name="department" required>
                        <option value="">-- اختر المصلحة --</option>
                        <option>حظيرة الولاية</option>
                        <option>التشريفات</option>
                        <option>مديرية التربية</option>
                        <option>مديرية التجارة</option>
                        <option>المجلس الشعبي الولائي</option>
                    </select>
                </div>
                
                <div class="form-group-custom"><label>رقم التسجيل (اللوحة)</label><input type="text" name="plate_number" required placeholder="00000-000-00"></div>
                <div class="form-group-custom"><label>الترقيم المؤقت</label><input type="text" name="temporary_plate" placeholder="مثال: 00-00-123"></div>
                
                <div class="form-group-custom"><label>نوع الوقود</label>
                    <select name="fuel_type" required>
                        <option value="Essence">بنزين</option>
                        <option value="Gazole">مازوت</option>
                    </select>
                </div>
                <div class="form-group-custom"><label>معدل الاستهلاك (لتر/100كم)</label><input type="number" step="0.1" name="consumption_rate" required></div>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 2.5rem;">
                <button type="submit" class="btn-save submit-btn" disabled style="background:#ccc; flex:2; border-radius:12px; color:white; border:none; font-weight:800; padding:15px; cursor:pointer;">تأكيد الحفظ</button>
                <button type="button" class="btn-cancel" onclick="closeModal('addVehicleModal')" style="flex:1; border-radius:12px; border:1px solid var(--border); cursor:pointer;">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* التدرجات والستايلات الموحدة */
    .dark-gradient { background: linear-gradient(135deg, #1e293b, #0f172a); }
    .blue-gradient { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .glass-card-pro { position: relative; background: var(--bg-card); border: 1px solid var(--border); border-radius: 20px; padding: 1.2rem; overflow: hidden; display: flex; align-items: center; }
    .card-bg-icon { position: absolute; bottom: -10px; left: -10px; font-size: 4rem; opacity: 0.03; color: var(--text-main); transform: rotate(-15deg); }
    .icon-wrapper { width: 45px; height: 45px; border-radius: 14px; display: grid; place-items: center; color: white; margin-left: 10px; }
    .id-badge { background: rgba(99, 102, 241, 0.1); color: var(--accent); padding: 2px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: bold; margin-top: 5px; display: inline-block; }
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(8px); }
    .solid-card { background: var(--bg-card); border-radius: 24px; border: 2px solid var(--accent); padding: 2.5rem; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
    .form-group-custom label { display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-main); font-size: 0.9rem; }
    .form-group-custom input, .form-group-custom select { width: 100%; padding: 12px; border-radius: 12px; border: 2px solid var(--border); background: var(--bg-body); color: var(--text-main); }
    .action-circle { width: 36px; height: 36px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-card); display: grid; place-items: center; cursor: pointer; color: var(--text-main); }
   .alert-box { 
    position: fixed; top: -100px; left: 50%; transform: translateX(-50%); z-index: 10001; 
    padding: 16px 28px; border-radius: 16px; display: flex; align-items: center; gap: 14px; 
    font-weight: 700; min-width: 380px; box-shadow: 0 15px 35px rgba(0,0,0,0.12); 
    transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55); opacity: 0; background: #fff;
}
.alert-box.success { color: #10b981; border-right: 6px solid #10b981; }
.alert-box.error { color: #ef4444; border-right: 6px solid #ef4444; }
.alert-box.show { top: 30px; opacity: 1; }
</style>

<script>
// وظيفة التحقق وتفعيل زر الحفظ (نفس منطق الموظفين)
function initValidation() {
    document.querySelectorAll('.validation-form').forEach(form => {
        const inputs = form.querySelectorAll('input[required], select[required]');
        const numericInputs = form.querySelectorAll('.numeric-input');
        const submitBtn = form.querySelector('.submit-btn');

        const validate = () => {
            let allFilled = true;
            inputs.forEach(input => { if (!input.value.trim()) allFilled = false; });
            
            numericInputs.forEach(input => {
                input.value = input.value.replace(/\D/g, ''); 
                if (input.value.length === 0) allFilled = false;
            });

            if (submitBtn) {
                submitBtn.disabled = !allFilled;
                submitBtn.style.background = allFilled ? "var(--accent)" : "#ccc";
            }
        };
        form.querySelectorAll('input, select').forEach(el => el.addEventListener('input', validate));
    });
}

function openModal(id) {
    const modal = document.getElementById(id);
    const form = modal.querySelector('form');
    if (form) form.reset();
    modal.style.display = 'flex';
}

function closeModal(id) { document.getElementById(id).style.display = 'none'; }

document.addEventListener('DOMContentLoaded', () => {
    initValidation();
    const alert = document.getElementById('alert-msg');
    if (alert) setTimeout(() => { 
        alert.style.opacity = '0'; alert.style.top = '-20px';
        alert.style.transition = '0.5s ease'; setTimeout(() => alert.remove(), 500); 
    }, 4000);
});

window.onclick = function(event) { if (event.target.classList.contains('modal-overlay')) closeModal(event.target.id); }
</script>