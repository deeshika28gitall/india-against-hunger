<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CampaignVolunteer extends Pivot
{
    protected $table = 'campaign_volunteers';

    protected $fillable = [
        'campaign_id',
        'volunteer_id',
        'assigned_role',
        'assignment_status',
        'notes',
    ];
}
