@extends('layout.template')
@section('title', 'Sewa - Rent Car')

@section('content')
    <div class="container py-4">
        <h3 class="mb-4">Sewa Mobil</h3>
        @livewire('TransaksiComponent')
    </div>
@endsection
