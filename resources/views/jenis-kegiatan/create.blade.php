@extends('layouts.app')

@section('title', 'Tambah Jenis Kegiatan')

@push('styles')
<style>
    .form-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin: 1rem auto;
        max-width: 600px;
    }
    
    .form-header {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-radius: 12px 12px 0 0;
        margin: -2rem -2rem 2rem -2rem;
    }
    
    .form-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #ffffff;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        background: #fefefe;
    }
    
    .form-input.error {
        border-color: #ef4444;
        background: #fef2f2;
    }
    
    .form-input.success {
        border-color: #10b981;
        background: #f0fdf4;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }
    
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
    }
    
    .btn-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    
    .btn-secondary {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }
    
    .btn-secondary:hover {
        background: #e5e7eb;
        border-color: #9ca3af;
    }
    
    .validation-message {
        font-size: 0.875rem;
        margin-top: 0.25rem;
        padding: 0.25rem 0;
        transition: all 0.3s ease;
    }
    
    .error-message {
        color: #ef4444;
    }
    
    .success-message {
        color: #10b981;
    }
    
    .info-message {
        color: #6b7280;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .error-list {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .error-list ul {
        list-style-type: disc;
        list-style-position: inside;
        color: #dc2626;
        margin: 0;
        padding: 0;
    }
    
    .error-list li {
        margin-bottom: 0.25rem;
    }
    
    .character-counter {
        text-align: right;
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    
    .character-counter.warning {
        color: #f59e0b;
    }
    
    .character-counter.error {
        color: #ef4444;
    }
    
    @media (max-width: 640px) {
        .form-container {
            margin: 0.5rem;
            padding: 1rem;
        }
        
        .form-header {
            padding: 1rem;
            margin: -1rem -1rem 1.5rem -1rem;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
            margin-bottom: 0.5rem;
        }
        
        .form-input {
            font-size: 16px; /* Prevents zoom on iOS */
        }
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <div class="form-header">
        <h3>
            <i class="fas fa-plus-circle"></i>
            Tambah Jenis Kegiatan
        </h3>
    </div>

    @if ($errors->any())
        <div class="error-list">
            <ul>
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="jenisKegiatanForm" action="{{ route('jenis-kegiatan.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="jeniskegiatan" class="form-label">
                Nama Jenis Kegiatan <span class="text-red-500">*</span>
            </label>
            <input 
                type="text" 
                id="jeniskegiatan"
                name="jeniskegiatan" 
                value="{{ old('jeniskegiatan') }}" 
                class="form-input @error('jeniskegiatan') error @enderror"
                placeholder="Masukkan nama jenis kegiatan"
                required
                maxlength="100"
                aria-describedby="jeniskegiatan-help jeniskegiatan-error"
                aria-invalid="{{ $errors->has('jeniskegiatan') ? 'true' : 'false' }}">
            
            <div id="jeniskegiatan-error" class="validation-message error-message" role="alert" aria-live="polite">
                @error('jeniskegiatan')
                    {{ $message }}
                @enderror
            </div>
            
            <div id="jeniskegiatan-help" class="validation-message info-message">
                Nama jenis kegiatan harus unik dan maksimal 100 karakter
            </div>
            
            <div id="character-counter" class="character-counter">
                0/100 karakter
            </div>
        </div>

        <div class="flex space-x-3 mt-6">
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <i class="fas fa-save"></i>
                <span id="submitText">Simpan</span>
            </button>
            <a href="{{ route('jenis-kegiatan.index') }}" class="btn btn-secondary" id="cancelBtn">
                <i class="fas fa-times"></i>
                <span>Batal</span>
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
class JenisKegiatanForm {
    constructor() {
        this.form = document.getElementById('jenisKegiatanForm');
        this.input = document.getElementById('jeniskegiatan');
        this.errorDiv = document.getElementById('jeniskegiatan-error');
        this.helpDiv = document.getElementById('jeniskegiatan-help');
        this.counterDiv = document.getElementById('character-counter');
        this.submitBtn = document.getElementById('submitBtn');
        this.cancelBtn = document.getElementById('cancelBtn');
        this.isSubmitting = false;
        this.validateTimeout = null;
        
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.showSessionMessages();
        this.updateCharacterCounter();
    }
    
    bindEvents() {
        // Real-time validation and character counter
        this.input.addEventListener('input', (e) => this.handleInput(e));
        this.input.addEventListener('blur', (e) => this.handleBlur(e));
        
        // Form submission
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Cancel confirmation
        this.cancelBtn.addEventListener('click', (e) => this.handleCancel(e));
        
        // Prevent multiple submissions
        this.form.addEventListener('submit', () => {
            this.submitBtn.disabled = true;
            this.submitBtn.innerHTML = '<div class="loading-spinner"></div><span>Menyimpan...</span>';
        });
    }
    
    handleInput(e) {
        this.updateCharacterCounter();
        
        clearTimeout(this.validateTimeout);
        this.validateTimeout = setTimeout(() => {
            this.validateInput(e.target.value);
        }, 300);
    }
    
    handleBlur(e) {
        const value = e.target.value.trim();
        if (value !== e.target.value) {
            e.target.value = value;
            this.updateCharacterCounter();
        }
        this.validateInput(value);
    }
    
    updateCharacterCounter() {
        const length = this.input.value.length;
        const maxLength = 100;
        
        this.counterDiv.textContent = `${length}/${maxLength} karakter`;
        
        if (length > maxLength * 0.9) {
            this.counterDiv.className = 'character-counter error';
        } else if (length > maxLength * 0.8) {
            this.counterDiv.className = 'character-counter warning';
        } else {
            this.counterDiv.className = 'character-counter';
        }
    }
    
    validateInput(value) {
        const validation = this.validateJenisKegiatan(value);
        
        if (validation.valid) {
            this.showSuccess();
        } else {
            this.showError(validation.message);
        }
    }
    
    validateJenisKegiatan(value) {
        if (!value || value.trim() === '') {
            return { valid: false, message: 'Nama jenis kegiatan tidak boleh kosong' };
        }
        
        if (value.length < 3) {
            return { valid: false, message: 'Nama jenis kegiatan minimal 3 karakter' };
        }
        
        if (value.length > 100) {
            return { valid: false, message: 'Nama jenis kegiatan maksimal 100 karakter' };
        }
        
        // Check for valid characters (letters, numbers, spaces, and common punctuation)
        const validPattern = /^[a-zA-Z0-9\s\-_.,()&]+$/;
        if (!validPattern.test(value)) {
            return { valid: false, message: 'Nama jenis kegiatan hanya boleh berisi huruf, angka, spasi, dan tanda baca umum' };
        }
        
        // Check for consecutive spaces
        if (value.includes('  ')) {
            return { valid: false, message: 'Tidak boleh ada spasi berurutan' };
        }
        
        return { valid: true };
    }
    
    showError(message) {
        this.input.classList.add('error');
        this.input.classList.remove('success');
        this.errorDiv.textContent = message;
        this.errorDiv.className = 'validation-message error-message';
        this.input.setAttribute('aria-invalid', 'true');
    }
    
    showSuccess() {
        this.input.classList.add('success');
        this.input.classList.remove('error');
        this.errorDiv.textContent = '';
        this.input.setAttribute('aria-invalid', 'false');
    }
    
    handleCancel(e) {
        const hasChanges = this.input.value.trim() !== (this.input.defaultValue || '');
        
        if (hasChanges) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Batalkan Perubahan?',
                text: 'Data yang sudah diinput akan hilang. Yakin ingin membatalkan?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Lanjut Edit',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = this.cancelBtn.href;
                }
            });
        }
    }
    
    handleSubmit(e) {
        if (this.isSubmitting) {
            e.preventDefault();
            return;
        }
        
        const jenisKegiatan = this.input.value.trim();
        const validation = this.validateJenisKegiatan(jenisKegiatan);
        
        if (!validation.valid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: validation.message,
                confirmButtonColor: '#4f46e5'
            });
            this.resetSubmitButton();
            return;
        }
        
        // Show confirmation dialog
        e.preventDefault();
        
        Swal.fire({
            title: 'Konfirmasi Simpan',
            html: `
                <div class="text-left">
                    <p class="mb-2">Apakah Anda yakin ingin menyimpan jenis kegiatan ini?</p>
                    <div class="bg-gray-50 p-3 rounded border-l-4 border-blue-500">
                        <strong>Nama:</strong> ${jenisKegiatan}
                    </div>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                this.isSubmitting = true;
                
                // Show loading
                Swal.fire({
                    title: 'Menyimpan Data',
                    text: 'Sedang memproses data jenis kegiatan...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit form
                this.form.submit();
                
                // Reset after timeout (fallback)
                setTimeout(() => {
                    this.resetSubmitButton();
                }, 30000);
            } else {
                this.resetSubmitButton();
            }
        });
    }
    
    resetSubmitButton() {
        this.isSubmitting = false;
        this.submitBtn.disabled = false;
        this.submitBtn.innerHTML = '<i class="fas fa-save"></i><span>Simpan</span>';
    }
    
    showSessionMessages() {
        // Show success message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#4f46e5',
                timer: 3000,
                timerProgressBar: true
            });
        @endif
        
        // Show error message
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#4f46e5'
            });
        @endif
        
        // Show validation errors as toast
        @if($errors->any())
            const errors = @json($errors->all());
            let errorText = errors.join('\n');
            
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: errorText,
                confirmButtonColor: '#4f46e5'
            });
        @endif
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    new JenisKegiatanForm();
});

// Prevent accidental page refresh
window.addEventListener('beforeunload', function(e) {
    const input = document.getElementById('jeniskegiatan');
    const hasChanges = input && input.value.trim() !== (input.defaultValue || '');
    
    if (hasChanges) {
        e.preventDefault();
        e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?';
    }
});
</script>
@endpush