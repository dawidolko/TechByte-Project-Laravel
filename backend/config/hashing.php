<?php

return [

    'driver' => 'bcrypt',

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 10),
    ],

    'argon' => [
        'memory' => PASSWORD_ARGON2_DEFAULT_MEMORY_COST,
        'threads' => PASSWORD_ARGON2_DEFAULT_THREADS,
        'time' => PASSWORD_ARGON2_DEFAULT_TIME_COST,
    ],

];
