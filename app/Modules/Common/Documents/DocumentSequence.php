<?php

namespace App\Modules\Common\Documents;

use Illuminate\Database\Eloquent\Model;

class DocumentSequence extends Model
{
    protected $fillable = [
        'type',
        'scope',
        'period',
        'prefix',
        'number',
    ];
}
