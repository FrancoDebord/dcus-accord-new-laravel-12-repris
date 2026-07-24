<?php

namespace App\Models;

use App\Enums\ActiviteType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActiviteParticipant extends Pivot
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    public $incrementing = true;

    protected $table = 'activite_participants';

    protected $fillable = ['participant_id', 'activite_type', 'activite_id'];

    protected $casts = [
        'activite_type' => ActiviteType::class,
    ];
}
