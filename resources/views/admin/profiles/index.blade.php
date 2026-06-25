@extends('layouts.admin')

@section('title', 'Profile Management')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2 class="card-title">
            <i class="fas fa-user-cog" style="color: #3b82f6;"></i>
            Admin Profiles
        </h2>
        <a href="{{ route('admin.profiles.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Admin
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                <tr>
                    <td>
                        @if($admin->profile_picture)
                            <img src="{{ asset('storage/' . $admin->profile_picture) }}" 
                                 alt="Profile" class="profile-img">
                        @else
                            <div class="profile-img" style="background: #e5e7eb; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user" style="color: #9ca3af; font-size: 1.5rem;"></i>
                            </div>
                        @endif
                    </td>
                    <td><strong>{{ $admin->name }}</strong></td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ $admin->phone ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-{{ $admin->admin_type == 'super_admin' ? 'super-admin' : ($admin->admin_type == 'admin' ? 'admin' : 'manager') }}">
                            {{ ucfirst(str_replace('_', ' ', $admin->admin_type)) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $admin->is_active ? 'active' : 'inactive' }}">
                            {{ $admin->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <!-- In the actions column -->
<td>
    <div class="flex gap-2">
        <a href="{{ route('admin.profiles.show', $admin) }}" 
           class="btn btn-primary" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
            <i class="fas fa-eye"></i>
        </a>
        <a href="{{ route('admin.profiles.edit', $admin) }}" 
           class="btn btn-warning" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
            <i class="fas fa-edit"></i>
        </a>
        <a href="{{ route('admin.profiles.logs', $admin) }}" 
           class="btn btn-secondary" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; background: #8b5cf6;">
            <i class="fas fa-history"></i>
        </a>
    </div>
</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.profiles.edit', $admin) }}" 
                               class="btn btn-primary" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.profiles.logs', $admin) }}" 
                               class="btn btn-warning" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
                                <i class="fas fa-history"></i>
                            </a>
                            <form action="{{ route('admin.profiles.destroy', $admin) }}" 
                                  method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection