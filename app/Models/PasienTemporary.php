<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasienTemporary extends Model
{
    use HasFactory;

    protected $table = 'pasien_temporary';
    
    public $timestamps = true;
    
    protected $fillable = [
        'nama',
        'status',
        'users_id',
    ];
}
