<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Système RH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background:
                radial-gradient(circle at 12% 20%, rgba(14, 165, 233, 0.26) 0%, transparent 32%),
                radial-gradient(circle at 90% 88%, rgba(34, 197, 94, 0.22) 0%, transparent 34%),
                linear-gradient(135deg, #0f172a 0%, #112240 60%, #1f3b68 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            padding: 1rem;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 1.2rem;
            box-shadow: 0 24px 55px rgba(2, 12, 27, 0.4);
            padding: 2rem;
            width: 100%;
            max-width: 460px;
            backdrop-filter: blur(10px);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 0.2rem;
            color: #0f2345;
            font-weight: 800;
        }

        .sub-title {
            text-align: center;
            color: #60708f;
            margin-bottom: 1.4rem;
            font-weight: 700;
        }

        .form-control {
            border-radius: 0.8rem;
            border: 1px solid #cdd8ea;
            padding: 0.72rem 0.95rem;
            background: #fbfdff;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.14);
        }

        .btn-login {
            background: linear-gradient(120deg, #0b5ed7 0%, #0f4fb4 100%);
            border: none;
            width: 100%;
            padding: 0.72rem;
            border-radius: 0.8rem;
            color: white;
            font-weight: 800;
            margin-top: 10px;
            cursor: pointer;
            transition: 0.2s ease;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            background: linear-gradient(120deg, #094cb0 0%, #083f8f 100%);
        }
        .alert {
            border-radius: 0.75rem;
            margin-bottom: 20px;
        }
        .form-label {
            color: #223a64;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .test-accounts {
            background: #f4f8ff;
            border: 1px solid #dbe7ff;
            border-radius: 0.8rem;
            padding: 0.9rem;
            color: #42597d;
            font-size: 0.9rem;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 960px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.9rem;
        }

        .top-brand {
            color: #e6efff;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
        }

        .app-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.25);
            width: 100%;
        }

        .app-footer .text-muted {
            color: #d6e4ff !important;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="top-brand">
            <i class="fa-solid fa-building-user me-2"></i>Système RH - Enterprise TechMada
        </div>

        <div class="login-container">
            <h2><i class="fa-solid fa-right-to-bracket me-2"></i>Connexion</h2>
            <div class="sub-title">Accès sécurisé à la plateforme RH</div>

            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label class="form-label"><i class="fa-solid fa-envelope me-2"></i>Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="Votre email">
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fa-solid fa-lock me-2"></i>Mot de passe</label>
                    <input type="password" name="password" class="form-control" required placeholder="Votre mot de passe">
                </div>

                <button type="submit" class="btn btn-login"><i class="fa-solid fa-right-to-bracket me-2"></i>Connexion</button>
            </form>

            <hr class="my-4">
            <p class="test-accounts mb-0 text-center">
                <strong><i class="fa-solid fa-key me-2"></i>Comptes de test :</strong><br>
                Admin: admin@techmada.fr / admin123<br>
                RH: marie.dupont@techmada.fr / rh123<br>
                Employé: jean.martin@techmada.fr / emp123
            </p>
        </div>

        <?= $this->include('layouts/footer') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
