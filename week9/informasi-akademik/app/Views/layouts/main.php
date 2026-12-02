<!DOCTYPE html>
<html lang="id">
<head>
    <?= $this->include('partials/head') ?>
</head>
<body id="page-top">
    <div id="wrapper">
        <?= $this->include('partials/sidebar') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?= $this->include('partials/topbar') ?>

                <div class="container-fluid">
                    <?= $this->include('partials/flash') ?>
                    <?= $this->renderSection('content') ?>
                </div>
            </div>

            <?= $this->include('partials/footer') ?>
        </div>
    </div>

    <?= $this->include('partials/scripts') ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
