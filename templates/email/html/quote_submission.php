<p>Hi <?= h($customerName) ?>,</p>

<p>Thank you for your quote request. Here are the details:</p>

<h4>Customer Details</h4>
<ul>
    <li><strong>Name:</strong> <?= h($customerName) ?></li>
    <li><strong>Email:</strong> <?= h($customerEmail) ?></li>
    <li><strong>Phone:</strong> <?= h($customerPhone) ?></li>
</ul>

<h4>Event Details</h4>
<ul>
    <li><strong>Event Name:</strong> <?= h($eventName) ?></li>
    <li><strong>Date:</strong> <?= h($eventDate) ?></li>
</ul>

<h4>Package & Quote</h4>
<ul>
    <li><strong>Package:</strong> <?= h($packageName) ?></li>
    <li><strong>Total Price:</strong> $<?= h($quoteAmount) ?></li>
</ul>

<p>We will contact you shortly. Thank you!</p>

<p>Cheers,<br>The Cocktail Team</p>
