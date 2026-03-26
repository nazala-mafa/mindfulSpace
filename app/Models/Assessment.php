<?php

namespace App\Models;

use Database\Factories\AssessmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    /** @use HasFactory<AssessmentFactory> */
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'description',
    ];

    public function results()
    {
        return $this->hasMany(AssessmentResult::class);
    }

    public function questions()
    {
        return $this->hasMany(AssessmentQuestion::class)->orderBy('order_number');
    }
}
