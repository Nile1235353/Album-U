<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dailyjob extends Model
{
    protected $fillable = [
        'Staff_Name',
        'Customer_Name',
        'Customer_Phone',
        'Job_Date',
    ];

    /**
     * Get the daily job's status.
     */
    // public function getStatusAttribute($value)
    // {
    //     return $value ? 'Completed' : 'Pending';
    // }
}
