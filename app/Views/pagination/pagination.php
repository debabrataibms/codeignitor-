<div class="btn-group pb-2 pb-lg-0 mt-3 justify-content-end" role="group">

    <!-- Previous -->
    <?php if ($pager->hasPrevious()) : ?>
        <a href="<?= $pager->getPreviousPage() ?>"
           class="btn btn-outline-secondary">
            &laquo;
        </a>
    <?php endif; ?>

    <!-- Page Numbers -->
    <?php foreach ($pager->links() as $link) : ?>
        <a href="<?= $link['uri'] ?>"
           class="btn btn-outline-secondary <?= $link['active'] ? 'active' : '' ?>">
            <?= $link['title'] ?>
        </a>
    <?php endforeach; ?>

    <!-- Next -->
    <?php if ($pager->hasNext()) : ?>
        <a href="<?= $pager->getNextPage() ?>"
           class="btn btn-outline-secondary">
            &raquo;
        </a>
    <?php endif; ?>

</div>