@extends('layouts.app')

@section('content')
<div class="pesanan-create-container">
    {{-- Header --}}
    <div class="page-header">
        <h1>Buat Pesanan Baru</h1>
        <a href="{{ route('pesanans.index') }}" class="btn-back">Kembali</a>
    </div>

    <form action="{{ route('pesanans.store') }}" method="POST" id="pesananForm">
        @csrf

        <div class="form-container">
            {{-- Pilih Meja --}}
            <div class="form-group">
                <label>Pilih Meja <span class="required">*</span></label>
                <select name="meja_id" class="form-control" required>
                    <option value="">-- Pilih Meja --</option>
                    @foreach($mejas as $meja)
                        <option value="{{ $meja->id }}" {{ $meja->status == 'terisi' ? 'disabled' : '' }}>
                            Meja {{ $meja->nomor }} 
                            @if($meja->status == 'terisi')
                                (Terisi)
                            @else
                                (Tersedia)
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('meja_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            {{-- Nama Pelanggan --}}
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" 
                       placeholder="Masukkan nama pelanggan (opsional)"
                       value="{{ old('nama_pelanggan') }}">
                <small>Kosongkan jika pelanggan tidak memberikan nama</small>
                @error('nama_pelanggan')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            {{-- Pilih Menu --}}
            <div class="form-group">
                <label>Pilih Menu <span class="required">*</span></label>
                
                <div class="menu-list">
                    @foreach($menus as $menu)
                    <div class="menu-item">
                        <div class="menu-select">
                            <input type="checkbox" 
                                   name="menu_id[]" 
                                   value="{{ $menu->id }}" 
                                   id="menu-{{ $menu->id }}"
                                   onchange="toggleQuantity({{ $menu->id }})">
                            <label for="menu-{{ $menu->id }}">
                                <strong>{{ $menu->nama }}</strong>
                                <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </label>
                        </div>
                        
                        <div class="menu-quantity" id="qty-{{ $menu->id }}" style="display: none;">
                            <button type="button" onclick="decreaseQty({{ $menu->id }})">-</button>
                            <input type="number" 
                                   name="jumlah[{{ $menu->id }}]" 
                                   value="1" 
                                   min="1" 
                                   max="99"
                                   id="input-{{ $menu->id }}"
                                   readonly>
                            <button type="button" onclick="increaseQty({{ $menu->id }})">+</button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Summary --}}
            <div class="summary-box">
                <h3>Ringkasan Pesanan</h3>
                <div id="summaryContent">
                    <p class="empty-text">Belum ada menu dipilih</p>
                </div>
                <div class="summary-total" id="summaryTotal" style="display: none;">
                    <strong>Total:</strong>
                    <strong id="totalAmount">Rp 0</strong>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="form-actions">
                <a href="{{ route('pesanans.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">Simpan Pesanan</button>
            </div>
        </div>
    </form>
</div>

<style>
    .pesanan-create-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #ddd;
    }

    .page-header h1 {
        font-size: 24px;
        margin: 0;
        color: #333;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
    }

    .btn-back:hover {
        background: #5a6268;
        color: white;
    }

    /* Form */
    .form-container {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .required {
        color: #dc3545;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        border-color: #999;
    }

    .form-control option:disabled {
        color: #999;
    }

    small {
        display: block;
        color: #666;
        font-size: 12px;
        margin-top: 5px;
    }

    .error-message {
        display: block;
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    /* Menu List */
    .menu-list {
        max-height: 400px;
        overflow-y: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
    }

    .menu-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .menu-item:last-child {
        border-bottom: none;
    }

    .menu-item:hover {
        background: #f8f9fa;
    }

    .menu-select {
        flex: 1;
    }

    .menu-select input[type="checkbox"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .menu-select label {
        display: inline;
        cursor: pointer;
        font-weight: normal;
        margin: 0;
    }

    .menu-select strong {
        color: #333;
        display: block;
        margin-bottom: 3px;
    }

    .menu-price {
        color: #28a745;
        font-weight: 600;
        font-size: 13px;
    }

    /* Quantity */
    .menu-quantity {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .menu-quantity button {
        width: 30px;
        height: 30px;
        border: 1px solid #ddd;
        background: white;
        cursor: pointer;
        border-radius: 4px;
        font-weight: bold;
    }

    .menu-quantity button:hover {
        background: #f8f9fa;
    }

    .menu-quantity input {
        width: 50px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px;
        font-weight: 600;
    }

    /* Summary Box */
    .summary-box {
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .summary-box h3 {
        font-size: 16px;
        margin: 0 0 15px 0;
        color: #333;
    }

    .empty-text {
        color: #666;
        text-align: center;
        margin: 20px 0;
        font-size: 14px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #dee2e6;
        font-size: 14px;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        padding: 15px 0 0 0;
        border-top: 2px solid #ddd;
        margin-top: 10px;
        font-size: 16px;
        color: #333;
    }

    .summary-total #totalAmount {
        color: #28a745;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }

    .btn-cancel,
    .btn-submit {
        padding: 10px 24px;
        border-radius: 4px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-cancel {
        background: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background: #5a6268;
        color: white;
    }

    .btn-submit {
        background: #28a745;
        color: white;
    }

    .btn-submit:hover {
        background: #218838;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .pesanan-create-container {
            padding: 15px;
        }

        .form-container {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
            text-align: center;
        }

        .menu-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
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
        const summaryContent = document.getElementById('summaryContent');
        const summaryTotal = document.getElementById('summaryTotal');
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
            summaryContent.innerHTML = '<p class="empty-text">Belum ada menu dipilih</p>';
            summaryTotal.style.display = 'none';
        } else {
            let itemsHTML = '';
            selectedMenus.forEach(item => {
                itemsHTML += `
                    <div class="summary-item">
                        <span>${item.nama} (${item.qty}x)</span>
                        <span>Rp ${formatRupiah(item.subtotal)}</span>
                    </div>
                `;
            });
            
            summaryContent.innerHTML = itemsHTML;
            summaryTotal.style.display = 'flex';
            totalAmount.textContent = 'Rp ' + formatRupiah(total);
        }
    }

    // Format rupiah
    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endsection