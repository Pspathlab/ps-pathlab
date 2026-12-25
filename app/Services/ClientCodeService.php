<?php
namespace App\Services;

use App\Models\Client;

class ClientCodeService {
    public static function generate(): string {
        $last = Client::orderByDesc('id')->first();
        $nextId = $last ? $last->id + 1 : 1;
        return 'CLI' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
    }
}
