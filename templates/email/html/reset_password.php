<p>Hello <?= h($user->first_name) ?>,</p>

<p>You have recently requested a password reset.</p>

<p>
    <a href="<?= $resetLink ?>" style="
        background-color: #007bff;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        display: inline-block;">
        Click here to reset your password
    </a>
</p>

<p>If you didn't request this, just ignore the email.</p>

<p>Thanks</p>


