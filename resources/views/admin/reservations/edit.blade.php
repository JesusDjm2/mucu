@extends('admin.layout')

@section('eyebrow', 'Reservas')
@section('title', 'Editar reserva')

@section('content')
    <div class="max-w-2xl rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
        @include('admin.reservations._form')
    </div>
@endsection
