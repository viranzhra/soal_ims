<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontrak extends Model
{
    protected $table = 'kontrak';
    protected $primaryKey = 'kontrak_no';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kontrak_no', 'client_name', 'otr'];
}
