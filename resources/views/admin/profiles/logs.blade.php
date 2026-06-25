@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2 class="card-title">
            <i class="fas fa-history" style="color: #8b5cf6;"></i>
            Activity Logs: {{ $admin->name }}
        </h2>
        <div class="flex gap-2">
            <a href="{{ route('admin.profiles.show', $admin) }}" class="btn btn-primary">
                <i class="fas fa-eye"></i> View Profile
            </a>
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Profiles
            </a>
        </div>
    </div>

    <!-- Profile Summary -->
    <div style="background: #f9fafb; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            @if($admin->profile_picture)
                <img src="{{ asset('storage/' . $admin->profile_picture) }}" 
                     alt="Profile" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
            @else
                <div style="width: 60px; height: 60px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user" style="font-size: 1.5rem; color: #9ca3af;"></i>
                </div>
            @endif
            <div>
                <h3 style="font-weight: 600; color: #1f2937;">{{ $admin->name }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <i class="fas fa-envelope"></i> {{ $admin->email }}
                </p>
            </div>
        </div>
        <div>
            <span class="badge badge-{{ $admin->admin_type == 'super_admin' ? 'super-admin' : ($admin->admin_type == 'admin' ? 'admin' : 'manager') }}">
                {{ ucfirst(str_replace('_', ' ', $admin->admin_type)) }}
            </span>
            <span class="badge badge-{{ $admin->is_active ? 'active' : 'inactive' }}" style="margin-left: 0.5rem;">
                {{ $admin->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div style="margin-left: auto; font-size: 0.875rem; color: #6b7280;">
            <i class="far fa-calendar-alt"></i> 
            Joined: {{ $admin->created_at->format('M d, Y') }}
        </div>
    </div>

    <!-- Logs List -->
    <div style="margin-top: 1.5rem;">
        <h4 style="font-weight: 600; color: #374151; margin-bottom: 1rem;">
            <i class="fas fa-list"></i> All Activity Logs ({{ $logs->count() }})
        </h4>

        @forelse($logs as $log)
            <div class="log-item {{ $log->action ?? 'updated' }}" style="margin-bottom: 0.75rem; padding: 0.75rem; border-radius: 0.375rem; background: #f9fafb; border-left: 4px solid 
                @if($log->action == 'created') #10b981
                @elseif($log->action == 'updated') #3b82f6
                @elseif($log->action == 'deleted') #ef4444
                @else #9ca3af @endif;">
                
                <div class="flex flex-between">
                    <div>
                        <span style="font-weight: 600;">
                            <i class="fas fa-user-circle"></i>
                            {{ $log->admin ? $log->admin->name : 'System' }}
                        </span>
                        <span style="color: #4b5563; margin-left: 0.5rem;">
                            @if($log->action == 'created')
                                <span style="color: #10b981;">created</span> this profile
                            @elseif($log->action == 'updated')
                                <span style="color: #3b82f6;">updated</span> this profile
                            @elseif($log->action == 'deleted')
                                <span style="color: #ef4444;">deleted</span> this profile
                            @else
                                performed an action
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span class="badge" style="background: 
                            @if($log->action == 'created') #d1fae5 
                            @elseif($log->action == 'updated') #dbeafe 
                            @elseif($log->action == 'deleted') #fee2e2 
                            @else #f3f4f6 @endif; 
                            color: 
                            @if($log->action == 'created') #065f46 
                            @elseif($log->action == 'updated') #1e40af 
                            @elseif($log->action == 'deleted') #991b1b 
                            @else #6b7280 @endif;">
                            {{ ucfirst($log->action ?? 'unknown') }}
                        </span>
                        <span style="font-size: 0.75rem; color: #6b7280; white-space: nowrap;">
                            <i class="far fa-clock"></i>
                            {{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y h:i A') }}
                            <span style="color: #9ca3af;">({{ $log->created_at->diffForHumans() }})</span>
                        </span>
                    </div>
                </div>

                <!-- Show Changes if Updated -->
                @if($log->action == 'updated' && isset($log->old_values) && isset($log->new_values))
                    <details style="margin-top: 0.75rem;">
                        <summary style="cursor: pointer; color: #6b7280; font-size: 0.875rem; font-weight: 500;">
                            <i class="fas fa-eye"></i> View Changes
                        </summary>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 0.75rem; background: white; padding: 0.75rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
                            <!-- Old Values -->
                            <div>
                                <h5 style="font-weight: 600; color: #dc2626; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-arrow-left"></i> Before
                                </h5>
                                @foreach($log->old_values as $key => $value)
                                    @if(!in_array($key, ['password', 'remember_token', 'created_at', 'updated_at', 'id']))
                                        <div style="font-size: 0.8rem; color: #4b5563; padding: 0.25rem 0; border-bottom: 1px solid #f3f4f6;">
                                            <span style="font-weight: 500;">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                                            @if(is_array($value))
                                                {{ implode(', ', $value) }}
                                            @elseif($value === null)
                                                <span style="color: #9ca3af;">Not set</span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            
                            <!-- New Values -->
                            <div>
                                <h5 style="font-weight: 600; color: #16a34a; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-arrow-right"></i> After
                                </h5>
                                @foreach($log->new_values as $key => $value)
                                    @if(!in_array($key, ['password', 'remember_token', 'created_at', 'updated_at', 'id']))
                                        <div style="font-size: 0.8rem; color: #4b5563; padding: 0.25rem 0; border-bottom: 1px solid #f3f4f6;">
                                            <span style="font-weight: 500;">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                                            @if(is_array($value))
                                                {{ implode(', ', $value) }}
                                            @elseif($value === null)
                                                <span style="color: #9ca3af;">Not set</span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endif

                @if($log->action == 'created' && isset($log->new_values))
    <details style="margin-top: 0.75rem;">
        <summary style="cursor: pointer; color: #6b7280; font-size: 0.875rem; font-weight: 500;">
            <i class="fas fa-info-circle"></i> View Details
        </summary>
        <div style="margin-top: 0.75rem; background: white; padding: 0.75rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
            @foreach($log->new_values as $key => $value)
                @if(!in_array($key, ['password', 'remember_token', 'created_at', 'updated_at', 'id']))
                    <div style="font-size: 0.8rem; color: #4b5563; padding: 0.25rem 0; border-bottom: 1px solid #f3f4f6;">
                        <span style="font-weight: 500;">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                        @if(is_array($value))
                            @if($key == 'documents')
                                @foreach($value as $doc)
                                    @if(is_array($doc))
                                        <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 0.7rem; margin: 2px;">
                                            {{ $doc['type'] ?? 'Document' }}: {{ $doc['name'] ?? basename($doc['path'] ?? '') }}
                                        </span>
                                    @endif
                                @endforeach
                            @else
                                {{ implode(', ', $value) }}
                            @endif
                        @elseif($value === null)
                            <span style="color: #9ca3af;">Not set</span>
                        @else
                            {{ $value }}
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </details>
@endif
            </div>
        @empty
            <div class="text-center" style="padding: 3rem; color: #6b7280; background: #f9fafb; border-radius: 0.5rem;">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block; color: #d1d5db;"></i>
                <p style="font-size: 1.125rem;">No activity logs found for this admin.</p>
                <p style="font-size: 0.875rem; margin-top: 0.5rem;">Logs will appear when changes are made to this profile.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection