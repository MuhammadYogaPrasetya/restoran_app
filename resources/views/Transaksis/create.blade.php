@extends('layouts.app')

@section('content')
<div class="transaksi-container">
    {{-- Header Section --}}
    <div class="page-header">
        <h1>Tambah Transaksi</h1>
        <a href="{{ route('transaksis.index') }}" class="btn-back">Kembali</a>
    </div>

    {{-- Form Section --}}
    <div class="form-card">
        <form action="{{ route('transaksis.store') }}" method="POST">
            @csrf

            {{-- Pilih Pesanan --}}
            <div class="form-group">
                <label for="pesanan_id">Pilih Pesanan</label>
                <select name="pesanan_id" id="pesanan_id" required
                    class="form-control @error('pesanan_id') error @enderror">
                    <option value="">-- Pilih Pesanan --</option>
                    @foreach ($pesanans as $pesanan)
                        <option value="{{ $pesanan->id }}"
                            data-total="{{ $pesanan->total }}"
                            data-meja="{{ $pesanan->meja->nomor ?? '-' }}">
                            Meja {{ $pesanan->meja->nomor ?? '-' }} — Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('pesanan_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            {{-- Total Pesanan --}}
            <div class="form-group">
                <label for="total">Total Pesanan</label>
                <input type="number" id="total" name="total"
                    class="form-control"
                    placeholder="0"
                    readonly>
                <small>Otomatis dari pesanan yang dipilih</small>
            </div>

            {{-- Jumlah Uang Diterima --}}
            <div class="form-group">
                <label for="bayar">Jumlah Uang Diterima</label>
                <input type="number" id="bayar" name="bayar" required
                    class="form-control @error('bayar') error @enderror"
                    placeholder="0"
                    min="0">
                @error('bayar')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            {{-- Kembalian Preview --}}
            <div class="form-group">
                <div class="change-preview">
                    <strong>Kembalian:</strong>
                    <strong id="changeAmount">Rp 0</strong>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="form-actions">
                <a href="{{ route('transaksis.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<style>
    .transaksi-container {
        max-width: 600px;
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

    /* Form Card */
    .form-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 25px;
    }

    /* Form Elements */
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

    .form-control.error {
        border-color: #dc3545;
    }

    .form-control[readonly] {
        background: #f8f9fa;
        color: #666;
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

    /* Change Preview */
    .change-preview {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 15px;
    }

    .change-preview strong {
        font-size: 16px;
    }

    #changeAmount {
        color: #28a745;
        font-size: 18px;
    }

    /* Action Buttons */
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }

    .btn-cancel,
    .btn-submit {
        flex: 1;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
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
        .transaksi-container {
            padding: 15px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .btn-back {
            width: 100%;
            text-align: center;
        }

        .form-card {
            padding: 20px;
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
                changeAmount.style.color = '#28a745';
            } else {
                changeAmount.textContent = 'Kurang Rp ' + formatCurrency(Math.abs(change));
                changeAmount.style.color = '#dc3545';
            }
        }

        function formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        }
    });
</script>
@endsection 