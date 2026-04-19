<div class="content-wrapper" style="animation: fadeIn 0.5s ease-in-out; padding: 1.5rem;">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem;">
        <div>
            <h1 style="font-size: 2.2rem; font-weight: 900; letter-spacing: -1px; margin-bottom: 5px;">مخزن العتاد والحظيرة</h1>
            <p style="color: var(--text-dim); font-size: 1rem;">إدارة قطع الغيار، الزيوت، والمستهلكات التقنية</p>
        </div>
        <button class="btn-primary" onclick="openModal('addItemModal')" style="padding: 12px 25px; border-radius: 16px; background: var(--accent); color: white; border: none; font-weight: 700; display: flex; align-items: center; gap: 10px; cursor: pointer;">
            <i class="fas fa-plus-circle"></i>
            <span>إضافة قطعة/عتاد</span>
        </button>
    </div>

    <div class="stats-mini-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div class="glass-card" style="border-right: 4px solid #ef4444;">
            <div class="stat-info">
                <span class="stat-label">قطع منخفضة المخزون</span>
                <div class="stat-value" style="color: #ef4444;">
                    <?= count(array_filter($inventory, function($i) { return $i['quantity'] <= $i['min_limit']; })) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="main-card-container" style="background: var(--bg-card); border-radius: 30px; border: 1px solid var(--border); overflow: hidden;">
        <table class="premium-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: rgba(0,0,0,0.01);">
                    <th style="padding: 1.5rem; text-align: right; color: var(--text-dim);">البيان (القطعة)</th>
                    <th style="text-align: right; color: var(--text-dim);">الكمية الحالية</th>
                    <th style="text-align: right; color: var(--text-dim);">حالة المخزون</th>
                    <th style="text-align: center; color: var(--text-dim);">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inventory as $item): ?>
                <tr class="mission-row">
                    <td style="padding: 1.5rem;">
                        <div style="display: flex; flex-direction: column;">
                            <span style="font-weight: 800; color: var(--text-main);"><?= htmlspecialchars($item['item_name_ar']) ?></span>
                            <span style="font-size: 0.75rem; color: var(--text-dim);"><?= htmlspecialchars($item['item_name_fr']) ?></span>
                        </div>
                    </td>
                    <td>
                        <span style="font-family: monospace; font-weight: 700; font-size: 1.1rem;">
                            <?= $item['quantity'] ?> <small><?= $item['unit'] ?></small>
                        </span>
                    </td>
                    <td>
                        <?php if ($item['quantity'] <= 0): ?>
                            <span style="color: #ef4444; background: rgba(239, 68, 68, 0.1); padding: 5px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700;">نفذت الكمية</span>
                        <?php elseif ($item['quantity'] <= $item['min_limit']): ?>
                            <span style="color: #f59e0b; background: rgba(245, 158, 11, 0.1); padding: 5px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700;">مخزون حرج</span>
                        <?php else: ?>
                            <span style="color: #10b981; background: rgba(16, 185, 129, 0.1); padding: 5px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700;">متوفر</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: flex; justify-content: center; gap: 8px;">
                            <button class="action-circle edit" title="تعديل الكمية" onclick="updateStock(<?= $item['id'] ?>)">
                                <i class="fas fa-plus-minus"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>