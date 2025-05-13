<?php
/**
 * @var \App\View\AppView                    $this
 * @var \Cake\ORM\ResultSet|\Cake\Datasource\ResultSetInterface $reports
 */
$this->assign('title', 'Stock Reports');
?>

<h1 class="mb-4">Stock Reports</h1>

<table class="table table-striped table-hover">
    <thead>
    <tr>
        <th><?= $this->Paginator->sort('Stocks.name',      'Stock') ?></th>
        <th><?= $this->Paginator->sort('Stocks.size',      'Size (ml)') ?></th>
        <th><?= $this->Paginator->sort('qty_change',       'Qty Δ (ml)') ?></th>
        <th><?= $this->Paginator->sort('action',           'Action') ?></th>
        <th><?= $this->Paginator->sort('cost_after',       'Cost per ml') ?></th>
        <th><?= $this->Paginator->sort('created',          'Date / Time') ?></th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($reports as $row): ?>
        <tr>
            <td><?= h($row->stock->name) ?></td>
            <td class="text-end"><?= $row->stock->size ?></td>
            <td class="text-end"><?= number_format($row->qty_change, 1) ?></td>
            <td><?= h($row->action) ?></td>
            <td class="text-end">
                <?php if ($row->cost_after !== null): ?>
                    $<?= number_format($row->cost_after, 2) ?>
                <?php endif; ?>
            </td>
            <td><?= $row->created->format('d M Y H:i') ?></td>        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?= $this->element('pagination') /* if you have a reusable pagination element */ ?>
