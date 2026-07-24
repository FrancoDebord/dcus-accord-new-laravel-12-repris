<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceDcus extends Model
{
    use HasFactory;

    protected $connection = 'new';

    protected $table = 'services_dcus';

    protected $fillable = [
        'sigle', 'nom_service', 'mission_attribution', 'photo_dirigeant',
        'nom_prenom_dirigeant', 'titre', 'date_depuis', 'active',
    ];

    protected $casts = [
        'date_depuis' => 'date',
        'active' => 'boolean',
    ];
}
