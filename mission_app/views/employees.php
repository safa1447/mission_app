<div class="content-wrapper" style="padding: 1.5rem; direction: rtl;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-weight: 900; color: var(--text-main);">طاقم العمل</h1>
            <p style="color: var(--text-dim);">إدارة الموظفين والبيانات المهنية</p>
        </div>
        <button onclick="openModal('addEmployeeModal')" class="btn-premium" style="background: var(--accent); color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: bold; cursor: pointer;">
            <i class="fas fa-plus-circle" style="margin-left: 8px;"></i> إضافة موظف جديد
        </button>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem;">
        <?php foreach ($employees as $emp): ?>
        <div class="card" style="padding: 1.5rem; position: relative; transition: 0.3s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 1.5rem;">
                <div style="width: 55px; height: 55px; background: var(--bg-body); border-radius: 15px; display: grid; place-items: center; color: var(--accent); font-size: 1.2rem; border: 1px solid var(--border);">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <h3 style="color: var(--text-main); font-size: 1.1rem; margin: 0;"><?= htmlspecialchars($emp['full_name']) ?></h3>
                    <span style="font-size: 0.8rem; color: var(--accent); font-weight: bold;"><?= htmlspecialchars($emp['position']) ?></span>
                </div>
            </div>

            <div style="background: var(--bg-body); padding: 12px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <small style="color: var(--text-dim);">رقم التعريف الوطني:</small>
                    <small style="color: var(--text-main); font-weight: bold;"><?= $emp['nin'] ?></small>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <small style="color: var(--text-dim);">رقم الرخصة:</small>
                    <small style="color: var(--text-main); font-weight: bold;"><?= $emp['license_no'] ?? '---' ?></small>
                </div>
            </div>

            <div style="display: flex; gap: 8px;">
                <button class="btn-action" style="flex: 1; border: 1px solid var(--border); background: var(--bg-card); color: var(--text-main); padding: 8px; border-radius: 8px; cursor: pointer;"><i class="fas fa-edit"></i> تعديل</button>
                <button class="btn-action" style="background: #fee2e2; color: #ef4444; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>