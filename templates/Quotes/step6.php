<div class="quote-background d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="text-center p-4" style="z-index: 1;">
        <!-- Centered thanks image -->
        <img src="<?= $this->Url->image('thanks.png') ?>" alt="Thanks" class="img-fluid" style="max-width: 300px;">

        <hr class="w-25 mx-auto mb-4">

        <!-- Text message -->
        <p class="fs-5 text-black">We have received your request and will contact you very soon.</p>

        <!-- Back to Quote Button -->
        <?= $this->Html->link('Back to Home', 'https://www.cockatoococktails.com.au/', [
            'class' => 'btn btn-black mt-4 fw-semibold',
            'target' => '_self',
            'rel' => 'noopener noreferrer'
        ]) ?>
    </div>
</div>
