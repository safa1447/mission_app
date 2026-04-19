<div class="dashboard-wrapper" style="animation: fadeIn 0.8s ease-out; padding: 1.5rem; direction: rtl;">
    
    <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-weight: 900; font-size: clamp(1.5rem, 5vw, 2.2rem); color: var(--text-main); margin-bottom: 0.5rem;">
                مرحباً، <span style="color: var(--accent);"><?= explode(' ', $_SESSION['full_name'] ?? 'المستخدم')[0] ?></span> ✨
            </h1>
            <p style="color: var(--text-dim); font-size: 1rem;">ملخص نشاطات المهام لولاية المنيعة</p>
        </div>
        
        <div class="time-widget" style="background: var(--bg-card); padding: 12px 25px; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div id="clock" style="font-weight: 800; font-size: 1.3rem; color: var(--text-main); text-align: center;"></div>
            <div style="font-size: 0.7rem; color: var(--accent); font-weight: bold; text-align: center; margin-top: 4px;">المنيعة، الجزائر</div>
        </div>
    </div>

    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="card" style="padding: 2rem; border-right: 5px solid var(--accent);">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <span style="color: var(--text-dim); font-size: 0.9rem;">إجمالي المهام</span>
                    <h3 style="font-size: 2.5rem; font-weight: 900; color: var(--text-main); margin-top: 10px;"><?= $count_missions ?? 0 ?></h3>
                </div>
                <i class="fas fa-route" style="font-size: 2rem; color: var(--accent); opacity: 0.2;"></i>
            </div>
        </div>

        <div class="card" style="padding: 2rem; border-right: 5px solid #10b981;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <span style="color: var(--text-dim); font-size: 0.9rem;">الموظفين</span>
                    <h3 style="font-size: 2.5rem; font-weight: 900; color: var(--text-main); margin-top: 10px;"><?= $count_employees ?? 0 ?></h3>
                </div>
                <i class="fas fa-users" style="font-size: 2rem; color: #10b981; opacity: 0.2;"></i>
            </div>
        </div>

        <?php if (($user_role ?? '') === 'admin'): ?>
        <div class="card" style="padding: 2rem; border-right: 5px solid #f59e0b;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <span style="color: var(--text-dim); font-size: 0.9rem;">ميزانية الوقود</span>
                    <h3 style="font-size: 2rem; font-weight: 900; color: #f59e0b; margin-top: 10px;"><?= number_format($total_budget ?? 0, 2) ?></h3>
                </div>
                <i class="fas fa-gas-pump" style="font-size: 2rem; color: #f59e0b; opacity: 0.2;"></i>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="card" style="padding: 2rem; border-radius: 25px; overflow: hidden;">
        <h4 style="font-weight: 800; color: var(--text-main); margin-bottom: 1.5rem;">آخر المأموريات المسجلة</h4>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: right; color: var(--text-dim); border-bottom: 1px solid var(--border);">
                        <th style="padding: 15px;">رقم الأمر</th>
                        <th>الموظف</th>
                        <th>الوجهة</th>
                        <th>التكلفة (دج)</th>
                    </tr>
                </thead>
                <tbody style="color: var(--text-main);">
                    <?php if (!empty($recent_missions)): foreach ($recent_missions as $rm): ?>
                    <tr style="border-bottom: 1px solid var(--border); transition: 0.3s;" onmouseover="this.style.background='var(--bg-body)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 15px; font-weight: bold; color: var(--accent);">#<?= $rm['order_num'] ?></td>
                        <td><?= htmlspecialchars($rm['employee_name']) ?></td>
                        <td><?= htmlspecialchars($rm['city_name'] ?? 'داخل الولاية') ?></td>
                        <td style="font-weight: bold; color: #10b981;"><?= number_format($rm['total_cost_dzd'], 2) ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-dim);">لا توجد بيانات حالياً</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const clock = document.getElementById('clock');
        if(clock) clock.textContent = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
    }
    setInterval(updateClock, 1000); updateClock();
</script>