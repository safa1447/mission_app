<?php
// تأكد أن الجلسة بدأت بالفعل في ملف index.php
$current_action = $_GET['action'] ?? 'dashboard';

// حماية المتغيرات من قيم الـ NULL
$full_name = $_SESSION['full_name'] ?? 'المستخدم';
$user_role = $_SESSION['user_role'] ?? 'user'; 
?>

<aside class="floating-sidebar">
    <div class="brand-section">
        <div class="brand-logo">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="currentColor"/>
                <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="brand-info">
            <span class="app-name">مهمتي<span class="pro-badge">PRO</span></span>
            <span class="app-desc">المنيعة • الإدارة</span>
        </div>
    </div>

    <nav class="nav-container">
        <div class="nav-label">الرئيسية</div>
        <a href="index.php?action=dashboard" class="nav-btn <?= $current_action == 'dashboard' ? 'active' : '' ?>">
            <span class="icon-wrap"><i class="fa-solid fa-house-chimney-window"></i></span>
            <span class="label">لوحة التحكم</span>
        </a>

        <div class="nav-label">العمليات الميدانية</div>
        <a href="index.php?action=missions" class="nav-btn <?= $current_action == 'missions' ? 'active' : '' ?>">
            <span class="icon-wrap"><i class="fa-solid fa-route"></i></span>
            <span class="label">قائمة المهام</span>
        </a>
        
        <a href="index.php?action=vehicles" class="nav-btn <?= $current_action == 'vehicles' ? 'active' : '' ?>">
            <span class="icon-wrap"><i class="fa-solid fa-car-side"></i></span>
            <span class="label"> المركبات</span>
        </a>
        <a href="index.php?action=fuel_cards" class="nav-btn <?= $current_action == 'fuel_cards' ? 'active' : '' ?>">
            <span class="icon-wrap"><i class="fa-solid fa-gas-pump"></i></span>
            <span class="label">بطاقات الوقود</span>
        </a>

        <?php if ($user_role === 'admin'): ?>
            <div class="nav-label">الإدارة والعتاد</div>
            <a href="index.php?action=garage" class="nav-btn <?= $current_action == 'garage' ? 'active' : '' ?>">
                <span class="icon-wrap"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                <span class="label">عتاد الحظيرة</span>
            </a>
            <a href="index.php?action=employees" class="nav-btn <?= $current_action == 'employees' ? 'active' : '' ?>">
                <span class="icon-wrap"><i class="fa-solid fa-users-gear"></i></span>
                <span class="label">الموظفين</span>
            </a>
            <a href="index.php?action=users" class="nav-btn <?= $current_action == 'users' ? 'active' : '' ?>">
                <span class="icon-wrap"><i class="fa-solid fa-user-shield"></i></span>
                <span class="label"> المستخدمين</span>
            </a>
            <a href="index.php?action=settings" class="nav-btn <?= $current_action == 'settings' ? 'active' : '' ?>">
                <span class="icon-wrap"><i class="fa-solid fa-gears"></i></span>
                <span class="label">تخصيص النظام</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="user-anchor">
        <div class="user-card-inner">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($full_name) ?>&background=6366f1&color=fff&bold=true" class="u-avatar" alt="Avatar">
            <div class="u-info">
                <span class="u-name"><?= htmlspecialchars($full_name) ?></span>
                <span class="u-role"><?= $user_role === 'admin' ? 'المدير العام' : 'موظف' ?></span>
            </div>
            <a href="index.php?action=logout" class="logout-link" title="تسجيل الخروج">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>

<style>
/* تم الإبقاء على تصميمك الأصلي مع تحسينات التمرير للجوال */
.floating-sidebar {
    position: fixed;
    right: 20px;
    top: 20px;
    bottom: 20px;
    width: 280px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 30px;
    padding: 2rem 1.2rem;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

/* إضافة تمرير داخلي إذا زادت العناصر */
.nav-container {
    overflow-y: auto;
    flex-grow: 1;
    padding-right: 5px;
}

/* إخفاء شريط التمرير الافتراضي وتجميله */
.nav-container::-webkit-scrollbar { width: 4px; }
.nav-container::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

.brand-section { display: flex; align-items: center; gap: 15px; margin-bottom: 2.5rem; padding: 0 10px; flex-shrink: 0; }
.brand-logo { width: 45px; height: 45px; color: var(--accent); }
.app-name { display: block; font-size: 1.4rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.5px; }
.pro-badge { font-size: 0.6rem; background: var(--accent); color: white; padding: 2px 6px; border-radius: 6px; margin-right: 5px; vertical-align: middle; }
.app-desc { font-size: 0.7rem; color: var(--text-dim); font-weight: 600; }

.nav-label { font-size: 0.65rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase; margin: 1.5rem 1rem 0.5rem; letter-spacing: 1.2px; }
.nav-btn {
    display: flex; align-items: center; gap: 15px; padding: 12px 15px;
    text-decoration: none; color: var(--text-dim); border-radius: 20px;
    font-weight: 600; margin-bottom: 5px; transition: 0.3s;
}
.icon-wrap { width: 35px; height: 35px; display: grid; place-items: center; border-radius: 12px; background: rgba(0,0,0,0.03); transition: 0.3s; }
.nav-btn:hover { background: rgba(99, 102, 241, 0.05); color: var(--accent); transform: scale(1.02); }
.nav-btn.active { background: var(--accent); color: white; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); }
.nav-btn.active .icon-wrap { background: rgba(255,255,255,0.2); color: white; }

.user-anchor { margin-top: auto; padding-top: 15px; flex-shrink: 0; }
.user-card-inner {
    background: var(--bg-body); border: 1px solid var(--border);
    padding: 10px; border-radius: 22px; display: flex; align-items: center; gap: 10px;
}
.u-avatar { width: 40px; height: 40px; border-radius: 12px; }
.u-name { display: block; font-size: 0.8rem; font-weight: 800; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 120px; }
.u-role { font-size: 0.65rem; color: var(--accent); font-weight: 600; }
.logout-link { margin-right: auto; color: #ef4444; padding: 8px; font-size: 1.1rem; transition: 0.2s; }
.logout-link:hover { transform: scale(1.1); }

/* التعامل مع وضع الهاتف */
@media (max-width: 1024px) {
    .floating-sidebar {
        right: -320px; /* مخفي افتراضياً */
        top: 0;
        bottom: 0;
        height: 100vh;
        width: 300px;
        border-radius: 0;
        margin: 0;
        position: fixed;
        overflow-y: auto;
        z-index: 2000;
    }
    .floating-sidebar.open {
        right: 0;
    }
}
</style>