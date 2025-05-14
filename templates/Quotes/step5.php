<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card-modern p-4" style="min-height: 800px;">

            <h2 class="fw-bold mb-4 text-center notice-title">Confirmation ☑️<br><small class="text-muted">Review your selections before submission</small></h2>

            <!-- Package Section -->
            <div class="mb-5 border rounded bg-white p-4 shadow-sm">
                <h4 class="fw-bold mb-3 text-uppercase">📦 Package Summary</h4>
                <table class="table table-borderless mb-0">
                    <tbody>
                    <tr>
                        <th scope="row">Package</th>
                        <td><?= h($eventPackage->package->package_name) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Duration</th>
                        <td><?= $duration ?> hours</td>
                    </tr>
                    <tr>
                        <th scope="row">Guests</th>
                        <td><?= h($eventData['number_of_guest']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Hourly Price (per person)</th>
                        <td>$<?= number_format($pricePerHour, 2) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Extra Hour Price (per person)</th>
                        <td>$<?= number_format($extraPricePerHour, 2) ?></td>
                    </tr>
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
                <h4 class="fw-bold mb-3 text-uppercase">👤 Customer Details</h4>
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
            <div class="mb-5 rounded bg-notice-gray p-4 shadow-sm">
                <h5 class="fw-bold mb-4 text-center notice-title">✨ Please Note</h5>
                <ul class="notice-list mx-auto" style="max-width: 800px;">
                    <li>Submitting this form is a booking request only. Once received, we will confirm availability (which is limited and offered on a first-come, first-served basis).</li>
                    <li>All staffed events require a minimum spend of <strong>$2,000 + GST</strong>.</li>
                    <li>Travel fees may apply depending on your event location. If applicable, these will be clearly communicated and added to your final quote.</li>
                    <li>Prices listed are estimates only. Final pricing may change based on your specific event details and requirements.</li>
                    <li>To secure your booking, a <strong>$200 non-refundable deposit</strong> is required. This will reserve your event date.</li>
                    <li>The remaining balance is due two weeks prior to your event.</li>
                    <li>We’ll be in touch shortly to confirm your details and next steps!</li>
                </ul>
            </div>


            <!-- Navigation Buttons -->
            <div class="text-center mt-4">
                <?= $this->Html->link('Back', ['action' => 'step4'], ['class' => 'btn btn-secondary']) ?>
                <?= $this->Html->link('Confirm & Submit', ['action' => 'step6'], ['class' => 'btn btn-black fw-semibold ms-2']) ?>
            </div>
        </div>
    </div>
</div>
