<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Aktif Tema Paleti
    |--------------------------------------------------------------------------
    | Desteklenen Seçenekler: 'rose' (Çiçekçi), 'amber' (İnşaat / Lüks),
    | 'indigo' (Ajans / Teknoloji), 'sky' (Servis / Su Arıtma), 'emerald' (Doğal / Organik)
    */
    'current' => env('THEME', 'indigo'),

    'palettes' => [
        'rose' => [
            'name' => 'Gül Kurusu & Zümrüt (Çiçekçi Modu)',
            'primary' => '#e11d48',         // rose-600
            'primary_hover' => '#be123c',   // rose-700
            'primary_light' => '#ffe4e6',   // rose-100
            'primary_dark' => '#881337',    // rose-900
            'accent' => '#059669',          // emerald-600
            'accent_hover' => '#047857',
        ],
        'amber' => [
            'name' => 'Lüks Antrasit & Altın (İnşaat / Mimarlık Modu)',
            'primary' => '#d97706',         // amber-600
            'primary_hover' => '#b45309',   // amber-700
            'primary_light' => '#fef3c7',   // amber-100
            'primary_dark' => '#78350f',    // amber-900
            'accent' => '#0f172a',          // slate-900
            'accent_hover' => '#1e293b',
        ],
        'indigo' => [
            'name' => 'Modern Mor & Lacivert (Ajans / Teknoloji Modu)',
            'primary' => '#4f46e5',         // indigo-600
            'primary_hover' => '#4338ca',   // indigo-700
            'primary_light' => '#e0e7ff',   // indigo-100
            'primary_dark' => '#312e81',    // indigo-900
            'accent' => '#06b6d4',          // cyan-500
            'accent_hover' => '#0891b2',
        ],
        'sky' => [
            'name' => 'Gök Mavisi (Su Arıtma / Hizmet Modu)',
            'primary' => '#0284c7',         // sky-600
            'primary_hover' => '#0369a1',   // sky-700
            'primary_light' => '#e0f2fe',   // sky-100
            'primary_dark' => '#0c4a6e',    // sky-900
            'accent' => '#10b981',          // emerald-500
            'accent_hover' => '#059669',
        ],
    ],
];
