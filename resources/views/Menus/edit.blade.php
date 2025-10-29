@extends('layouts.app')

@section('content')
<div class="form-container">
    {{-- Header --}}
    <div class="form-header">
        <div class="header-left">
            <a href="{{ route('menus.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="form-title">Edit Menu</h1>
                <p class="form-subtitle">Perbarui informasi menu</p>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" id="menuForm">
            @csrf
            @method('PUT')

            <div class="form-grid">
                {{-- Left Column --}}
                <div class="form-left">
                    {{-- Nama Menu --}}
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-utensils"></i>
                            Nama Menu
                            <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nama" 
                            value="{{ old('nama', $menu->nama) }}" 
                            class="form-input @error('nama') is-invalid @enderror"
                            placeholder="Contoh: Nasi Goreng Special"
                            required
                        >
                        @error('nama')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-money-bill-wave"></i>
                            Harga
                            <span class="required">*</span>
                        </label>
                        <div class="input-with-prefix">
                            <span class="input-prefix">Rp</span>
                            <input 
                                type="number" 
                                name="harga" 
                                value="{{ old('harga', $menu->harga) }}" 
                                class="form-input with-prefix @error('harga') is-invalid @enderror"
                                placeholder="0"
                                min="0"
                                step="1000"
                                required
                                id="hargaInput"
                            >
                        </div>
                        <small class="form-hint">Harga dalam Rupiah</small>
                        <div class="price-preview" id="pricePreview"></div>
                        @error('harga')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    

                {{-- Right Column - Image Upload --}}
                <div class="form-right">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-image"></i>
                            Foto Menu
                        </label>
                        
                        <div class="image-upload-container">
                            <div class="image-preview" id="imagePreview">
                                @if($menu->foto)
                                    <img src="{{ asset('storage/' . $menu->foto) }}" alt="Preview" id="previewImage">
                                    <div class="image-overlay">
                                        <button type="button" class="btn-change-image" onclick="document.getElementById('fotoInput').click()">
                                            <i class="fas fa-camera"></i>
                                            Ubah Foto
                                        </button>
                                    </div>
                                @else
                                    <div class="no-image-placeholder" id="placeholder">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Upload Foto Menu</p>
                                        <small>PNG, JPG atau JPEG (Max. 2MB)</small>
                                    </div>
                                @endif
                            </div>
                            
                            <input 
                                type="file" 
                                name="foto" 
                                id="fotoInput"
                                class="file-input"
                                accept="image/png,image/jpeg,image/jpg"
                                onchange="previewFile(this)"
                            >
                            
                            <button type="button" class="btn-upload" onclick="document.getElementById('fotoInput').click()">
                                <i class="fas fa-upload"></i>
                                {{ $menu->foto ? 'Ganti Foto' : 'Pilih Foto' }}
                            </button>
                            
                            @if($menu->foto)
                                <button type="button" class="btn-remove" id="removeImageBtn">
                                    <i class="fas fa-trash"></i>
                                    Hapus Foto
                                </button>
                            @endif
                        </div>

                        @error('foto')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Info Card --}}
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Tips</h4>
                        <ul>
                            <li>Gunakan foto dengan pencahayaan yang baik</li>
                            <li>Pastikan makanan terlihat jelas dan menarik</li>
                            <li>Ukuran gambar maksimal 2MB</li>
                            <li>Format yang didukung: JPG, PNG, JPEG</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="form-actions">
                <a href="{{ route('menus.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header */
    .form-header {
        margin-bottom: 30px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .btn-back {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: white;
        border: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
        transform: translateX(-3px);
    }

    .form-title {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .form-subtitle {
        color: #64748b;
        font-size: 14px;
        margin: 5px 0 0 0;
    }

    /* Form Card */
    .form-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .form-grid {
        display: inline;
        /* grid-template-columns: 1fr 400px; */
        gap: 40px;
        margin-bottom: 30px;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .form-label i {
        color: #667eea;
    }

    .required {
        color: #ef4444;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-input.is-invalid,
    .form-textarea.is-invalid {
        border-color: #ef4444;
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    /* Input with Prefix */
    .input-with-prefix {
        position: relative;
    }

    .input-prefix {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-weight: 600;
        z-index: 1;
    }

    .form-input.with-prefix {
        padding-left: 45px;
    }

    .form-hint {
        display: block;
        color: #94a3b8;
        font-size: 13px;
        margin-top: 8px;
    }

    .price-preview {
        margin-top: 10px;
        padding: 12px;
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        border-radius: 10px;
        font-weight: 600;
        color: #667eea;
        font-size: 18px;
        display: none;
    }

    /* Radio Group */
    .radio-group {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .radio-card {
        position: relative;
        cursor: pointer;
    }

    .radio-card input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .radio-content {
        padding: 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        background: white;
    }

    .radio-content i {
        font-size: 24px;
        color: #94a3b8;
        transition: all 0.3s ease;
    }

    .radio-content span {
        font-weight: 600;
        color: #64748b;
        transition: all 0.3s ease;
    }

    .radio-card input[type="radio"]:checked + .radio-content {
        border-color: #667eea;
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
    }

    .radio-card input[type="radio"]:checked + .radio-content i {
        color: #667eea;
    }

    .radio-card input[type="radio"]:checked + .radio-content span {
        color: #667eea;
    }

    /* Image Upload */
    .image-upload-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .image-preview {
        width: 100%;
        height: 300px;
        border: 3px dashed #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        background: #f8fafc;
        transition: all 0.3s ease;
    }

    .image-preview:hover {
        border-color: #667eea;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-preview:hover .image-overlay {
        opacity: 1;
    }

    .btn-change-image {
        padding: 12px 24px;
        background: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-change-image:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .no-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        text-align: center;
    }

    .no-image-placeholder i {
        font-size: 60px;
        margin-bottom: 15px;
        color: #cbd5e1;
    }

    .no-image-placeholder p {
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .no-image-placeholder small {
        font-size: 13px;
    }

    .file-input {
        display: none;
    }

    .btn-upload,
    .btn-remove {
        width: 100%;
        padding: 12px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-upload {
        color: #667eea;
        border-color: #667eea;
    }

    .btn-upload:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-remove {
        color: #ef4444;
        border-color: #ef4444;
    }

    .btn-remove:hover {
        background: #ef4444;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Info Card */
    .info-card {
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        border-radius: 16px;
        padding: 20px;
        margin-top: 20px;
    }

    .info-card h4 {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #667eea;
        font-size: 16px;
        margin-bottom: 15px;
    }

    .info-card ul {
        margin: 0;
        padding-left: 20px;
    }

    .info-card li {
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
    }

    /* Error Message */
    .error-message {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #ef4444;
        font-size: 13px;
        margin-top: 8px;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        padding-top: 30px;
        border-top: 2px solid #f1f5f9;
    }

    .btn-cancel,
    .btn-submit {
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-cancel {
        background: white;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .btn-cancel:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    /* Responsive */
    @media (max-width: 968px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 25px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Price preview
    const hargaInput = document.getElementById('hargaInput');
    const pricePreview = document.getElementById('pricePreview');

    if (hargaInput) {
        // Show initial price if exists
        if (hargaInput.value) {
            updatePricePreview(hargaInput.value);
        }

        hargaInput.addEventListener('input', function() {
            updatePricePreview(this.value);
        });
    }

    function updatePricePreview(value) {
        if (value && value > 0) {
            const formatted = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value);
            pricePreview.textContent = formatted;
            pricePreview.style.display = 'block';
        } else {
            pricePreview.style.display = 'none';
        }
    }

    // Image preview
    function previewFile(input) {
        const file = input.files[0];
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('placeholder');

        if (file) {
            // Validate file size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB');
                input.value = '';
                return;
            }

            // Validate file type
            if (!file.type.match('image/(png|jpeg|jpg)')) {
                alert('Format file tidak didukung! Gunakan PNG, JPG, atau JPEG');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" id="previewImage">
                    <div class="image-overlay">
                        <button type="button" class="btn-change-image" onclick="document.getElementById('fotoInput').click()">
                            <i class="fas fa-camera"></i>
                            Ubah Foto
                        </button>
                    </div>
                `;

                // Add remove button if not exists
                if (!document.getElementById('removeImageBtn')) {
                    const uploadContainer = document.querySelector('.image-upload-container');
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn-remove';
                    removeBtn.id = 'removeImageBtn';
                    removeBtn.innerHTML = '<i class="fas fa-trash"></i> Hapus Foto';
                    uploadContainer.appendChild(removeBtn);

                    removeBtn.addEventListener('click', removeImage);
                }
            };
            reader.readAsDataURL(file);
        }
    }

    // Remove image
    function removeImage() {
        const input = document.getElementById('fotoInput');
        const preview = document.getElementById('imagePreview');
        const removeBtn = document.getElementById('removeImageBtn');

        input.value = '';
        preview.innerHTML = `
            <div class="no-image-placeholder" id="placeholder">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Upload Foto Menu</p>
                <small>PNG, JPG atau JPEG (Max. 2MB)</small>
            </div>
        `;

        if (removeBtn) {
            removeBtn.remove();
        }
    }

    // Add event listener to existing remove button
    const existingRemoveBtn = document.getElementById('removeImageBtn');
    if (existingRemoveBtn) {
        existingRemoveBtn.addEventListener('click', removeImage);
    }

    // Form validation
    document.getElementById('menuForm').addEventListener('submit', function(e) {
        const nama = document.querySelector('input[name="nama"]').value;
        const harga = document.querySelector('input[name="harga"]').value;

        if (!nama.trim()) {
            e.preventDefault();
            alert('Nama menu harus diisi!');
            return false;
        }

        if (!harga || harga <= 0) {
            e.preventDefault();
            alert('Harga harus diisi dengan nilai yang valid!');
            return false;
        }
    });
</script>
@endsection