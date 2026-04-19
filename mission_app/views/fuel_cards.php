<?php
$fuel_cards = $fuel_cards ?? [];
$today = date('Y-m-d');
$today_time = strtotime($today);
$one_month_limit = strtotime("+30 days");

$total_cards = count($fuel_cards);
$total_balance = array_sum(array_column($fuel_cards, 'balance'));
$total_charged = array_sum(array_column($fuel_cards, 'total_charged'));
$total_consumed = max(0, $total_charged - $total_balance);

$warning_count = array_reduce($fuel_cards, function($c, $card) use ($one_month_limit) {
    return $c + (strtotime($card['expiry_date']) <= $one_month_limit ? 1 : 0);
}, 0);

$alert_msg = ""; $alert_class = ""; $alert_icon = "";
if (isset($_GET['success'])) {
    $alert_class = "success"; $alert_icon = "fa-check-circle";
    switch($_GET['success']) {
        case 'added': $alert_msg = "تمت إضافة البطاقة بنجاح!"; break;
        case 'updated': $alert_msg = "تم تحديث بيانات البطاقة!"; break;
        case 'refilled': $alert_msg = "تم شحن الرصيد بنجاح!"; break;
        case 'deleted': $alert_msg = "تم حذف البطاقة بنجاح!"; $alert_class = "error"; $alert_icon = "fa-trash-alt"; break;
    }
} elseif (isset($_GET['error']) && $_GET['error'] == 'duplicate') {
    $alert_class = "error"; $alert_icon = "fa-exclamation-triangle";
    $alert_msg = "خطأ: الرقم التسلسلي أو رقم البطاقة موجود مسبقاً!";
}
?>

<?php if ($alert_msg): ?>
    <div id="alert-msg" class="alert-box <?= $alert_class ?>">
        <i class="fas <?= $alert_icon ?>"></i>
        <span><?= $alert_msg ?></span>
    </div>
<?php endif; ?>

