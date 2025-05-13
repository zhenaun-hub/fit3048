<?php
// templates/element/pagination.php
?>
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">

        <!-- previous -->
        <?php if ($this->Paginator->hasPrev()): ?>
            <li class="page-item">
                <?= $this->Paginator->prev('« Prev', ['class' => 'page-link']) ?>
            </li>
        <?php else: ?>
            <li class="page-item disabled"><span class="page-link">« Prev</span></li>
        <?php endif; ?>

        <!-- numbers (output as one string) -->
        <?= $this->Paginator->numbers([
            'first'  => 1,
            'last'   => 1,
            'modulus'=> 5,                // show 5 around current
            'templates' => [
                'number' => '<li class="page-item {{class}}"><span class="page-link">{{text}}</span></li>',
                'current'=> '<li class="page-item active"><span class="page-link">{{text}}</span></li>',
            ]
        ]) ?>

        <!-- next -->
        <?php if ($this->Paginator->hasNext()): ?>
            <li class="page-item">
                <?= $this->Paginator->next('Next »', ['class' => 'page-link']) ?>
            </li>
        <?php else: ?>
            <li class="page-item disabled"><span class="page-link">Next »</span></li>
        <?php endif; ?>

    </ul>
</nav>

