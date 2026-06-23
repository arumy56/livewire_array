<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// #[Table(timestamps: false)]
class Player extends Model
{
    //
    protected $fillable = [
        'name',
        'jersey_no',
        'done',
    ];
}
