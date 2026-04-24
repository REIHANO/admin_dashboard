<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'position',
        
                'company_name',
                'location',
                'start_year',
                'end_year',
                'is_current',
                'description',
           
    ];
}
