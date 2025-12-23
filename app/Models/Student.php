<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name','hometown','classroom_id',
        'math','physics','chemistry','average'
    ];

    public function classroom() {
        return $this->belongsTo(Classroom::class);
    }
}
