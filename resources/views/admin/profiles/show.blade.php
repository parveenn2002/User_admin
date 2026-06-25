@extends('layouts.admin')

@section('title', 'View Profile')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2 class="card-title">
            <i class="fas fa-user-circle" style="color: #3b82f6;"></i>
            Profile Details: {{ $admin->name }}
        </h2>
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <a href="{{ route('admin.profiles.edit', $admin) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; margin-top: 1.5rem;">
        <!-- Left Column - Profile Picture -->
        <div style="text-align: center;">
            @if($admin->profile_picture)
                <img src="{{ asset('storage/' . $admin->profile_picture) }}" 
                     alt="Profile" class="profile-img-lg" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; margin: 0 auto;">
            @else
                <div style="width: 200px; height: 200px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="fas fa-user" style="font-size: 5rem; color: #9ca3af;"></i>
                </div>
            @endif
            
            <div style="margin-top: 1rem;">
                <span class="badge badge-{{ $admin->admin_type == 'super_admin' ? 'super-admin' : ($admin->admin_type == 'admin' ? 'admin' : 'manager') }}" 
                      style="font-size: 1rem; padding: 0.5rem 1rem;">
                    {{ ucfirst(str_replace('_', ' ', $admin->admin_type)) }}
                </span>
                <span class="badge badge-{{ $admin->is_active ? 'active' : 'inactive' }}" 
                      style="font-size: 1rem; padding: 0.5rem 1rem; margin-left: 0.5rem;">
                    {{ $admin->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>

        <!-- Right Column - Details -->
        <div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Full Name</label>
                    <p style="font-size: 1.125rem; font-weight: 500; color: #1f2937; margin-top: 0.25rem;">
                        {{ $admin->name }}
                    </p>
                </div>
                <div>
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Email Address</label>
                    <p style="font-size: 1.125rem; font-weight: 500; color: #1f2937; margin-top: 0.25rem;">
                        {{ $admin->email }}
                    </p>
                </div>
                <div>
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Phone Number</label>
                    <p style="font-size: 1.125rem; font-weight: 500; color: #1f2937; margin-top: 0.25rem;">
                        {{ $admin->phone ?? 'N/A' }}
                    </p>
                </div>
                <div>
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Admin Type</label>
                    <p style="font-size: 1.125rem; font-weight: 500; color: #1f2937; margin-top: 0.25rem;">
                        {{ ucfirst(str_replace('_', ' ', $admin->admin_type)) }}
                    </p>
                </div>
                <div style="grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Hobbies</label>
                    <div style="margin-top: 0.5rem;">
                        @if(!empty($admin->hobbies))
                            @foreach($admin->hobbies as $hobby)
                                <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.375rem 0.75rem; margin: 0.25rem; display: inline-block;">
                                    <i class="fas fa-heart" style="color: #ef4444;"></i> {{ $hobby }}
                                </span>
                            @endforeach
                        @else
                            <span style="color: #9ca3af;">No hobbies listed</span>
                        @endif
                    </div>
                </div>
                <div style="grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Documents</label>
                    <div style="margin-top: 0.5rem;">
                        @if(!empty($admin->documents))
                            @foreach($admin->documents as $doc)
                                @php
                                    // Handle both array and string formats
                                    if (is_array($doc)) {
                                        $docPath = $doc['path'] ?? '';
                                        $docType = $doc['type'] ?? 'Document';
                                        $docName = $doc['name'] ?? basename($docPath);
                                        $docSize = $doc['size'] ?? 0;
                                    } else {
                                        $docPath = $doc;
                                        $docType = 'Document';
                                        $docName = basename($doc);
                                        $docSize = 0;
                                    }
                                @endphp
                                @if($docPath)
                                    <a href="{{ asset('storage/' . $docPath) }}" target="_blank" 
                                       style="display: inline-block; background: #f3f4f6; padding: 0.5rem 1rem; border-radius: 0.375rem; margin: 0.25rem; text-decoration: none; color: #3b82f6; border: 1px solid #e5e7eb;">
                                        <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 0.7rem; margin-right: 0.5rem;">
                                            <i class="fas fa-tag"></i> {{ $docType }}
                                        </span>
                                        <i class="fas fa-file-pdf" style="color: #ef4444;"></i> 
                                        {{ $docName }}
                                        @if($docSize > 0)
                                            <span style="font-size: 0.7rem; color: #6b7280;">
                                                ({{ number_format($docSize / 1024, 1) }} KB)
                                            </span>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        @else
                            <span style="color: #9ca3af;">No documents uploaded</span>
                        @endif
                    </div>
                </div>
                <div style="grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Account Created</label>
                    <p style="font-size: 1.125rem; font-weight: 500; color: #1f2937; margin-top: 0.25rem;">
                        {{ $admin->created_at->format('F d, Y h:i A') }}
                        <span style="font-size: 0.875rem; color: #6b7280; font-weight: 400;">
                            ({{ $admin->created_at->diffForHumans() }})
                        </span>
                    </p>
                </div>
                <div style="grid-column: span 2;">
                    <label style="font-size: 0.875rem; font-weight: 600; color: #6b7280;">Last Updated</label>
                    <p style="font-size: 1.125rem; font-weight: 500; color: #1f2937; margin-top: 0.25rem;">
                        {{ $admin->updated_at->format('F d, Y h:i A') }}
                        <span style="font-size: 0.875rem; color: #6b7280; font-weight: 400;">
                            ({{ $admin->updated_at->diffForHumans() }})
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Logs Section -->
    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: #1f2937; margin-bottom: 1rem;">
            <i class="fas fa-history" style="color: #8b5cf6;"></i> Activity Logs
        </h3>
        
        @php
            $logs = App\Models\ActivityLog::where('model_type', 'Admin')
                           ->where('model_id', $admin->id)
                           ->with('admin')
                           ->latest()
                           ->limit(5)
                           ->get();
        @endphp
        
        @forelse($logs as $log)
            <div class="log-item {{ $log->action ?? 'updated' }}" style="margin-bottom: 0.5rem;">
                <div class="flex flex-between">
                    <div>
                        <span style="font-weight: 600;">
                            {{ $log->admin ? $log->admin->name : 'System' }}
                        </span>
                        <span style="color: #4b5563;">
                            @if($log->action == 'created')
                                created this profile
                            @elseif($log->action == 'updated')
                                updated this profile
                            @elseif($log->action == 'deleted')
                                deleted this profile
                            @else
                                performed an action
                            @endif
                        </span>
                    </div>
                    <span style="font-size: 0.75rem; color: #6b7280;">
                        <i class="far fa-clock"></i>
                        {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                    </span>
                </div>
                @if(isset($log->old_values) && isset($log->new_values))
                    <details style="margin-top: 0.5rem;">
                        <summary style="cursor: pointer; color: #6b7280; font-size: 0.875rem;">
                            <i class="fas fa-eye"></i> View changes
                        </summary>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 0.5rem; background: #f9fafb; padding: 0.75rem; border-radius: 0.375rem;">
                            <div>
                                <strong style="color: #374151; font-size: 0.875rem;">Old Values</strong>
                                @foreach($log->old_values as $key => $value)
                                    @if(!in_array($key, ['password', 'remember_token', 'created_at', 'updated_at']))
                                        <div style="font-size: 0.8rem; color: #4b5563; margin-top: 0.25rem;">
                                            <span style="font-weight: 500;">{{ ucfirst($key) }}:</span>
                                            {{ is_array($value) ? implode(', ', $value) : $value }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div>
                                <strong style="color: #374151; font-size: 0.875rem;">New Values</strong>
                                @foreach($log->new_values as $key => $value)
                                    @if(!in_array($key, ['password', 'remember_token', 'created_at', 'updated_at']))
                                        <div style="font-size: 0.8rem; color: #4b5563; margin-top: 0.25rem;">
                                            <span style="font-weight: 500;">{{ ucfirst($key) }}:</span>
                                            {{ is_array($value) ? implode(', ', $value) : $value }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endif
            </div>
        @empty
            <div style="text-align: center; padding: 1rem; color: #6b7280;">
                No activity logs available
            </div>
        @endforelse
        
        <div style="margin-top: 1rem;">
            <a href="{{ route('admin.profiles.logs', $admin) }}" class="btn btn-secondary" style="background: #8b5cf6;">
                <i class="fas fa-history"></i> View All Logs
            </a>
        </div>
    </div>
</div>
@endsection