@extends('layouts.app')

@section('judul', 'Catat Kunjungan')

@section('isi')
    <div class="kartu">
        <form method="POST" action="{{ url('/kunjungan') }}">
            @csrf
            @include('kunjungan._form', ['kunjungan' => null])
        </form>
    </div>
@endsection