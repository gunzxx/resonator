<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resonator extends Model
{
    use HasFactory;

    protected $table = 'resonators';
    // protected $primaryKey = 'resonator_id'; // <- ini wajib kalau primary key bukan "id"
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = [
        'id',
        // 'foto',
        // 'nama',
        // 'type',
        // 'affiliation',
        // 'description',
    ];
}
