<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Système RH - Enterprise TechMada' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --app-bg: #f4f7fb;
            --brand: #0b5ed7;
            --brand-strong: #0948a9;
            --ink: #112240;
            --muted: #6c7a93;
            --card: #ffffff;
            --sidebar-bg: #0f1c36;
            --sidebar-hover: #16284d;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background:
                radial-gradient(circle at 85% 12%, rgba(11, 94, 215, 0.14) 0%, transparent 35%),
                radial-gradient(circle at 10% 90%, rgba(34, 197, 94, 0.14) 0%, transparent 30%),
                var(--app-bg);
            color: var(--ink);
        }

        .navbar {
            background: linear-gradient(90deg, #0f172a 0%, #112240 55%, #0f284a 100%) !important;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.18);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 0.2px;
        }

        .top-user-pill {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 0.35rem 0.9rem;
            font-weight: 700;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0a1730 100%);
            min-height: 100vh;
            padding: 1.2rem 0.8rem;
            box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.05);
        }

        .sidebar .nav-link {
            color: #e6edff !important;
            border-radius: 0.8rem;
            padding: 0.7rem 0.9rem;
            margin-bottom: 0.35rem;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: 0.2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--sidebar-hover);
            border-color: rgba(128, 167, 255, 0.35);
            transform: translateX(2px);
        }

        .sidebar .menu-title {
            color: #a8b7d8;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.3rem 0.65rem 0.8rem;
        }

        .main-content {
            padding: 1.5rem;
        }

        .card {
            border: 1px solid #e7edf8;
            border-radius: 1rem;
            box-shadow: 0 12px 30px rgba(17, 34, 64, 0.08);
        }

        .btn-primary {
            background: linear-gradient(120deg, var(--brand) 0%, var(--brand-strong) 100%);
            border: none;
            border-radius: 0.75rem;
            font-weight: 700;
        }

        .btn-primary:hover {
            background: linear-gradient(120deg, var(--brand-strong) 0%, #07357d 100%);
        }

        .btn-danger,
        .btn-secondary,
        .btn-warning,
        .btn-success,
        .btn-info {
            border-radius: 0.75rem;
            font-weight: 700;
        }

        .alert {
            border-radius: 0.85rem;
            border: 0;
            box-shadow: 0 6px 18px rgba(17, 34, 64, 0.08);
        }

        .dashboard-card {
            background: var(--card);
            padding: 1.2rem;
            border: 1px solid #e4ecf8;
            border-radius: 1rem;
            text-align: center;
            margin-bottom: 1rem;
            box-shadow: 0 12px 30px rgba(17, 34, 64, 0.08);
        }

        .dashboard-card h4 {
            color: var(--ink);
            font-weight: 700;
            font-size: 1rem;
            margin-top: 0.6rem;
        }

        .dashboard-card .icon {
            display: inline-flex;
            width: 2.5rem;
            height: 2.5rem;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(11, 94, 215, 0.12);
            color: var(--brand);
            font-size: 1.15rem;
        }

        .dashboard-card .number {
            font-size: 2rem;
            color: var(--brand);
            font-weight: 800;
        }

        .app-shell {
            min-height: calc(100vh - 66px);
            display: flex;
            flex-direction: column;
        }

        .app-footer {
            border-top: 1px solid #dfe8f6;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                min-height: auto;
                border-radius: 0 0 1rem 1rem;
            }
            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <?= $this->include('layouts/header') ?>

    <div class="container-fluid app-shell">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-12 col-md-3 sidebar">
                <?= $this->include('layouts/sidebar') ?>
            </div>

            <!-- Main content -->
            <div class="col-12 col-md-9 main-content">
                <!-- Messages -->
                <?php if (session()->has('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Content -->
                <?= $this->renderSection('content') ?>
            </div>
        </div>

        <?= $this->include('layouts/footer') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
