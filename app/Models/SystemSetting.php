<?php

namespace App\Models;

use App\Models\Model;

class SystemSetting extends Model
{
    public function toArray()
	{
		return [
            'sms_service' => $this->sms_service,
            'is_default' => $this->is_default
        ];
	}
}
