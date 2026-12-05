@extends('layouts.app')

@section('judul', 'Ubah Siswa')

@section('isi')
    <div class="kartu">
        <form method="POST" action="{{ url('/siswa/' . $siswa->id) }}">
            @csrf
            @method('PUT')
            @include('siswa._form')
        </form>
    </div>
@endsection