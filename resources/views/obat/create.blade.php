@extends('layouts.app')

@section('judul', 'Tambah Obat')

@section('isi')
    <div class="kartu">
        <form method="POST" action="{{ url('/obat') }}" enctype="multipart/form-data">
            @csrf
            @include('obat._form')
        </form>
    </div>
@endsection