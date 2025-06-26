<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <h2 class="text-center mb-4">Event Report Details</h2>

        <!-- Event Info Card -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3"><?= h($eventReport->customer_event) ?></h5>

                <dl class="row mb-0">
                    <dt class="col-sm-4">Event Type</dt>
                    <dd class="col-sm-8"><?= h($eventReport->event->event_type ?? 'N/A') ?></dd>

                    <dt class="col-sm-4">Event Date</dt>
                    <dd class="col-sm-8"><?= h($eventReport->event_date->format('d/m/Y')) ?></dd>

                    <?php if (!empty($eventReport->notes)): ?>
                        <dt class="col-sm-4">Notes</dt>
                        <dd class="col-sm-8"><?= h($eventReport->notes) ?></dd>
                    <?php endif; ?>

                    <dt class="col-sm-4">Created</dt>
                    <dd class="col-sm-8"><?= h($eventReport->created->format('d/m/Y H:i')) ?></dd>

                    <?php
                    $totalCost = 0.0;

                    foreach ($eventReport->event_report_items as $item) {
                        $totalCost += $item->cost;
                    }

                    foreach ($eventReport->event_report_stocks as $stock) {
                        $totalCost += $stock->cost;
                    }

                    $costBeforeTax = $totalCost / 1.1;
                    ?>

                    <dt class="col-sm-4">Report Total Cost</dt>
                    <dd class="col-sm-8">$<?= number_format($totalCost, 2) ?> (incl. GST)</dd>

                    <dt class="col-sm-4">Report Total Cost (excl. GST)</dt>
                    <dd class="col-sm-8">$<?= number_format($costBeforeTax, 2) ?></dd>

                </dl>
            </div>
        </div>

        <!-- Consumed Cocktails Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Consumed Cocktails</h5>

                <?php if (!empty($eventReport->event_report_items)): ?>
                    <div class="table-responsive">
                        <?php
                        $totalCost = 0;
                        foreach ($eventReport->event_report_items as $item) {
                            $totalCost += $item->cost;
                        }
                        ?>
                        <table class="table table-bordered mt-3">
                            <thead>
                            <tr>
                                <th>Cocktail</th>
                                <th>Quantity (Serves)</th>
                                <th>Cost ($)</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($eventReport->event_report_items as $item): ?>
                                <tr>
                                    <td><?= h($item->cocktail->name ?? 'Unknown') ?></td>
                                    <td><?= h($item->quantity) ?></td>
                                    <td>$<?= number_format($item->cost, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">Total Cost:</th>
                                <th>$<?= number_format($totalCost, 2) ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No cocktails recorded in this report.</p>
                <?php endif; ?>
            </div>
        </div>


        <!-- Consumed Stocks Table -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="card-title">Consumed Stocks</h5>

                <?php if (!empty($eventReport->event_report_stocks)): ?>
                    <div class="table-responsive">
                        <?php
                        $totalStockCost = 0;
                        foreach ($eventReport->event_report_stocks as $item) {
                            $totalStockCost += $item->cost;
                        }
                        ?>
                        <table class="table table-bordered mt-3">
                            <thead>
                            <tr>
                                <th>Stock Item</th>
                                <th>Quantity (Serve)</th>
                                <th>Cost ($)</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($eventReport->event_report_stocks as $item): ?>
                                <tr>
                                    <td><?= h($item->stock->name ?? 'Unknown') ?></td>
                                    <td><?= h($item->quantity) ?></td>
                                    <td>$<?= number_format($item->cost, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">Total Cost:</th>
                                <th>$<?= number_format($totalStockCost, 2) ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No stock items recorded in this report.</p>
                <?php endif; ?>
            </div>
        </div>



        <!-- Back Button -->
        <div class="mt-4">
            <?= $this->Html->link('Back to Reports', ['action' => 'index'], [
                'class' => 'btn btn-secondary'
            ]) ?>
        </div>

    </main>
</div>
