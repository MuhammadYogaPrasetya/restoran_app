@extends('layouts.app')

@section('content')
<div class="transaksi-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('transaksis.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Tambah Transaksi</h1>
                <p class="page-subtitle">Buat transaksi pembayaran baru</p>
            </div>
        </div>
    </div>

    {{-- Form Section --}}
    <div class="form-container">
        <div class="form-card">
            <form action="{{ route('transaksis.store') }}" method="POST">
                @csrf

                {{-- Pilih Pesanan --}}
                <div class="form-group">
                    <label for="pesanan_id" class="form-label">
                        <i class="fas fa-receipt"></i>
                        Pilih Pesanan
                    </label>
                    <select name="pesanan_id" id="pesanan_id" required
                        class="form-select @error('pesanan_id') error @enderror">
                        <option value="">-- Pilih Pesanan --</option>
                        @foreach ($pesanans as $pesanan)
                            <option value="{{ $pesanan->id }}"
                                data-total="{{ $pesanan->total }}"
                                data-meja="{{ $pesanan->meja->nomor ?? '-' }}">
                                Meja {{ $pesanan->meja->nomor ?? '-' }} — Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('pesanan_id')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                

                {{-- Divider --}}
                <div class="form-divider"></div>

                {{-- Total Pesanan --}}
                <div class="form-group">
                    <label for="total" class="form-label">
                        <i class="fas fa-calculator"></i>
                        Total Pesanan
                    </label>
                    <div class="input-group">
                        <span class="currency-symbol">Rp</span>
                        <input type="number" id="total" name="total"
                            class="form-input input-currency"
                            placeholder="0"
                            readonly>
                    </div>
                    <p class="input-hint">Otomatis dari pesanan yang dipilih</p>
                </div>

                {{-- Jumlah Uang Diterima --}}
                <div class="form-group">
                    <label for="bayar" class="form-label">
                        <i class="fas fa-hand-holding-usd"></i>
                        Jumlah Uang Diterima
                    </label>
                    <div class="input-group">
                        <span class="currency-symbol">Rp</span>
                        <input type="number" id="bayar" name="bayar" required
                            class="form-input input-currency @error('bayar') error @enderror"
                            placeholder="0"
                            min="0">
                    </div>
                    @error('bayar')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kembalian Preview --}}
                <div class="form-group">
                    <div class="change-preview">
                        <div class="change-item">
                            <span class="change-label">Kembalian:</span>
                            <span class="change-amount" id="changeAmount">Rp 0</span>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="form-actions">
                    <a href="{{ route('transaksis.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check"></i>
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>

        {{-- Info Panel --}}
        <div class="info-panel">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h3>Informasi</h3>
                <p>Pastikan semua data sudah benar sebelum menyimpan transaksi.</p>
                <ul class="info-list">
                    <li><i class="fas fa-check"></i> Pilih pesanan dengan benar</li>
                    <li><i class="fas fa-check"></i> Tentukan metode pembayaran</li>
                    <li><i class="fas fa-check"></i> Masukkan jumlah uang yang diterima</li>
                    <li><i class="fas fa-check"></i> Verifikasi kembalian otomatis</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .transaksi-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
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

    /* Form Container */
    .form-container {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 25px;
    }

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    /* Form Elements */
    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 12px;
    }

    .form-label i {
        color: #667eea;
    }

    .form-select,
    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 15px;
        font-family: inherit;
        transition: all 0.3s ease;
        background: white;
        color: #1e293b;
    }

    .form-select:focus,
    .form-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-select:hover {
        border-color: #cbd5e1;
    }

    .form-select.error,
    .form-input.error {
        border-color: #ef4444;
    }

    .error-message {
        display: block;
        color: #ef4444;
        font-size: 13px;
        margin-top: 6px;
        font-weight: 500;
    }

    /* Payment Methods */
    .payment-methods {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }

    .payment-option input[type="radio"] {
        display: none;
    }

    .payment-label {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }

    .payment-option input[type="radio"]:checked + .payment-label {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.05);
    }

    .payment-label i {
        font-size: 24px;
        color: #667eea;
    }

    .payment-label:hover {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.02);
    }

    .method-name {
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 4px 0;
        font-size: 14px;
    }

    .method-desc {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    /* Form Divider */
    .form-divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
        margin: 30px 0;
    }

    /* Input Group */
    .input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .currency-symbol {
        position: absolute;
        left: 16px;
        color: #94a3b8;
        font-weight: 600;
        pointer-events: none;
    }

    .input-currency {
        padding-left: 50px !important;
    }

    .input-hint {
        font-size: 13px;
        color: #94a3b8;
        margin-top: 6px;
        margin-bottom: 0;
    }

    /* Change Preview */
    .change-preview {
        background: linear-gradient(135deg, #f0f9ff 0%, #f8fafc 100%);
        border: 2px solid #e0e7ff;
        border-radius: 12px;
        padding: 16px;
    }

    .change-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .change-label {
        font-weight: 600;
        color: #1e293b;
    }

    .change-amount {
        font-size: 18px;
        font-weight: 700;
        color: #10b981;
    }

    /* Action Buttons */
    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-cancel,
    .btn-submit {
        flex: 1;
        padding: 14px 24px;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    /* Info Panel */
    .info-panel {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .info-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #f8fafc 100%);
        border: 2px solid #e0e7ff;
        border-radius: 16px;
        padding: 20px;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: #667eea;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        margin-bottom: 15px;
    }

    .info-card h3 {
        color: #1e293b;
        font-size: 16px;
        margin: 0 0 10px 0;
    }

    .info-card p {
        color: #64748b;
        font-size: 14px;
        margin: 0 0 15px 0;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        color: #64748b;
        font-size: 14px;
    }

    .info-list i {
        color: #10b981;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .header-left {
            flex-direction: column;
            align-items: flex-start;
        }

        .form-container {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 20px;
        }

        .payment-methods {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const pesananSelect = document.getElementById('pesanan_id');
        const totalInput = document.getElementById('total');
        const bayarInput = document.getElementById('bayar');
        const changeAmount = document.getElementById('changeAmount');

        pesananSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const total = selectedOption.getAttribute('data-total');
            totalInput.value = total || '';
            updateChange();
        });

        bayarInput.addEventListener('input', updateChange);

        function updateChange() {
            const total = parseFloat(totalInput.value) || 0;
            const bayar = parseFloat(bayarInput.value) || 0;
            const change = bayar - total;

            if (change >= 0) {
                changeAmount.textContent = 'Rp ' + formatCurrency(change);
                changeAmount.style.color = '#10b981';
            } else {
                changeAmount.textContent = 'Rp ' + formatCurrency(Math.abs(change));
                changeAmount.style.color = '#ef4444';
            }
        }

        function formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        }
    });
</script>
@endsection