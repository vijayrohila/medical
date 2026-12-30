<?php

return [
    // TWO_FACTOR=on in .env shows Google Authenticator settings in admin and asks for the code at sign in.
    'two_factor' => filter_var(env('TWO_FACTOR', false), FILTER_VALIDATE_BOOLEAN),
];
