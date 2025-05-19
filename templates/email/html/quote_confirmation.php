<h2 style="margin:0 0 16px;">Thanks for requesting a quote!</h2>

<p>Hi <?= h($customer->customer_first_name ?? '') ?>,</p>

<p>Below are the details we have received:</p>

<table cellpadding="6" cellspacing="0" border="0" style="border:1px solid #ddd">
    <tr><th align="left">Event type</th><td><?= h($event->event_type) ?></td></tr>
    <tr><th align="left">Date</th>      <td><?= h($quote->date_of_event->format('d M Y')) ?></td></tr>
    <tr><th align="left">Suburb</th>    <td><?= h($quote->event_suburb) ?></td></tr>
    <tr><th align="left">Guests</th>    <td><?= h($quote->number_of_guest) ?></td></tr>
    <tr><th align="left">Duration</th>  <td><?= h($quote->duration) ?> hours</td></tr>
    <tr><th align="left">Package</th>   <td><?= h($package->package_name) ?></td></tr>
    <tr><th align="left">Price</th>     <td>$<?= number_format($package->min_price, 2) ?></td></tr>
</table>

<p style="margin-top:16px;">
    One of our team members will review your request and get back to you shortly.
</p>

<p>Cheers,<br><strong>Cockatoo Mobile Bar</strong></p>
