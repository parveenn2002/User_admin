<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_picture',
        'hobbies',
        'documents',
        'admin_type',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'hobbies' => 'array',
        'documents' => 'array',
        'is_active' => 'boolean',
    ];

    public function getFullNameAttribute()
    {
        return $this->name . ' (' . ucfirst($this->admin_type) . ')';
    }

    // Relationship with activity logs
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'admin_id');
    }

    // Get recent activities
    public function getRecentActivitiesAttribute()
    {
        return $this->activityLogs()->latest()->limit(10)->get();
    }

    // Log activity helper
    public function logActivity($action, $model = null, $oldValues = null, $newValues = null)
    {
        return ActivityLog::create([
            'admin_id' => $this->id,
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}