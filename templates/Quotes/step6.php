<div class="quote-background d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="text-center p-4">
        <!-- Centered thanks image -->
        <img src="<?= $this->Url->image('thanks.png') ?>" alt="Thanks" class="img-fluid" style="max-width: 300px;">

        <!-- Text message -->
        <!-- Heading and Message -->
        <h1 class="fw-bold text-black" style="font-size: 3rem;">Thank you for </h1>
        <hr class="w-25 mx-auto mb-4">
        <p class="fs-5 text-black" style="text-decoration: black">We have received your request and we will be in contact very soon~</p>


        <!-- Back to Quote Button -->
        <?= $this->Html->link('← Back to Top', '/request-quote', [
            'class' => 'btn btn-black mt-4 fw-semibold'
        ]) ?>

    </div>
</div>
