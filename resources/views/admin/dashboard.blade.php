@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-3">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div class="stat-label">Total Admins</div>
            <div class="stat-value">{{ $totalAdmins }}</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-user-check"></i>
        </div>
        <div>
            <div class="stat-label">Active Admins</div>
            <div class="stat-value">{{ $activeAdmins }}</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-user-times"></i>
        </div>
        <div>
            <div class="stat-label">Inactive Admins</div>
            <div class="stat-value">{{ $inactiveAdmins }}</div>
        </div>
    </div>
</div>

<!-- All Admins Details Table -->
<div class="card">
    <div class="flex-between">
        <h3 class="card-title">
            <i class="fas fa-user-cog" style="color: #3b82f6;"></i>
            All Admin Profiles
        </h3>
        <a href="{{ route('admin.profiles.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Admin
        </a>
    </div>
    
    <div class="table-wrapper" style="overflow-x: auto;">
        <table style="width: 100%; min-width: 1200px;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Type</th>
                    <th>Hobbies</th>
                    <th>Documents</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $index => $admin)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
    @if($admin->profile_picture && Storage::disk('public')->exists($admin->profile_picture))
        <img src="{{ asset('storage/' . $admin->profile_picture) }}" 
             alt="{{ $admin->name }}" 
             class="profile-img" 
             style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid #e5e7eb;">
    @else
        @php
            $colors = [
                'super_admin' => 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)',
                'admin' => 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)',
                'manager' => 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
            ];
            $color = $colors[$admin->admin_type] ?? 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        @endphp
        <div style="width: 50px; height: 50px; background: {{ $color }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #e5e7eb; font-size: 1.2rem; font-weight: 600; color: white; text-transform: uppercase;">
            {{ substr($admin->name, 0, 1) }}
        </div>
    @endif
</td>
                    <td>
                        <strong>{{ $admin->name }}</strong>
                        <br>
                        <span style="font-size: 0.7rem; color: #6b7280;">
                            <i class="far fa-clock"></i> Updated: {{ $admin->updated_at->diffForHumans() }}
                        </span>
                    </td>
                    <td>
                        {{ $admin->email }}
                        <br>
                        <span style="font-size: 0.7rem; color: #6b7280;">
                            <i class="far fa-calendar-alt"></i> Joined: {{ $admin->created_at->format('M d, Y') }}
                        </span>
                    </td>
                    <td>{{ $admin->phone ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-{{ $admin->admin_type == 'super_admin' ? 'super-admin' : ($admin->admin_type == 'admin' ? 'admin' : 'manager') }}">
                            {{ ucfirst(str_replace('_', ' ', $admin->admin_type)) }}
                        </span>
                    </td>
                    <td>
                        @if(!empty($admin->hobbies))
                            <div style="display: flex; flex-wrap: wrap; gap: 2px;">
                                @foreach($admin->hobbies as $hobby)
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 0.65rem; padding: 2px 6px; margin: 1px;">
                                        {{ $hobby }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span style="color: #9ca3af; font-size: 0.8rem;">No hobbies</span>
                        @endif
                    </td>
                    <td>
                        @if(!empty($admin->documents))
                            @php
                                $docCount = count($admin->documents);
                                $docTypes = [];
                                foreach($admin->documents as $doc) {
                                    if (is_array($doc) && isset($doc['type'])) {
                                        $docTypes[] = $doc['type'];
                                    }
                                }
                                $docTypes = array_unique($docTypes);
                            @endphp
                            <div>
                                <span style="color: #10b981; font-size: 0.8rem;">
                                    <i class="fas fa-file"></i> {{ $docCount }} files
                                </span>
                                @if(!empty($docTypes))
                                    <br>
                                    <div style="display: flex; flex-wrap: wrap; gap: 2px; margin-top: 2px;">
                                        @foreach($docTypes as $type)
                                            <span class="badge" style="background: #fef3c7; color: #92400e; font-size: 0.6rem; padding: 1px 5px;">
                                                {{ $type }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <span style="color: #9ca3af; font-size: 0.8rem;">No documents</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $admin->is_active ? 'active' : 'inactive' }}">
                            {{ $admin->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="font-size: 0.75rem; color: #6b7280;">
                        <div>{{ $admin->created_at->format('M d, Y') }}</div>
                        <div style="font-size: 0.65rem;">{{ $admin->created_at->format('h:i A') }}</div>
                    </td>
                    <td>
                        <div class="flex gap-2" style="display: flex; gap: 0.25rem; flex-wrap: wrap;">
                            <a href="{{ route('admin.profiles.show', $admin) }}" 
                               class="btn btn-primary" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; text-decoration: none; border-radius: 0.375rem; display: inline-flex; align-items: center; gap: 0.25rem; background: #3b82f6; color: white; border: none; cursor: pointer;" 
                               title="View Profile">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.profiles.edit', $admin) }}" 
                               class="btn btn-warning" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; text-decoration: none; border-radius: 0.375rem; display: inline-flex; align-items: center; gap: 0.25rem; background: #f59e0b; color: white; border: none; cursor: pointer;" 
                               title="Edit Profile">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.profiles.logs', $admin) }}" 
                               class="btn" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; text-decoration: none; border-radius: 0.375rem; display: inline-flex; align-items: center; gap: 0.25rem; background: #8b5cf6; color: white; border: none; cursor: pointer;" 
                               title="View Logs">
                                <i class="fas fa-history"></i>
                            </a>
                            <form action="{{ route('admin.profiles.destroy', $admin) }}" 
                                  method="POST" onsubmit="return confirm('Are you sure you want to delete this admin?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; border-radius: 0.375rem; display: inline-flex; align-items: center; gap: 0.25rem; background: #ef4444; color: white; border: none; cursor: pointer;" 
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 3rem; color: #6b7280;">
                        <i class="fas fa-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #d1d5db;"></i>
                        <p style="font-size: 1.125rem;">No admins found</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">Click "Add New Admin" to create your first admin profile.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Activities (Optional) -->
@if(isset($recentActivities) && $recentActivities->count() > 0)
<div class="card" style="margin-top: 1.5rem;">
    <h3 class="card-title">
        <i class="fas fa-history" style="color: #8b5cf6;"></i>
        Recent Activities
    </h3>
    
    <div style="max-height: 300px; overflow-y: auto;">
        @foreach($recentActivities as $activity)
            <div class="log-item {{ $activity->action ?? 'updated' }}" style="padding: 0.75rem; border-bottom: 1px solid #f3f4f6; border-left: 4px solid 
                @if($activity->action == 'created') #10b981
                @elseif($activity->action == 'updated') #3b82f6
                @elseif($activity->action == 'deleted') #ef4444
                @else #9ca3af @endif;">
                <div class="flex flex-between">
                    <div>
                        <span style="font-weight: 600;">
                            {{ $activity->admin ? $activity->admin->name : 'System' }}
                        </span>
                        <span style="color: #4b5563;">
                            @if($activity->action == 'created')
                                <span style="color: #10b981;">created</span> a new admin
                            @elseif($activity->action == 'updated')
                                <span style="color: #3b82f6;">updated</span> an admin
                            @elseif($activity->action == 'deleted')
                                <span style="color: #ef4444;">deleted</span> an admin
                            @else
                                performed an action
                            @endif
                        </span>
                    </div>
                    <span style="font-size: 0.75rem; color: #6b7280; white-space: nowrap;">
                        <i class="far fa-clock"></i>
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection