<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مهمتي PRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-dim: #64748b;
            --accent: #6366f1;
            --border: #e2e8f0;
            --sidebar-width: 320px;
        }

        body:not(.light-theme) {
            --bg-body: #020617;
            --bg-card: #0f172a;
            --text-main: #f1f5f9;
            --text-dim: #94a3b8;
            --border: #1e293b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Tajawal', sans-serif; }
        body { background: var(--bg-body); color: var(--text-main); transition: 0.3s; }

        .main-content { margin-right: var(--sidebar-width); padding: 40px; transition: 0.4s; }

        /* Responsive Sidebar Logic */
        @media (max-width: 1024px) {
            .main-content { margin-right: 0; padding: 20px; padding-top: 80px; }
            .floating-sidebar { right: -320px !important; top: 0 !important; bottom: 0 !important; border-radius: 0 !important; margin: 0 !important; }
            .floating-sidebar.open { right: 0 !important; }
            .sidebar-overlay.active { display: block; position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 999; }
        }

        .mobile-sidebar-btn { display: none; position: fixed; top: 20px; right: 20px; z-index: 1100; background: var(--accent); color: white; border: none; width: 45px; height: 45px; border-radius: 12px; cursor: pointer; }
        @media (max-width: 1024px) { .mobile-sidebar-btn { display: flex; align-items: center; justify-content: center; } }
    </style>
</head>
<body class="<?= isset($_COOKIE['theme']) && $_COOKIE['theme'] == 'light' ? 'light-theme' : '' ?>">
<script>
    // تنفيذ فوري قبل تحميل باقي العناصر
    if (localStorage.getItem('theme') === 'light') {
        document.body.classList.add('light-theme');
    }
</script>