<div class="content-wrapper" style="padding: 1.5rem;">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem;">
        <div>
            <h1 style="font-size: 1.2rem; font-weight: 900; color: var(--text-main);">تسيير بطاقات الوقود</h1>
            <p style="color: var(--text-dim);">إدارة أرصدة المسؤولين وتتبع الاستهلاك الدوري</p>
        </div>
        <button class="btn-primary" onclick="openModal('addCardModal')" style="padding: 12px 25px; border-radius: 16px; background: var(--accent); color: white; border: none; font-weight: 700; cursor: pointer;">
            <i class="fas fa-plus-circle"></i> إضافة بطاقة
        </button>
    </div>

    <div class="stats-mini-grid" style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 1rem; margin-bottom: 2.5rem;">
        <div class="glass-card-pro"><div class="card-content"><div class="icon-wrapper dark-gradient"><i class="fas fa-credit-card"></i></div><div class="stat-details"><span class="stat-label">الإجمالي</span><h2 class="stat-value"><?= $total_cards ?></h2></div></div><div class="card-bg-icon"><i class="fas fa-credit-card"></i></div></div>
        <div class="glass-card-pro"><div class="card-content"><div class="icon-wrapper green-gradient"><i class="fas fa-wallet"></i></div><div class="stat-details"><span class="stat-label">المتاح</span><h2 class="stat-value"><?= number_format($total_balance, 0) ?></h2></div></div><div class="card-bg-icon"><i class="fas fa-wallet"></i></div></div>
        <div class="glass-card-pro"><div class="card-content"><div class="icon-wrapper orange-gradient"><i class="fas fa-gas-pump"></i></div><div class="stat-details"><span class="stat-label">المشحون</span><h2 class="stat-value"><?= number_format($total_charged, 0) ?></h2></div></div><div class="card-bg-icon"><i class="fas fa-gas-pump"></i></div></div>
        <div class="glass-card-pro"><div class="card-content"><div class="icon-wrapper pink-gradient"><i class="fas fa-burn"></i></div><div class="stat-details"><span class="stat-label">المستهلك</span><h2 class="stat-value"><?= number_format($total_consumed, 0) ?></h2></div></div><div class="card-bg-icon"><i class="fas fa-burn"></i></div></div>
        <div class="glass-card-pro"><div class="card-content"><div class="icon-wrapper purple-gradient"><i class="fas fa-calendar-times"></i></div><div class="stat-details"><span class="stat-label">تنبيهات</span><h2 class="stat-value"><?= $warning_count ?></h2></div></div><div class="card-bg-icon"><i class="fas fa-calendar-times"></i></div></div>
    </div>

    <div class="main-card" style="background: var(--bg-card); border-radius: 30px; border: 1px solid var(--border); overflow: hidden; box-shadow: var(--shadow-sm);">
        <table style="width: 100%; border-collapse: collapse; text-align: right;">
            <thead>
                <tr style="background: var(--bg-body); border-bottom: 1px solid var(--border);">
                    <th style="padding: 20px; color: var(--text-dim);">المسؤول / SN</th>
                    <th style="padding: 20px; color: var(--text-dim);">رقم البطاقة</th>
                    <th style="padding: 20px; color: var(--text-dim);">الرصيد المتاح</th>
                    <th style="padding: 20px; color: var(--text-dim);">الحالة</th>
                    <th style="padding: 20px; color: var(--text-dim); text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fuel_cards as $card): 
                    $exp_time = strtotime($card['expiry_date']);
                    $st_class = ($exp_time < $today_time) ? "error" : (($exp_time <= $one_month_limit) ? "warning" : "success");
                ?>
                <tr class="mission-row" style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 15px 20px;">
                        <div style="font-weight: 800;"><?= htmlspecialchars($card['holder_name']) ?></div>
                        <div class="id-badge">SN: <?= $card['serial_number'] ?></div>
                    </td>
                    <td style="padding: 15px 20px; font-weight: bold; color: var(--accent);"><?= $card['card_number'] ?></td>
                    <td style="padding: 15px 20px; color: #10b981; font-weight: 900;"><?= number_format($card['balance'], 2) ?> دج</td>
                    <td style="padding: 15px 20px;"><span class="status-badge <?= $st_class ?>">● <?= ($st_class == 'error') ? 'منتهية' : (($st_class == 'warning') ? 'قريباً' : 'نشطة') ?></span></td>
                    <td style="padding: 15px 20px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <button class="action-circle" style="color: #10b981;" onclick="openRefillModal(<?= $card['id'] ?>, '<?= $card['holder_name'] ?>')"><i class="fas fa-plus-circle"></i></button>
                            <a href="index.php?action=delete_fuel_card&id=<?= $card['id'] ?>" class="action-circle" style="color:#ef4444;" onclick="return confirm('حذف؟')"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addCardModal" class="modal-overlay">
    <div class="modal-content solid-card" style="max-width: 700px;">
        <h2 style="margin-bottom: 2rem; color: var(--text-main); font-weight: 900; border-bottom: 2px solid var(--border); padding-bottom: 10px;">تسجيل بطاقة جديدة</h2>
        <form action="index.php?action=save_fuel_card" method="POST" class="validation-form">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <div class="form-group-custom" style="grid-column: span 2;">
                    <label>المسؤول (المنصب)</label>
                    <select name="holder_name" required>
                        <option value="">-- اختر المسؤول --</option>
                        <option>السيد الوالي</option><option>السيد الأمين العام</option><option>مدير الإدارة المحلية</option><option>رئيس الحظيرة</option>
                    </select>
                </div>
                <div class="form-group-custom"><label>رقم البطاقة (الترتيب: 1، 2...)</label><input type="text" name="card_number" class="numeric-only" required placeholder="مثال: 5"></div>
                <div class="form-group-custom">
                    <label>الرقم التسلسلي (14 رقم بالضبط)</label>
                    <input type="text" name="serial_number" class="sn-input" required maxlength="14" placeholder="00000000000000">
                </div>
                <div class="form-group-custom"><label>الرصيد الابتدائي (دج)</label><input type="number" step="0.01" name="balance" value="0.00" required></div>
                <div class="form-group-custom"><label>تاريخ انتهاء الصلاحية</label><input type="date" name="expiry_date" required></div>
            </div>
            <div style="display: flex; gap: 15px; margin-top: 2.5rem;">
                <button type="submit" class="btn-save submit-btn" disabled style="background:#ccc; flex:2; border-radius:12px; color:white; border:none; font-weight:800; padding:15px; cursor:pointer;">حفظ البطاقة</button>
                <button type="button" class="btn-cancel" onclick="closeModal('addCardModal')" style="flex:1; padding:15px; border-radius:12px; border:1px solid var(--border);">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<div id="refillModal" class="modal-overlay">
    <div class="modal-content solid-card" style="max-width: 600px;">
        <h2 style="margin-bottom: 2rem; color: var(--text-main); font-weight: 900; border-bottom: 2px solid var(--border); padding-bottom: 10px;">شحن رصيد وقود</h2>
        <p style="margin-bottom: 1.5rem; color: var(--accent); font-weight: 800;">المسؤول: <span id="refill_holder_name"></span></p>
        <form action="index.php?action=save_refill" method="POST" class="validation-form">
            <input type="hidden" name="card_id" id="refill_card_id">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group-custom"><label>مبلغ الشحن (دج)</label><input type="number" step="0.01" name="amount" required placeholder="0.00"></div>
                <div class="form-group-custom"><label>تاريخ العملية</label><input type="date" name="refill_date" value="<?= $today ?>" required></div>
            </div>
            <div style="display: flex; gap: 15px; margin-top: 2.5rem;">
                <button type="submit" class="btn-save submit-btn" disabled style="background:#ccc; flex:2; color:white; border-radius:12px; border:none; font-weight:800; padding:15px; cursor:pointer;">تأكيد الشحن</button>
                <button type="button" class="btn-cancel" onclick="closeModal('refillModal')" style="flex:1; border-radius:12px; border:1px solid var(--border); cursor:pointer;">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* صندوق التنبيهات الاحترافي */
