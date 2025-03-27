<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaPartner extends Model
{
    /** @use HasFactory<\Database\Factories\MediaPartnerFactory> */
    use HasFactory;

    protected $fillable = [
        'media_partner_name',
        'media_partner_logo',
        'event_id'
    ];

    protected $primaryKey = 'media_partner_id';
}
