<?php

return [
    'matching' => [
        'minimum_score' => env('FINDIT_MATCH_MIN_SCORE', 45),
        'nearby_radius_km' => env('FINDIT_NEARBY_RADIUS_KM', 25),
    ],

    'features' => [
        'image_similarity' => env('FINDIT_IMAGE_SIMILARITY', true),
        'ocr' => env('FINDIT_OCR', true),
        'qr_codes' => env('FINDIT_QR_CODES', true),
        'voice_search' => env('FINDIT_VOICE_SEARCH', true),
        'heatmap' => env('FINDIT_HEATMAP', true),
        'bookmarks' => env('FINDIT_BOOKMARKS', true),
        'social_login' => env('FINDIT_SOCIAL_LOGIN', true),
    ],
];
