<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        // Redirect to dashboard instead of showing index
        return redirect()->route('admin.dashboard');
    }

    public function create()
    {
        return view('admin.profiles.create');
    }

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'phone' => 'required|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'hobbies' => 'nullable|array',
            'document_types' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        // Handle Profile Picture
        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $profilePicturePath = $image->storeAs('profiles', $imageName, 'public');
        }

        // Handle Documents with Types
        $documentPaths = [];
        $documentTypes = $request->document_types ?? [];
        
        if ($request->hasFile('documents')) {
            $docFiles = $request->file('documents');
            foreach ($docFiles as $index => $doc) {
                $docName = time() . '_' . uniqid() . '_' . $doc->getClientOriginalName();
                $docPath = $doc->storeAs('documents', $docName, 'public');
                
                $documentPaths[] = [
                    'path' => $docPath,
                    'type' => $documentTypes[$index] ?? 'Other',
                    'name' => $doc->getClientOriginalName(),
                    'size' => $doc->getSize(),
                ];
            }
        }

        // Create admin with default values
        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make('password123'),
            'admin_type' => 'admin',
            'profile_picture' => $profilePicturePath,
            'hobbies' => $request->hobbies ?? [],
            'documents' => $documentPaths,
            'is_active' => true,
        ]);

        // Log the activity
        if (Auth::guard('admin')->check()) {
            ActivityLog::create([
                'admin_id' => Auth::guard('admin')->id(),
                'action' => 'created',
                'model_type' => 'Admin',
                'model_id' => $admin->id,
                'new_values' => $admin->getAttributes(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        // Redirect to dashboard with success message
        return redirect()->route('admin.dashboard')
            ->with('success', '✅ Admin profile created successfully!<br> 
                    <strong>Name:</strong> ' . $admin->name . '<br> 
                    <strong>Email:</strong> ' . $admin->email . '<br> 
                    <strong>Default Password:</strong> password123');
    }

    public function show(Admin $admin)
    {
        return view('admin.profiles.show', compact('admin'));
    }

    public function edit(Admin $admin)
    {
        return view('admin.profiles.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'phone' => 'required|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'hobbies' => 'nullable|array',
            'document_types' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            'is_active' => 'nullable|boolean',
        ]);

        // Get old values for logging
        $oldValues = $admin->getAttributes();

        // Handle Profile Picture
        if ($request->hasFile('profile_picture')) {
            if ($admin->profile_picture) {
                Storage::disk('public')->delete($admin->profile_picture);
            }
            
            $image = $request->file('profile_picture');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $profilePicturePath = $image->storeAs('profiles', $imageName, 'public');
            $admin->profile_picture = $profilePicturePath;
        }

        // Handle Documents with Types
        $documentPaths = [];
        $documentTypes = $request->document_types ?? [];
        
        if ($request->hasFile('documents')) {
            // Delete old documents
            if (!empty($admin->documents)) {
                foreach ($admin->documents as $oldDoc) {
                    if (is_array($oldDoc) && isset($oldDoc['path'])) {
                        Storage::disk('public')->delete($oldDoc['path']);
                    } elseif (is_string($oldDoc)) {
                        Storage::disk('public')->delete($oldDoc);
                    }
                }
            }
            
            // Upload new documents with types
            $docFiles = $request->file('documents');
            foreach ($docFiles as $index => $doc) {
                $docName = time() . '_' . uniqid() . '_' . $doc->getClientOriginalName();
                $docPath = $doc->storeAs('documents', $docName, 'public');
                
                $documentPaths[] = [
                    'path' => $docPath,
                    'type' => $documentTypes[$index] ?? 'Other',
                    'name' => $doc->getClientOriginalName(),
                    'size' => $doc->getSize(),
                ];
            }
        } else {
            // Keep existing documents if no new files uploaded
            $documentPaths = $admin->documents ?? [];
        }

        // Update admin fields
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->phone = $validated['phone'];
        $admin->hobbies = $request->hobbies ?? [];
        $admin->documents = $documentPaths;
        $admin->is_active = $request->has('is_active');
        
        $admin->save();

        // Log the activity
        if (Auth::guard('admin')->check()) {
            $newValues = $admin->getAttributes();
            ActivityLog::create([
                'admin_id' => Auth::guard('admin')->id(),
                'action' => 'updated',
                'model_type' => 'Admin',
                'model_id' => $admin->id,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        // Redirect to dashboard with success message
        return redirect()->route('admin.dashboard')
            ->with('success', '✅ Admin profile updated successfully!<br> 
                    <strong>Name:</strong> ' . $admin->name . '<br> 
                    <strong>Email:</strong> ' . $admin->email);
    }

    public function destroy(Admin $admin)
    {
        // Delete associated files
        if ($admin->profile_picture) {
            Storage::disk('public')->delete($admin->profile_picture);
        }
        if (!empty($admin->documents)) {
            foreach ($admin->documents as $doc) {
                if (is_array($doc) && isset($doc['path'])) {
                    Storage::disk('public')->delete($doc['path']);
                } elseif (is_string($doc)) {
                    Storage::disk('public')->delete($doc);
                }
            }
        }

        $adminName = $admin->name;
        $admin->delete();

        // Redirect to dashboard with success message
        return redirect()->route('admin.dashboard')
            ->with('success', '✅ Admin profile deleted successfully!<br> 
                    <strong>Name:</strong> ' . $adminName);
    }

    public function showLogs(Admin $admin)
    {
        $logs = ActivityLog::where('model_type', 'Admin')
                           ->where('model_id', $admin->id)
                           ->with('admin')
                           ->latest()
                           ->get();
        return view('admin.profiles.logs', compact('admin', 'logs'));
    }
}