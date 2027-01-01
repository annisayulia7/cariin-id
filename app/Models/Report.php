<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'report_code', 'type', 'category', 'item_name',
        'location', 'location_detail', 'incident_date',
        'description', 'reporter_name', 'reporter_nim',
        'photo_path', 'status',
    ];
}