.alert-box { 
    position: fixed; top: -100px; left: 50%; transform: translateX(-50%); z-index: 10001; 
    padding: 16px 28px; border-radius: 16px; display: flex; align-items: center; gap: 14px; 
    font-weight: 700; min-width: 380px; box-shadow: 0 15px 35px rgba(0,0,0,0.12); 
    transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55); opacity: 0; background: #fff;
}
.alert-box.success { color: #10b981; border-right: 6px solid #10b981; }
.alert-box.error { color: #ef4444; border-right: 6px solid #ef4444; }
.alert-box.show { top: 30px; opacity: 1; }

    /* التنسيقات المشتركة */
    .dark-gradient { background: linear-gradient(135deg, #1e293b, #0f172a); }
    .green-gradient { background: linear-gradient(135deg, #10b981, #059669); }
    .orange-gradient { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .pink-gradient { background: linear-gradient(135deg, #ec4899, #be185d); }
    .purple-gradient { background: linear-gradient(135deg, #a855f7, #7e22ce); }
    .glass-card-pro { position: relative; background: var(--bg-card); border: 1px solid var(--border); border-radius: 20px; padding: 1.2rem; overflow: hidden; display: flex; align-items: center; }
    .card-bg-icon { position: absolute; bottom: -10px; left: -10px; font-size: 3.5rem; opacity: 0.03; color: var(--text-main); transform: rotate(-15deg); pointer-events: none; }
    .status-badge { padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 0.75rem; display: flex; align-items: center; gap: 5px; }
    .status-badge.success { color: #10b981; background: rgba(16, 185, 129, 0.1); }
    .status-badge.error { color: #ef4444; background: rgba(239, 68, 68, 0.1); }
    .status-badge.warning { color: #f59e0b; background: rgba(245, 158, 11, 0.1); animation: blink 2s infinite; }
    @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(8px); }
    .solid-card { background: var(--bg-card); border-radius: 20px; border: 2px solid var(--accent); padding: 2.5rem; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
    .form-group-custom label { display: block; color: var(--text-main); margin-bottom: 8px; font-weight: 700; }
    .form-group-custom input, .form-group-custom select { width: 100%; padding: 12px; border-radius: 12px; border: 2px solid var(--border); background: var(--bg-body); color: var(--text-main); }
    .id-badge { background: rgba(99, 102, 241, 0.1); color: var(--accent); padding: 4px 12px; border-radius: 8px; font-family: monospace; font-weight: 700; font-size: 0.75rem; }
    .action-circle { width: 36px; height: 36px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-card); display: grid; place-items: center; cursor: pointer; color: var(--text-main); }
</style>

<script>
// التحقق اللحظي وتفعيل الزر
function initValidation() {
    document.querySelectorAll('.validation-form').forEach(form => {
        const inputs = form.querySelectorAll('input[required], select[required]');
        const submitBtn = form.querySelector('.submit-btn');
        const snInput = form.querySelector('.sn-input');
        const numInputs = form.querySelectorAll('.numeric-only');

        const validate = () => {
            let allFilled = true;
            inputs.forEach(input => { if (!input.value.trim()) allFilled = false; });

            if (snInput) {
                snInput.value = snInput.value.replace(/\D/g, '').substring(0, 14);
                if (snInput.value.length !== 14) allFilled = false;
            }
            numInputs.forEach(i => { i.value = i.value.replace(/\D/g, ''); });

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
    if (form) {
        form.reset(); 
        const submitBtn = form.querySelector('.submit-btn');
        if (submitBtn) { submitBtn.disabled = true; submitBtn.style.background = "#ccc"; }
    }
    modal.style.display = 'flex';
}

function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function openRefillModal(id, name) {
    const modal = document.getElementById('refillModal');
    modal.querySelector('form').reset();
    document.getElementById('refill_card_id').value = id;
    document.getElementById('refill_holder_name').innerText = name;
    modal.style.display = 'flex';
}

document.addEventListener('DOMContentLoaded', () => {
    initValidation();
    const alert = document.getElementById('alert-msg');
    if (alert) {
        setTimeout(() => alert.classList.add('show'), 100);
        setTimeout(() => { 
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 600); 
        }, 4000);
    }
});
window.onclick = function(event) { if (event.target.classList.contains('modal-overlay')) closeModal(event.target.id); }
</script>