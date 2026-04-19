<nav style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; direction: rtl;">
    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 8px 16px; display: flex; align-items: center; gap: 10px; width: 300px;">
        <i class="fas fa-search" style="color: var(--text-dim);"></i>
        <input type="text" placeholder="بحث سريع..." style="background: none; border: none; outline: none; color: var(--text-main); font-size: 0.85rem; font-family: inherit; width: 100%;">
    </div>

    <div style="display: flex; align-items: center; gap: 20px;">
        <button id="theme-btn" class="btn-action" style="width: 42px; height: 42px; border-radius: 12px; cursor: pointer; display: grid; place-items: center;">
            <i id="theme-icon" class="fas fa-moon"></i>
        </button>
        
        <div style="height: 30px; width: 1px; background: var(--border);"></div>
        
        <div style="text-align: right;"> <span style="display: block; font-weight: 700; font-size: 0.9rem; color: var(--text-main);"><?= $full_name ?></span>
            <span style="font-size: 0.75rem; color: var(--accent); font-weight: bold; text-transform: uppercase;">
                <?= $user_role === 'admin' ? 'مدير النظام' : 'موظف' ?>
            </span>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const themeBtn = document.getElementById('theme-btn');
    const themeIcon = document.getElementById('theme-icon');
    const body = document.body;

    // دالة لتحديث الأيقونة بناءً على الوضع الحالي
    const updateIcon = () => {
        if (body.classList.contains('light-theme')) {
            themeIcon.classList.replace('fa-moon', 'fa-sun');
        } else {
            themeIcon.classList.replace('fa-sun', 'fa-moon');
        }
    };

    // التحقق من الإعداد المحفوظ عند تحميل الصفحة
    if (localStorage.getItem('theme') === 'light') {
        body.classList.add('light-theme');
        updateIcon();
    }

    // منطق الضغط على الزر
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            body.classList.toggle('light-theme');
            const isLight = body.classList.contains('light-theme');
            
            // حفظ التفضيل
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            
            // تحديث الأيقونة
            updateIcon();
        });
    }
});
</script>