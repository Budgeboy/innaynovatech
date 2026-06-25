<?php
// Page Header - used on inner pages (about, services, portfolio, team, contact)
// Set $pageTag and $pageHeaderTitle before including this file
// Set $pageSubtitle optionally
if (!isset($pageTag)) $pageTag = 'Page';
if (!isset($pageHeaderTitle)) $pageHeaderTitle = 'Page Title';
if (!isset($pageSubtitle)) $pageSubtitle = '';
?>
    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-bg">
            <div class="page-header-gradient"></div>
        </div>
        <div class="container">
            <div class="page-header-content" data-reveal="up">
                <span class="page-tag"><?php echo htmlspecialchars($pageTag); ?></span>
                <h1 class="page-title"><?php echo htmlspecialchars($pageHeaderTitle); ?></h1>
                <?php if ($pageSubtitle): ?>
                <p class="page-subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>
