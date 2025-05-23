<?php $isMasterclass = isset($isMasterclass) && $isMasterclass; ?>

<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="bg-white w-100 py-5 px-4" style="min-height: 100vh; z-index: 1">

            <h2 class="text-center mb-4">Confirmation<br>
                <small class="d-block mt-2">Review your selections before submission</small></h2>

            <!-- Package Section -->
            <div class="mb-5 border rounded bg-white p-4 shadow-sm">
                <h4 class="fw-bold mb-3 text-uppercase">Package Summary</h4>
                <table class="table table-borderless mb-0">
                    <tbody>
                    <tr>
                        <th scope="row">Event Type</th>
                        <td><?= h($event->event_type) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Package</th>
                        <td><?= h($eventPackage->package->package_name) ?></td>
                    </tr>

                    <?php if (!$isMasterclass): ?>
                    <tr>
                        <th scope="row">Duration</th>
                        <td><?= $duration ?> hours</td>
                    </tr>
                    <?php endif; ?>

                    <tr>
                        <th scope="row">Guests</th>
                        <td><?= h($eventData['number_of_guest']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Price per person</th>
                        <td>$<?= number_format($pricePerHour, 2) ?></td>
                    </tr>
                    <?php if ($extraHours > 0): ?>
                        <?php if (!$isMasterclass): ?>
                            <tr>
                                <th scope="row">Extra Hour Price (per person)</th>
                                <td>$<?= number_format($extraPricePerHour, 2) ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
                <div class="text-end mt-3">
                    <?php if (!empty($showMinPriceWarning)): ?>
                        <div class="text-danger small fw-semibold mb-2">
                            ⚠️ The current total ($<?= number_format($totalPrice, 2) ?>) is below the minimum required package spend of $<?= number_format($minPrice, 2) ?>.
                            <br> Please adjust the number of guests or hours to meet the minimum spend.
                        </div>
                    <?php endif; ?>

                    <div class="total-price">Total Price: $<?= number_format($totalPrice, 2) ?></div>
                </div>
            </div>


            <!-- Customer Section -->
            <div class="mb-5 border rounded bg-white p-4 shadow-sm">
                <h4 class="fw-bold mb-3 text-uppercase">Customer Details</h4>
                <table class="table table-borderless mb-0">

                    <tbody>
                    <tr>
                        <th scope="row" class="w-25">Name</th>
                        <td><?= h($customerData['customer_first_name'] . ' ' . $customerData['customer_last_name']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Email</th>
                        <td><?= h($customerData['customer_email']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Contact Number</th>
                        <td><?= h($customerData['customer_contact_number'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Event Date</th>
                        <td><?= h($eventData['date_of_event']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Suburb</th>
                        <td><?= h($eventData['event_suburb']) ?></td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <!-- Notice Section -->
            <div class="mb-5 p-4 rounded border border-secondary-subtle shadow-sm" style="background-color: #f8f9fa;">
                <div class="d-flex align-items-center mb-3">
                    <div class="d-flex align-items-center justify-content-center me-2"
                         style="width: 24px; height: 24px; background-color: #ffc107; border-radius: 50%;">
                        <i class="fas fa-exclamation text-dark" style="font-size: 12px;"></i>
                    </div>
                    <span class="fw-semibold text-warning-emphasis" style="font-size: 1.125rem;">Important Information</span>
                </div>

                <ul class="mb-0 ps-3" style="font-size: 1.1rem; color: #444; line-height: 1.8;">
                    <li>This form submits a booking request. We will confirm availability based on a first-come, first-served basis.</li>
                    <li>Staffed events require a minimum spend of <strong>$2,000 + GST</strong>.</li>
                    <li>Travel fees may apply based on your location. These will be confirmed before the final quote.</li>
                    <li>Prices listed are estimates. Your final cost may vary depending on your requirements.</li>
                    <li>A <strong>$200 non-refundable deposit</strong> is required to reserve your event date.</li>
                    <li>The remaining balance is due two weeks before the event.</li>
                    <li>Our team will contact you soon to confirm details and next steps.</li>
                </ul>
            </div>



            <!-- Navigation Buttons -->
            <div class="text-center mt-4">

                <?= $this->Form->create(null, ['url' => ['action' => 'step6'], 'type' => 'post']) ?>
                    <?= $this->Form->button('Confirm & Submit', ['class' => 'btn btn-black fw-semibold ms-2']) ?>
                <?= $this->Form->end() ?>
                <br>
                <?= $this->Html->link('Back', ['action' => 'step4'], ['class' => 'btn btn-secondary']) ?>

            </div>
        </div>
    </div>
</div>
