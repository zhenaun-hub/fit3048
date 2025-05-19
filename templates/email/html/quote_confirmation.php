<p>Hi <?= h($customer['customer_first_name']) ?>,</p>

<p>Thank you for your quote request! Here's a summary of your submission:</p>

<ul>
    <li><strong>Event:</strong> <?= h($event->event_type) ?></li>
    <li><strong>Package:</strong> <?= h($package->package_name) ?></li>
    <li><strong>Event Date:</strong> <?= h($eventData['date_of_event']) ?></li>
    <li><strong>Suburb:</strong> <?= h($eventData['event_suburb']) ?></li>
    <li><strong>Guests:</strong> <?= h($eventData['number_of_guest']) ?></li>
    <li><strong>Duration:</strong> <?= h($eventData['duration']) ?> hours</li>
</ul>

<p><strong>Total Estimated Price:</strong> $<?= number_format($totalPrice, 2) ?></p>

<p>We’ll be in touch soon to confirm the details and availability. 🎉</p>

<p>Cheers,<br>The Cockatoo Cocktails Team</p>
