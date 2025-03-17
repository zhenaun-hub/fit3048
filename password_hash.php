<?php

require 'vendor/autoload.php'; // Make sure to include this line to load CakePHP components

$password = 'testing';
$hashedPassword = (new \Authentication\PasswordHasher\DefaultPasswordHasher())->hash($password);
echo $hashedPassword;

// run 'php password_hash.php'
