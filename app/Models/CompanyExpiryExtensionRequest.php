<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyExpiryExtensionRequest extends Model
{
    use HasFactory;

    protected $table = 'company_expiry_extension_requests';

    protected $fillable = [
        'company_id',
        'requested_date',
        'approved_expired_date',
        'status',
        'requested_by',
        'approved_by',
        'approved_at',
        'note',
    ];

    protected $casts = [
        'requested_date' => 'date',
        'approved_expired_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function company() {
        return $this->belongsTo('App\Models\Company', 'company_id'); 
    }
}
