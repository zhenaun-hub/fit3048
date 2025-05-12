<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card p-4 w-100" style="min-height: 800px;">
            <h2 class="text-center mb-4">Confirmation<br><small>Confirm your details and options</small></h2>

            <div class="mb-5 border p-3 bg-white">
                <h3 class="fw-bold mb-3">Package</h3>
                <ul>
                    <li>Package: <?= h($eventPackage->package->package_name) ?></li>
                    <li>Duration: <?= h($eventData['duration']) ?>h</li>
                    <li>Guests: <?= h($eventData['number_of_guest']) ?></li>
                    <li>Hour Cost (per person): $<?= number_format($pricePerHour, 2) ?></li>
                    <li>Extra Hour Cost (per person): $<?= number_format($extraPricePerHour, 2) ?></li>
                    <li>Guests: <?= $guests ?></li>
                    <li>Duration: <?= $duration ?> hours</li>
                </ul>
                <strong>Total Price: $<?= number_format($totalPrice, 2) ?></strong>
            </div>

            <div class="mb-5 border p-3 bg-white">
                <h3 class="fw-bold mb-3">Customer Details</h3>
                <ul>
                    <li><?= h($customerData['customer_first_name'] . ' ' . $customerData['customer_last_name']) ?></li>
                    <li>Email: <?= h($customerData['customer_email']) ?></li>
                    <li>Contact Number: <?= h($customerData['customer_contact_number'] ?? 'N/A') ?></li>
                    <li>Date of Event: <?= h($eventData['date_of_event']) ?></li>
                    <li>Suburb: <?= h($eventData['event_suburb']) ?></li>
                </ul>
            </div>

            <!-- Please Note Section -->
            <div class="mt-5 p-3 bg-light rounded border text-center">
                <h4 class="fw-bold mb-3 text-center">📝 PLEASE NOTE</h4>
                <p class="notice-text text-start mx-auto" style="max-width: 700px;">
                <ul class="text-start">
                    <li>Submitting this form is a booking request only.Once received, we will confirm availability (which is limited and offered on a first-come, first-served basis).</li>
                    <li>All staffed events require a minimum spend of $2,000 + GST.</li>
                    <li>Travel fees may apply depending on your event location. If applicable, these will be clearly communicated and added to your final quote.</li>
                    <li>Prices listed are estimates only. Final pricing may change based on your specific event details and requirements.</li>
                    <li>To secure your booking, a $200 non-refundable deposit is required. This will reserve your event date.</li>
                    <li>The remaining balance is due two weeks prior to your event.</li>
                    <li>We’ll be in touch shortly to confirm your details and next steps!</li>
                </ul>
                </p>
            </div>
            <div class="text-center mt-4">
                <?= $this->Html->link('Back', ['action' => 'step4'], ['class' => 'btn btn-secondary']) ?>
                <?= $this->Html->link('Confirm & Submit', ['action' => 'submit'], ['class' => 'btn btn-black fw-semibold ms-2']) ?>
            </div>
        </div>
    </div>
</div>
