@extends('layouts.app')

@section('judul', 'Tambah Siswa')

@section('isi')
    <div class="kartu">
        <form method="POST" action="{{ url('/siswa') }}">
            @csrf
            @include('siswa._form', ['siswa' => null])
        </form>
    </div>
@endsection