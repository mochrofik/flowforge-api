<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkflowVersion extends Model
{
    protected $fillable = ['workflow_id', 'version_number', 'status', 'definition'];

    public function steps(): HasMany
    {
        return $this->hasMany(WorkflowStep::class);
    }

    public function edges(): HasMany
    {
        return $this->hasMany(WorkflowEdge::class);
    }
}
