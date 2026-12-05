@extends('layouts.app')

@section('judul', 'Ubah Kunjungan')

@section('isi')
    <div class="kartu">
        <form method="POST" action="{{ url('/kunjungan/' . $kunjungan->id) }}">
            @csrf
            @method('PUT')
            @include('kunjungan._form')
        </form>
    </div>
@endsection