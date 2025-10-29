@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Meja</h1>
    <a href="{{ route('mejas.create') }}" class="btn btn-primary">Tambah Meja</a>

    <table class="table mt-3">
        <tr>
            <th>Nomor Meja</th><th>Status</th>  
        </tr>
        @foreach($mejas as $meja)
        <tr>
            
            <td>{{ $meja->nomor }}</td>
            <td>{{ $meja->status }}</td>
           
            
        </tr>
        @endforeach
    </table>
</div>
@endsection
