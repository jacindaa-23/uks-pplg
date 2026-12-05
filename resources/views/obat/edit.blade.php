@extends('layouts.app')

@section('judul', 'Ubah Obat')

@section('isi')
    <div class="kartu">
        <form method="POST" action="{{ url('/obat/' . $obat->getKey()) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('obat._form')
        </form>
    </div>
@endsection