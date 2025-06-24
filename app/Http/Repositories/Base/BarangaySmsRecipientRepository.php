<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;

use App\Models\BarangaySmsRecipient;

use App\Traits\MeSender;

class BarangaySmsRecipientRepository
{
    use MeSender;

    public function new($data)
    {
        return new BarangaySmsRecipient([
            'mobile_number' => $data['mobile_number'],
            'message' => $data['message'],
            'status' => 1,
            'status_code' => null,
            'sent_at' => null,
            'failure_message' => null,
            'created_by' => Auth::id() ?: 1
        ]);
    }
}
?>