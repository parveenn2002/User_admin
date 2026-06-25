@extends('layouts.admin')

@section('title', 'Edit Admin Profile')

@section('content')
<div class="card">
    <h2 class="card-title">
        <i class="fas fa-user-edit" style="color: #3b82f6;"></i>
        Edit Admin: {{ $admin->name }}
    </h2>
    
    <form action="{{ route('admin.profiles.update', $admin) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-2">
            <!-- Name -->
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            
            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            
            <!-- Phone -->
            <div class="form-group">
                <label class="form-label">Phone *</label>
                <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" class="form-control" required>
                @error('phone') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            
            <!-- Profile Picture -->
            <div class="form-group">
                <label class="form-label">Profile Picture</label>
                @if($admin->profile_picture)
                    <div style="margin-bottom: 0.5rem;">
                        <img src="{{ asset('storage/' . $admin->profile_picture) }}" 
                             alt="Current Profile" class="profile-img-lg">
                    </div>
                @endif
                <input type="file" name="profile_picture" accept="image/*" class="form-control">
                <div class="text-sm text-gray-500 mt-1">Max size: 2MB (JPG, PNG)</div>
                @error('profile_picture') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            
            <!-- Status -->
            <div class="form-group">
                <label class="form-label">Status</label>
                <label class="checkbox-item" style="margin-top: 0.375rem;">
                    <input type="checkbox" name="is_active" value="1" {{ $admin->is_active ? 'checked' : '' }}>
                    Active
                </label>
            </div>
        </div>
        
        <!-- Hobbies (Multiple Checkboxes) -->
        <div class="form-group">
            <label class="form-label">Hobbies (Select multiple)</label>
            <div class="checkbox-grid">
                @php
                    $hobbiesList = ['Reading', 'Writing', 'Coding', 'Gaming', 'Music', 'Sports', 'Photography', 'Painting', 'Traveling'];
                    $userHobbies = old('hobbies', $admin->hobbies ?? []);
                @endphp
                @foreach($hobbiesList as $hobby)
                <label class="checkbox-item">
                    <input type="checkbox" name="hobbies[]" value="{{ $hobby }}"
                           {{ in_array($hobby, $userHobbies) ? 'checked' : '' }}>
                    {{ $hobby }}
                </label>
                @endforeach
            </div>
            @error('hobbies') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        
        <!-- Documents with Checkboxes -->
        <div class="form-group">
            <label class="form-label">Documents (Select and Upload)</label>
            
            <!-- Document Type Checkboxes -->
            <div style="margin-bottom: 1rem;">
                <p style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Select document types to upload:</p>
                <div class="checkbox-grid">
                    @php
                        $docTypes = ['ID Proof', 'Address Proof', 'Education Certificate', 'Experience Letter', 'Passport', 'Driving License', 'Bank Statement', 'Medical Report', 'Other'];
                        $userDocuments = old('documents', $admin->documents ?? []);
                    @endphp
                    @foreach($docTypes as $docType)
                    <label class="checkbox-item">
                        <input type="checkbox" name="document_types[]" value="{{ $docType }}">
                        {{ $docType }}
                    </label>
                    @endforeach
                </div>
                @error('document_types') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            
            <!-- File Upload -->
            <div>
                <label class="form-label">Upload Document Files</label>
                <input type="file" name="documents[]" multiple class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-info-circle"></i> 
                    Upload multiple files (PDF, DOC, DOCX, JPG, PNG) Max: 5MB each
                    <br>
                    <i class="fas fa-info-circle"></i> 
                    Select document types above and upload corresponding files
                </div>
                @error('documents.*') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            
            <!-- Current Documents Display -->
            @if(!empty($admin->documents))
                <div style="margin-top: 1rem; padding: 1rem; background: #f9fafb; border-radius: 0.5rem;">
                    <p style="font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                        <i class="fas fa-file"></i> Current Documents:
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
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
                                <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: white; padding: 0.5rem 0.75rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 0.7rem;">
                                        {{ $docType }}
                                    </span>
                                    <a href="{{ asset('storage/' . $docPath) }}" target="_blank" 
                                       style="color: #3b82f6; text-decoration: none; font-size: 0.875rem;">
                                        <i class="fas fa-file-pdf"></i> {{ $docName }}
                                    </a>
                                    @if($docSize > 0)
                                        <span style="font-size: 0.75rem; color: #6b7280;">
                                            ({{ number_format($docSize / 1024, 1) }} KB)
                                        </span>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i> 
                        Upload new documents to replace existing ones
                    </p>
                </div>
            @endif
        </div>
        
        <div class="flex gap-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Admin
            </button>
        </div>
    </form>
</div>

<!-- JavaScript for file preview -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.querySelector('input[name="documents[]"]');
    const filePreview = document.getElementById('filePreview');
    const fileList = document.getElementById('fileList');
    
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const files = this.files;
            fileList.innerHTML = '';
            
            if (files.length > 0) {
                filePreview.style.display = 'block';
                
                // Get selected document types
                const docTypeCheckboxes = document.querySelectorAll('input[name="document_types[]"]:checked');
                const docTypes = Array.from(docTypeCheckboxes).map(cb => cb.value);
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const fileSize = (file.size / 1024).toFixed(1);
                    const fileType = docTypes[i] || 'Other';
                    
                    const fileItem = document.createElement('div');
                    fileItem.style.cssText = 'display: inline-flex; align-items: center; gap: 0.5rem; background: #f3f4f6; padding: 0.5rem 0.75rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;';
                    fileItem.innerHTML = `
                        <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 0.7rem;">${fileType}</span>
                        <i class="fas fa-file" style="color: #3b82f6;"></i>
                        <span style="font-size: 0.875rem;">${file.name}</span>
                        <span style="font-size: 0.7rem; color: #6b7280;">(${fileSize} KB)</span>
                        <span style="font-size: 0.7rem; color: #10b981;">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    `;
                    fileList.appendChild(fileItem);
                }
            } else {
                filePreview.style.display = 'none';
            }
        });
        
        // Update preview when document types change
        document.querySelectorAll('input[name="document_types[]"]').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                if (fileInput.files.length > 0) {
                    fileInput.dispatchEvent(new Event('change'));
                }
            });
        });
    }
});
</script>
@endsection