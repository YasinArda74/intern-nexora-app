<?php

return [
    'custom' => [
        'email' => [
            'required' => 'E-posta adresi zorunludur.',
            'email' => 'Geçerli bir e-posta adresi gir.',
        ],
        'token' => [
            'required' => 'Şifre yenileme bağlantısı geçersiz veya eksik.',
        ],
        'password' => [
            'required' => 'Yeni şifre zorunludur.',
            'string' => 'Şifre metin biçiminde olmalıdır.',
            'min' => 'Şifre en az :min karakter olmalıdır.',
            'confirmed' => 'Şifre tekrarı eşleşmiyor.',
        ],
    ],
];
