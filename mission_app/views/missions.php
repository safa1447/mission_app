<div class="content-wrapper" style="animation: fadeIn 0.5s ease-in-out; padding: 1.5rem;">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem;">
        <div>
            <h1 style="font-size: 2.2rem; font-weight: 900; letter-spacing: -1px; margin-bottom: 5px;">إدارة المأموريات</h1>
            <p style="color: var(--text-dim); font-size: 1rem;">سجل كامل لتحركات وأوامر مهمات الموظفين</p>
        </div>
        <button class="btn-primary" onclick="openModal('addMissionModal')" style="padding: 12px 25px; border-radius: 16px; background: var(--accent); color: white; border: none; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); cursor: pointer; transition: 0.3s;">
            <i class="fas fa-plus-circle"></i>
            <span>إصدار أمر مهمة</span>
        </button>
    </div>

    <div class="stats-mini-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div class="glass-card">
            <div class="icon-box" style="background: rgba(99, 102, 241, 0.1); color: var(--accent);">
                <i class="fas fa-route"></i>
            </div>
            <div>
                <span class="stat-label">إجمالي المهام</span>
                <div class="stat-value"><?= is_array($missions) ? count($missions) : 0 ?></div>
            </div>
        </div>
        
        <?php if ($user_role === 'admin'): ?>
        <div class="glass-card">
            <div class="icon-box" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <i class="fas fa-gas-pump"></i>
            </div>
            <div>
                <span class="stat-label">إجمالي الاستهلاك</span>
                <div class="stat-value">
                    <?php 
                        $total_liters = array_sum(array_column($missions, 'liters_consumed'));
                        echo number_format($total_liters, 1);
                    ?> <small style="font-size: 0.8rem;">لتر</small>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="main-card-container" style="background: var(--bg-card); border-radius: 30px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="premium-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: rgba(0,0,0,0.01);">
                        <th style="padding: 1.5rem; text-align: right; font-weight: 700; color: var(--text-dim); font-size: 0.85rem;">رقم الأمر</th>
                        <th style="text-align: right; font-weight: 700; color: var(--text-dim); font-size: 0.85rem;">الموظف المكلف</th>
                        <th style="text-align: right; font-weight: 700; color: var(--text-dim); font-size: 0.85rem;">الوجهة والمكان</th>
                        <th style="text-align: right; font-weight: 700; color: var(--text-dim); font-size: 0.85rem;">تاريخ الانطلاق</th>
                        <?php if ($user_role === 'admin'): ?>
                            <th style="text-align: right; font-weight: 700; color: var(--text-dim); font-size: 0.85rem;">المصاريف (DZD)</th>
                        <?php endif; ?>
                        <th style="text-align: center; font-weight: 700; color: var(--text-dim); font-size: 0.85rem;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($missions)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 5rem;">
                                <img src="assets/img/empty-box.png" style="width: 120px; opacity: 0.2; filter: grayscale(1);" alt="No data">
                                <p style="color: var(--text-dim); margin-top: 1rem; font-weight: 500;">لا توجد مأموريات مسجلة في النظام حالياً</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($missions as $m): ?>
                            <tr class="mission-row">
                                <td style="padding: 1.5rem;">
                                    <span class="id-badge">#<?= htmlspecialchars($m['order_num'] ?? $m['id']) ?></span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($m['full_name']) ?>&background=6366f1&color=fff&rounded=true" style="width: 38px; height: 38px;">
                                        <div style="display: flex; flex-direction: column;">
                                            <span style="font-weight: 700; color: var(--text-main);"><?= htmlspecialchars($m['full_name']) ?></span>
                                            <span style="font-size: 0.75rem; color: var(--text-dim);">موظف معتمد</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--accent);"></div>
                                        <span style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($m['city_name'] ?? $m['destination'] ?? 'غير محدد') ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size: 0.9rem; color: var(--text-dim); background: var(--bg-body); padding: 5px 12px; border-radius: 10px; border: 1px solid var(--border);">
                                        <i class="far fa-calendar-alt" style="margin-left: 5px;"></i>
                                        <?= date('d M, Y', strtotime($m['created_at'] ?? 'now')) ?>
                                    </span>
                                </td>
                                <?php if ($user_role === 'admin'): ?>
                                    <td>
                                        <span style="font-weight: 800; color: #10b981; font-size: 1rem;">
                                            <?= number_format($m['total_cost'] ?? 0, 2) ?>
                                        </span>
                                    </td>
                                <?php endif; ?>
                                <td style="text-align: center;">
                                    <div style="display: flex; justify-content: center; gap: 8px;">
                                        <button class="action-circle print" title="طباعة">
                                            <i class="fas fa-print"></i>
                                        </button>
                                        <?php if ($user_role === 'admin'): ?>
                                            <button class="action-circle edit" title="تعديل">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button class="action-circle delete" title="حذف">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* المتغيرات والتأثيرات */
    .glass-card {
        background: var(--bg-card);
        padding: 1.5rem;
        border-radius: 24px;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: 0.3s;
    }
    .glass-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: grid;
        place-items: center;
        font-size: 1.2rem;
    }

    .stat-label { font-size: 0.85rem; color: var(--text-dim); display: block; margin-bottom: 2px; }
    .stat-value { font-size: 1.4rem; font-weight: 800; color: var(--text-main); }

    .id-badge {
        background: rgba(99, 102, 241, 0.1);
        color: var(--accent);
        padding: 4px 12px;
        border-radius: 8px;
        font-family: 'Courier New', monospace;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .mission-row { border-bottom: 1px solid var(--border); transition: 0.2s; }
    .mission-row:hover { background: rgba(99, 102, 241, 0.02); }

    .action-circle {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    .action-circle.print:hover { background: #f3f4f6; color: #1f2937; }
    .action-circle.edit:hover { background: rgba(99, 102, 241, 0.1); color: var(--accent); border-color: var(--accent); }
    .action-circle.delete:hover { background: #fee2e2; color: #ef4444; border-color: #ef4444; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* تحسين شريط التمرير */
    .main-card-container ::-webkit-scrollbar { height: 6px; }
    .main-card-container ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
</style>