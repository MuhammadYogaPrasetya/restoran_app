@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buat Meja Baru</h1>
    <form action="{{ route('mejas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nomor" class="form-label">Nomor Meja</label>
            <input type="text" name="nomor" id="nomor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="available">Tersedia</option>
                <option value="occupied">Terisi</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
