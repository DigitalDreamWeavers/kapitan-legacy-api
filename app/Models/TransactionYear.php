<?php

namespace App\Models;

use App\Models\Model;

class TransactionYear extends Model
{
    public $searchFields = [];

    public $filterFields = [];
    
	public $sortFields = [
        'created' => ':created_at',
    ];
    
    public function toArray()
    {
        $arr = [
            'year' => $this->year,
            'is_default' => $this->is_default
        ];

        return $arr;
    }
}
