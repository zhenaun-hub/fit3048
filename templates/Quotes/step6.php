<div class="quote-background d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="quote-card text-center p-4">
        <!-- Centered thanks image -->
        <img src="<?= $this->Url->image('thanks.png') ?>" alt="Thanks" class="img-fluid" style="max-width: 300px;">

        <hr class="w-25 mx-auto mb-4">

        <!-- Text message -->
        <p class="fs-5 text-black">We have received your request and we will be in contact very soon.</p>

        <!-- Back to Quote Button -->
        <?= $this->Html->link('Back to Top', '/request-quote', [
            'class' => 'btn btn-black mt-4 fw-semibold'
        ]) ?>
    </div>
</div>
