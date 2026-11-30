<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['time_label', 'headline', 'subtitle', 'ip_address'];
}
