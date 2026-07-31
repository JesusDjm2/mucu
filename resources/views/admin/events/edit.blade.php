@extends('admin.layout')

@section('eyebrow', 'Eventos')
@section('title', 'Editar evento')

@section('content')
    <div class="max-w-2xl rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
        @include('admin.events._form')
    </div>
@endsection
