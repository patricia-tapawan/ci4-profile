<?php $pager->setSurroundCount(2) ?>

<nav aria-label="Page navigation">
  <ul class="pagination">

    <?php if ($pager->hasPreviousPage()): ?>
      <li class="page-item">
        <a class="page-link" href="<?= $pager->getPreviousPage() ?>">« Prev</a>
      </li>
    <?php else: ?>
      <li class="page-item disabled">
        <span class="page-link">« Prev</span>
      </li>
    <?php endif; ?>

    <?php foreach ($pager->links() as $link): ?>
      <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
        <a class="page-link" href="<?= $link['uri'] ?>"><?= $link['title'] ?></a>
      </li>
    <?php endforeach; ?>

    <?php if ($pager->hasNextPage()): ?>
      <li class="page-item">
        <a class="page-link" href="<?= $pager->getNextPage() ?>">Next »</a>
      </li>
    <?php else: ?>
      <li class="page-item disabled">
        <span class="page-link">Next »</span>
      </li>
    <?php endif; ?>

  </ul>
</nav>