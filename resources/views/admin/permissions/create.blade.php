@extends('layouts.admin')

@section('title', 'Tambah Permission')
@section('header', 'Tambah Permission')

@section('content')
@include('admin.permissions._form', ['permission' => null, 'action' => route('permissions.store'), 'method' => 'POST'])
@endsection
