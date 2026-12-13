<?php
// Gemeinsame Navigation mit Funktionen für angemeldete Konten.
$loggedInUserId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$isLoggedIn = $loggedInUserId !== false;
$userName = trim((string) ($_SESSION['user_name'] ?? ''));
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$userRole = strtolower(trim((string) ($_SESSION['user_role'] ?? '')));
?>

<header class="site-header<?= $isLoggedIn ? ' site-header-signed-in' : '' ?>">
    <div class="container header-inner">
        <a class="brand" href="./index.php" aria-label="StartConnect – Startseite">
                <span class="brand-icon" aria-hidden="true">↗</span>
                StartConnect<span class="brand-dot">.</span>
        </a>

        <nav class="main-nav" aria-label="Hauptnavigation">
            <?php if ($isLoggedIn && $userRole === 'investor'): ?>
                <a href="dashboard-investoren.php"<?= $currentPage === 'dashboard-investoren.php' ? ' aria-current="page"' : '' ?>>Dashboard</a>
                <a href="startups-entdecken.php"<?= $currentPage === 'startups-entdecken.php' ? ' aria-current="page"' : '' ?>>Startups entdecken</a>
            <?php elseif ($isLoggedIn && $userRole === 'founder'): ?>
                <a href="dashboard-founder.php"<?= $currentPage === 'dashboard-founder.php' ? ' aria-current="page"' : '' ?>>Gründer-Dashboard</a>
            <?php else: ?>
                <a href="startups.php"<?= $currentPage === 'startups.php' ? ' aria-current="page"' : '' ?>>Startups</a>
                <a href="investoren.php"<?= $currentPage === 'investoren.php' ? ' aria-current="page"' : '' ?>>Investoren</a>
            <?php endif; ?>

            <a href="ueberuns.php"<?= $currentPage === 'ueberuns.php' ? ' aria-current="page"' : '' ?>>Über uns</a>
            <a href="kontakt.php"<?= $currentPage === 'kontakt.php' ? ' aria-current="page"' : '' ?>>Kontakt</a>

            <?php if (!$isLoggedIn): ?>
                <a class="button button-dark" href="login.php"<?= $currentPage === 'login.php' ? ' aria-current="page"' : '' ?>>
                    Anmelden
                </a>

                <button type="button"
                        class="button button-dark"
                        id="open-signup-modal"
                        aria-haspopup="dialog">
                    Registrieren
                </button>
            <?php endif; ?>
        </nav>

        <?php if ($isLoggedIn): ?>
            <details class="account-menu">
                <summary class="account-menu-toggle">
                    <span class="account-menu-icon" aria-hidden="true">
                        <span></span><span></span><span></span>
                    </span>
                    <span>Menü</span>
                </summary>
                <div class="account-menu-panel">
                    <?php if ($userName !== ''): ?>
                        <p class="account-menu-name"><?= htmlspecialchars($userName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <a href="edit-profile.php"<?= $currentPage === 'edit-profile.php' ? ' aria-current="page"' : '' ?>>Profil bearbeiten</a>
                    <a class="account-menu-logout" href="../actions/logout.php">Abmelden</a>
                </div>
            </details>
        <?php endif; ?>
    </div>
</header>

<?php if ($isLoggedIn): ?>
    <script>
        (() => {
            const menu = document.querySelector('.account-menu');
            if (!menu) return;

            document.addEventListener('click', event => {
                if (menu.open && !menu.contains(event.target)) {
                    menu.open = false;
                }
            });

            menu.addEventListener('keydown', event => {
                if (event.key === 'Escape' && menu.open) {
                    menu.open = false;
                    menu.querySelector('summary').focus();
                }
            });
        })();
    </script>
<?php endif; ?>

<?php if (!$isLoggedIn): ?>
    <dialog id="signup-choice-dialog" aria-labelledby="signup-choice-title">
        <div class="signup-modal-card">
            <button type="button"
                    class="signup-modal-close"
                    id="close-signup-modal"
                    aria-label="Schließen">
                ✕
            </button>

            <p class="eyebrow">Konto erstellen</p>

            <h2 id="signup-choice-title">
                Als Unternehmen oder Investor registrieren?
            </h2>

            <p>Wähle den passenden Bereich für deine Registrierung.</p>

            <div class="signup-modal-actions">
                <a class="button button-dark" href="signup-company.php">
                    Unternehmen / Gründer <span aria-hidden="true">↗</span>
                </a>

                <a class="button button-primary" href="signup-investor.php">
                    Investor <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('signup-choice-dialog');
            const openButton = document.getElementById('open-signup-modal');
            const closeButton = document.getElementById('close-signup-modal');

            let signupTrigger = openButton;
            function openDialog(trigger) {
                signupTrigger = trigger;
                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                } else {
                    dialog.setAttribute('open', '');
                }
            }

            openButton.addEventListener('click', () => openDialog(openButton));
            document.addEventListener('click', event => {
                const trigger = event.target.closest('[data-open-signup]');
                if (trigger) {
                    event.preventDefault();
                    openDialog(trigger);
                }
            });
            dialog.addEventListener('close', () => signupTrigger.focus());

            function closeDialog() {
                if (typeof dialog.close === 'function') {
                    dialog.close();
                } else {
                    dialog.removeAttribute('open');
                    signupTrigger.focus();
                }
            }

            closeButton.addEventListener('click', closeDialog);

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    closeDialog();
                }
            });
        })();
    </script>
<?php endif; ?>