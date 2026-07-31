@extends('admin.layout')

@section('eyebrow', 'Usuarios')
@section('title', 'Editar usuario')

@section('content')
    <div class="max-w-2xl rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
        @include('admin.users._form')
    </div>
@endsection
