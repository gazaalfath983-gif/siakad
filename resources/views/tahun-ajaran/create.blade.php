<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tahun Ajaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        /* Base Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
        }
        
        /* Components */
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 650px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 1.5rem 2rem;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
        
        .form-container {
            padding: 2rem;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            color: #374151;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #d1d5db;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 1rem;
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
        
        /* Validation Messages */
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
        
        /* Buttons */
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
        
        /* Checkbox */
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }
        
        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid #d1d5db;
            accent-color: #4f46e5;
            margin-top: 0.125rem;
        }
        
        .checkbox-label {
            color: #374151;
            line-height: 1.5;
        }
        
        /* Preview Card */
        .preview-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 1px solid #0ea5e9;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
            display: none;
        }
        
        .preview-card.show {
            display: block;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .preview-card h4 {
            color: #0369a1;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .preview-card .year-display {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 0.5rem;
        }
        
        .preview-card .semester-info {
            font-size: 0.875rem;
            color: #0369a1;
            display: block;
            margin-bottom: 0.25rem;
        }
        
        /* Footer */
        .footer {
            background: #f9fafb;
            padding: 1.5rem 2rem;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 0.875rem;
            border-bottom-left-radius: 16px;
            border-bottom-right-radius: 16px;
        }
        
        /* Logo */
        .logo {
            font-weight: 700;
            color: #4f46e5;
            font-size: 1.25rem;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 640px) {
            body {
                padding: 1rem;
            }
            
            .card {
                margin: 0;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
                margin-bottom: 0.5rem;
            }
            
            .form-input {
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
        }
        
        /* Focus styles for accessibility */
        .btn:focus-visible,
        .form-input:focus-visible,
        input[type="checkbox"]:focus-visible {
            outline: 2px solid #4f46e5;
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <div class="logo">
        <i class="fas fa-graduation-cap mr-2"></i>Sistem Akademik
    </div>
    
    <div class="card">
        <div class="header">
            <h1 class="text-2xl font-bold">
                <i class="fas fa-calendar-plus mr-2"></i>Tambah Tahun Ajaran
            </h1>
            <p class="text-indigo-100 mt-1">Form untuk menambahkan tahun ajaran baru</p>
        </div>
        
        <div class="form-container">
            <form id="tahunAjaranForm" action="{{ route('tahun-ajaran.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="tahunajaran" class="form-label">
                        Tahun Ajaran <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="tahunajaran" 
                        name="tahunajaran" 
                        class="form-input @error('tahunajaran') error @enderror" 
                        value="{{ old('tahunajaran') }}" 
                        placeholder="Contoh: 2023/2024" 
                        required
                        aria-describedby="tahunajaran-help tahunajaran-error"
                        aria-invalid="{{ $errors->has('tahunajaran') ? 'true' : 'false' }}"
                        autocomplete="off">
                    
                    <div id="tahunajaran-error" class="validation-message error-message" role="alert" aria-live="polite">
                        @error('tahunajaran')
                            {{ $message }}
                        @enderror
                    </div>
                    
                    <div id="tahunajaran-help" class="validation-message info-message">
                        Format: Tahun mulai/Tahun akhir (contoh: 2023/2024)
                    </div>
                    
                    <!-- Preview Card -->
                    <div id="preview-card" class="preview-card">
                        <h4><i class="fas fa-eye mr-1"></i>Preview Tahun Ajaran</h4>
                        <div id="year-display" class="year-display"></div>
                        <small id="semester-ganjil" class="semester-info"></small>
                        <small id="semester-genap" class="semester-info"></small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="checkbox-container">
                        <input 
                            type="checkbox" 
                            id="status" 
                            name="status" 
                            value="1" 
                            {{ old('status') ? 'checked' : '' }}
                            aria-describedby="status-help">
                        <div>
                            <label for="status" class="checkbox-label">
                                Jadikan tahun ajaran aktif
                            </label>
                            <div id="status-help" class="validation-message info-message">
                                Jika dicentang, tahun ajaran lain akan otomatis dinonaktifkan.
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-8">
                    <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        <span id="submitText">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
        
        <div class="footer">
            <p>© 2024 Sistem Akademik. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Academic Year Form Handler
        class AcademicYearForm {
            constructor() {
                this.form = document.getElementById('tahunAjaranForm');
                this.input = document.getElementById('tahunajaran');
                this.errorDiv = document.getElementById('tahunajaran-error');
                this.helpDiv = document.getElementById('tahunajaran-help');
                this.previewCard = document.getElementById('preview-card');
                this.submitBtn = document.getElementById('submitBtn');
                this.isSubmitting = false;
                this.validateTimeout = null;
                
                this.init();
            }
            
            init() {
                this.bindEvents();
                this.showSessionMessages();
            }
            
            bindEvents() {
                // Real-time validation
                this.input.addEventListener('input', (e) => this.handleInput(e));
                this.input.addEventListener('blur', (e) => this.handleBlur(e));
                
                // Form submission
                this.form.addEventListener('submit', (e) => this.handleSubmit(e));
                
                // Prevent multiple submissions
                this.form.addEventListener('submit', () => {
                    this.submitBtn.disabled = true;
                    this.submitBtn.innerHTML = '<div class="loading-spinner"></div><span>Menyimpan...</span>';
                });
            }
            
            handleInput(e) {
                clearTimeout(this.validateTimeout);
                this.validateTimeout = setTimeout(() => {
                    this.validateInput(e.target.value);
                }, 500);
            }
            
            handleBlur(e) {
                const value = e.target.value.trim();
                if (value) {
                    const formatted = this.formatAcademicYear(value);
                    if (formatted !== value) {
                        e.target.value = formatted;
                        this.showMessage(`Format diubah menjadi: ${formatted}`, 'info');
                    }
                    this.validateInput(formatted);
                }
            }
            
            formatAcademicYear(value) {
                // Remove any non-digit and non-slash characters
                value = value.replace(/[^\d\/]/g, '');
                
                if (value.includes('/')) {
                    const parts = value.split('/');
                    if (parts.length === 2) {
                        const first = parseInt(parts[0]);
                        const second = parseInt(parts[1]);
                        
                        if (!isNaN(first) && !isNaN(second)) {
                            if (second !== first + 1) {
                                return `${first}/${first + 1}`;
                            }
                            return `${first}/${second}`;
                        }
                    }
                } else if (value.length === 4) {
                    const year = parseInt(value);
                    if (!isNaN(year)) {
                        return `${year}/${year + 1}`;
                    }
                }
                
                return value;
            }
            
            validateInput(value) {
                const validation = this.validateAcademicYear(value);
                
                if (validation.valid) {
                    this.showSuccess();
                    this.showPreview(value);
                } else {
                    this.showError(validation.message);
                    this.hidePreview();
                }
            }
            
            validateAcademicYear(value) {
                if (!value) {
                    return { valid: false, message: 'Tahun ajaran tidak boleh kosong' };
                }
                
                const regex = /^(\d{4})\/(\d{4})$/;
                const match = value.match(regex);
                
                if (!match) {
                    return { valid: false, message: 'Format harus YYYY/YYYY (contoh: 2023/2024)' };
                }
                
                const [, startYear, endYear] = match;
                const start = parseInt(startYear);
                const end = parseInt(endYear);
                
                if (end !== start + 1) {
                    return { valid: false, message: 'Tahun akhir harus satu tahun setelah tahun mulai' };
                }
                
                const currentYear = new Date().getFullYear();
                if (start < 2000 || start > currentYear + 10) {
                    return { valid: false, message: 'Tahun mulai harus antara 2000 dan ' + (currentYear + 10) };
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
                this.errorDiv.textContent = 'Format tahun ajaran valid';
                this.errorDiv.className = 'validation-message success-message';
                this.input.setAttribute('aria-invalid', 'false');
            }
            
            showMessage(message, type = 'info') {
                this.errorDiv.textContent = message;
                this.errorDiv.className = `validation-message ${type}-message`;
            }
            
            showPreview(academicYear) {
                const [startYear, endYear] = academicYear.split('/');
                
                document.getElementById('year-display').textContent = academicYear;
                document.getElementById('semester-ganjil').textContent = 
                    `Semester Ganjil: Juli - Desember ${startYear}`;
                document.getElementById('semester-genap').textContent = 
                    `Semester Genap: Januari - Juni ${endYear}`;
                
                this.previewCard.classList.add('show');
            }
            
            hidePreview() {
                this.previewCard.classList.remove('show');
            }
            
            handleSubmit(e) {
                if (this.isSubmitting) {
                    e.preventDefault();
                    return;
                }
                
                const academicYear = this.input.value.trim();
                const validation = this.validateAcademicYear(academicYear);
                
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
                
                this.isSubmitting = true;
                
                // Show loading
                Swal.fire({
                    title: 'Menyimpan Data',
                    text: 'Sedang memproses data tahun ajaran...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Reset after 30 seconds (fallback)
                setTimeout(() => {
                    this.resetSubmitButton();
                }, 30000);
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
                        confirmButtonColor: '#4f46e5'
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
            }
        }
        
        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            new AcademicYearForm();
        });
        
        // Prevent accidental page refresh
        window.addEventListener('beforeunload', function(e) {
            const form = document.getElementById('tahunAjaranForm');
            const inputs = form.querySelectorAll('input');
            let hasChanges = false;
            
            inputs.forEach(input => {
                if (input.type === 'checkbox') {
                    if (input.checked !== input.defaultChecked) hasChanges = true;
                } else {
                    if (input.value !== input.defaultValue) hasChanges = true;
                }
            });
            
            if (hasChanges) {
                e.preventDefault();
                e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?';
            }
        });
    </script>
</body>
</html>