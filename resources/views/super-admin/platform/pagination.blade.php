<?php if ($pages->hasPages()) { ?>
<nav class="cat-pagination" aria-label="Pagination">
    <?php if ($pages->previousPageUrl()) { ?><a class="cat-secondary" href="{{ $pages->previousPageUrl() }}">Previous</a><?php } ?>
    <span>Page {{ $pages->currentPage() }} of {{ $pages->lastPage() }}</span>
    <?php if ($pages->nextPageUrl()) { ?><a class="cat-secondary" href="{{ $pages->nextPageUrl() }}">Next</a><?php } ?>
</nav>
<?php } ?>
