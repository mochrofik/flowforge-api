<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowStep extends Model
{

    use \App\Traits\BelongsToTenant;
    use HasUuids;

    protected $fillable = ['workflow_version_id', 'name', 'type', 'config', 'pos_x', 'pos_y'];

    // JSON biat otomatis jadi array saat diakses
    protected $casts = [
        'config' => 'array',
    ];


    public function sourceStep(): BelongsTo
    {
        return $this->belongsTo(WorkflowStep::class, 'source_step_id');
    }

    public function targetStep(): BelongsTo
    {
        return $this->belongsTo(WorkflowStep::class, 'target_step_id');
    }
}
