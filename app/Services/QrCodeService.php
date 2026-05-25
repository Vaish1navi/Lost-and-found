<?php

namespace App\Services;

use Illuminate\Support\Facades\URL;

class QrCodeService
{
    public function reportUrl(string $type, string $token): string
    {
        return URL::to("/qr/{$type}/{$token}");
    }
}
