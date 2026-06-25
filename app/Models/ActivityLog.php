<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'admin_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    // Relationship with admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    // Get the causer (who performed the action)
    public function getCauserAttribute()
    {
        return $this->admin;
    }

    // Helper to get description
    public function getDescriptionAttribute()
    {
        $adminName = $this->admin ? $this->admin->name : 'System';
        
        switch ($this->action) {
            case 'created':
                return "{$adminName} created a new record";
            case 'updated':
                return "{$adminName} updated a record";
            case 'deleted':
                return "{$adminName} deleted a record";
            default:
                return "{$adminName} performed an action";
        }
    }
}