<?php
/**
 * ============================================================
 * Main Layout Wrapper
 * Usage in controllers:
 *   $pageTitle = 'My Page';
 *   $view = 'path/to/view.php';
 *   require VIEWS_PATH . '/partials/layout.php';
 * ============================================================
 */
require_once MODELS_PATH . '/UserModel.php';
require_once MODELS_PATH . '/Models.php';
?>
<?php require VIEWS_PATH . '/partials/head.php'; ?>

<div class="app-wrapper">
    <?php require VIEWS_PATH . '/partials/sidebar.php'; ?>

    <div class="main-area">
        <?php require VIEWS_PATH . '/partials/navbar.php'; ?>

        <main class="main-content p-4">
            <?php render_flash(); ?>
            <?php require VIEWS_PATH . '/' . $view; ?>
        </main>

        <?php require VIEWS_PATH . '/partials/footer.php'; ?>
    </div>
</div>
