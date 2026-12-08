<?php

require_once __DIR__ . '/../src/EmailValidator.php';

var_dump(
    EmailValidator::isValid(
        'test@gmail.com'
    )
);

var_dump(
    EmailValidator::isValid(
        'testgmail.com'
    )
);

var_dump(
    EmailValidator::isValid(
        ''
    )
);
