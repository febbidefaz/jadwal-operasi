<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $table = 'status';

    public $incrementing = true;

    public function Jadwal(){
        return $this->belongsTo(Jadwal::class);
    }

    protected $guarded = ['id'];
}
