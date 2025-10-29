@extends('layouts.app')

@section('content')
<div class="pesanan-create-container">
    {{-- Header --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('pesanans.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Buat Pesanan Baru</h1>
                <p class="page-subtitle">Tambahkan pesanan pelanggan</p>
            </div>
        </div>
    </div>

    <form action="{{ route('pesanans.store') }}" method="POST" id="pesananForm">
        @csrf

        <div class="form-layout">
            {{-- Left Section - Form Info --}}
            <div class="form-section">
                {{-- Pilih Meja --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-chair"></i>
                        Pilih Meja
                        <span class="required">*</span>
                    </label>
                    <select name="meja_id" id="meja_id" class="form-select" required>
                        <option value="">-- Pilih Meja --</option>
                        @foreach($mejas as $meja)
                            <option value="{{ $meja->id }}" {{ $meja->status == 'terisi' ? 'disabled' : '' }}>
                                Meja {{ $meja->nomor }} 
                                @if($meja->status == 'terisi')
                                    (Sedang Terisi)
                                @else
                                    (Tersedia)
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('meja_id')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Nama Pelanggan --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i>
                        Nama Pelanggan
                    </label>
                    <input type="text" name="nama_pelanggan" id="nama_pelanggan" 
                           class="form-input" 
                           placeholder="Masukkan nama pelanggan (opsional)"
                           value="{{ old('nama_pelanggan') }}">
                    <small class="form-hint">Kosongkan jika pelanggan tidak memberikan nama</small>
                    @error('nama_pelanggan')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Menu Selection --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-utensils"></i>
                        Pilih Menu
                        <span class="required">*</span>
                    </label>
                    
                    <div class="menu-list">
                        @foreach($menus as $menu)
                        <div class="menu-item">
                            <div class="menu-checkbox">
                                <input type="checkbox" 
                                       name="menu_id[]" 
                                       value="{{ $menu->id }}" 
                                       id="menu-{{ $menu->id }}"
                                       onchange="toggleQuantity({{ $menu->id }})">
                                <label for="menu-{{ $menu->id }}"></label>
                            </div>
                            
                            <div class="menu-info">
                                @if($menu->foto)
                                    <div class="menu-image-small">
                                        <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama }}">
                                    </div>
                                @else
                                    <div class="menu-icon-small">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                @endif
                                
                                <div class="menu-details">
                                    <h4 class="menu-name">{{ $menu->nama }}</h4>
                                    <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            
                            <div class="menu-quantity" id="qty-{{ $menu->id }}" style="display: none;">
                                <button type="button" class="qty-btn" onclick="decreaseQty({{ $menu->id }})">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" 
                                       name="jumlah[{{ $menu->id }}]" 
                                       value="1" 
                                       min="1" 
                                       max="99"
                                       class="qty-input"
                                       id="input-{{ $menu->id }}"
                                       readonly>
                                <button type="button" class="qty-btn" onclick="increaseQty({{ $menu->id }})">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="form-actions">
                    <a href="{{ route('pesanans.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check"></i>
                        Simpan Pesanan
                    </button>
                </div>
            </div>

            {{-- Right Section - Summary --}}
            <div class="summary-section">
                <div class="summary-card">
                    <h3 class="summary-title">
                        <i class="fas fa-receipt"></i>
                        Ringkasan Pesanan
                    </h3>
                    
                    <div class="summary-empty" id="summaryEmpty">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Belum ada menu dipilih</p>
                    </div>

                    <div class="summary-content" id="summaryContent" style="display: none;">
                        <div class="summary-items" id="summaryItems">
                            <!-- Items will be added here via JS -->
                        </div>
                        
                        <div class="summary-divider"></div>
                        
                        <div class="summary-total">
                            <span>Total</span>
                            <span class="total-amount" id="totalAmount">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div class="info-card">
                    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
                    <ul>
                        <li>Pilih meja yang tersedia</li>
                        <li>Centang menu yang dipesan</li>
                        <li>Atur jumlah setiap menu</li>
                        <li>Pastikan pesanan sudah sesuai sebelum disimpan</li>
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .pesanan-create-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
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

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 14px;
        margin: 5px 0 0 0;
    }

    /* Form Layout */
    .form-layout {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 30px;
    }

    .form-section {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 30px;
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

    .form-select,
    .form-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-select:focus,
    .form-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-select option:disabled {
        color: #94a3b8;
    }

    .form-hint {
        display: block;
        color: #94a3b8;
        font-size: 13px;
        margin-top: 8px;
    }

    /* Menu List */
    .menu-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        max-height: 500px;
        overflow-y: auto;
        padding-right: 10px;
    }

    .menu-list::-webkit-scrollbar {
        width: 6px;
    }

    .menu-list::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    .menu-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
    }

    .menu-item:hover {
        border-color: #667eea;
        background: #f8fafc;
    }

    /* Custom Checkbox */
    .menu-checkbox {
        position: relative;
    }

    .menu-checkbox input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    .menu-checkbox label {
        display: block;
        width: 24px;
        height: 24px;
        border: 2px solid #cbd5e1;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .menu-checkbox input[type="checkbox"]:checked + label {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }

    .menu-checkbox input[type="checkbox"]:checked + label::after {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 12px;
    }

    /* Menu Info */
    .menu-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .menu-image-small {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        overflow: hidden;
    }

    .menu-image-small img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-icon-small {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }

    .menu-details {
        flex: 1;
    }

    .menu-name {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 5px 0;
    }

    .menu-price {
        font-size: 14px;
        font-weight: 700;
        color: #667eea;
    }

    /* Quantity Controls */
    .menu-quantity {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        padding: 5px;
        border-radius: 8px;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border: none;
        background: white;
        color: #667eea;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn:hover {
        background: #667eea;
        color: white;
    }

    .qty-input {
        width: 50px;
        height: 32px;
        text-align: center;
        border: none;
        background: white;
        border-radius: 6px;
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 25px;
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
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    /* Summary Section */
    .summary-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .summary-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .summary-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .summary-title i {
        color: #667eea;
    }

    .summary-empty {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .summary-empty i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .summary-empty p {
        margin: 0;
        font-size: 14px;
    }

    .summary-items {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 20px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: start;
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
    }

    .summary-item-info {
        flex: 1;
    }

    .summary-item-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .summary-item-qty {
        font-size: 13px;
        color: #64748b;
    }

    .summary-item-price {
        font-weight: 700;
        color: #667eea;
        font-size: 14px;
    }

    .summary-divider {
        height: 2px;
        background: #e2e8f0;
        margin: 20px 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        border-radius: 12px;
        font-size: 18px;
        font-weight: 700;
    }

    .total-amount {
        color: #667eea;
        font-size: 22px;
    }

    /* Info Card */
    .info-card {
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        border-radius: 16px;
        padding: 20px;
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

    /* Responsive */
    @media (max-width: 1024px) {
        .form-layout {
            grid-template-columns: 1fr;
        }

        .summary-section {
            order: -1;
        }
    }

    @media (max-width: 768px) {
        .form-section {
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

        .menu-item {
            flex-wrap: wrap;
        }

        .menu-quantity {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Menu data for calculation
    const menuData = {
        @foreach($menus as $menu)
        {{ $menu->id }}: {
            nama: "{{ $menu->nama }}",
            harga: {{ $menu->harga }}
        },
        @endforeach
    };

    // Toggle quantity input
    function toggleQuantity(menuId) {
        const checkbox = document.getElementById('menu-' + menuId);
        const qtyDiv = document.getElementById('qty-' + menuId);
        
        if (checkbox.checked) {
            qtyDiv.style.display = 'flex';
        } else {
            qtyDiv.style.display = 'none';
        }
        
        updateSummary();
    }

    // Increase quantity
    function increaseQty(menuId) {
        const input = document.getElementById('input-' + menuId);
        let value = parseInt(input.value);
        if (value < 99) {
            input.value = value + 1;
            updateSummary();
        }
    }

    // Decrease quantity
    function decreaseQty(menuId) {
        const input = document.getElementById('input-' + menuId);
        let value = parseInt(input.value);
        if (value > 1) {
            input.value = value - 1;
            updateSummary();
        }
    }

    // Update summary
    function updateSummary() {
        const summaryEmpty = document.getElementById('summaryEmpty');
        const summaryContent = document.getElementById('summaryContent');
        const summaryItems = document.getElementById('summaryItems');
        const totalAmount = document.getElementById('totalAmount');
        
        let selectedMenus = [];
        let total = 0;
        
        // Get selected menus
        document.querySelectorAll('input[name="menu_id[]"]:checked').forEach(checkbox => {
            const menuId = checkbox.value;
            const qty = parseInt(document.getElementById('input-' + menuId).value);
            const menu = menuData[menuId];
            const subtotal = menu.harga * qty;
            
            selectedMenus.push({
                nama: menu.nama,
                qty: qty,
                harga: menu.harga,
                subtotal: subtotal
            });
            
            total += subtotal;
        });
        
        // Update display
        if (selectedMenus.length === 0) {
            summaryEmpty.style.display = 'block';
            summaryContent.style.display = 'none';
        } else {
            summaryEmpty.style.display = 'none';
            summaryContent.style.display = 'block';
            
            // Build items HTML
            let itemsHTML = '';
            selectedMenus.forEach(item => {
                itemsHTML += `
                    <div class="summary-item">
                        <div class="summary-item-info">
                            <div class="summary-item-name">${item.nama}</div>
                            <div class="summary-item-qty">${item.qty} × Rp ${formatRupiah(item.harga)}</div>
                        </div>
                        <div class="summary-item-price">Rp ${formatRupiah(item.subtotal)}</div>
                    </div>
                `;
            });
            
            summaryItems.innerHTML = itemsHTML;
            totalAmount.textContent = 'Rp ' + formatRupiah(total);
        }
    }

    // Format rupiah
    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endsection