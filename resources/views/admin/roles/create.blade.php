@extends('layouts.admin')

@section('title', 'Tambah Role')
@section('header', 'Tambah Role')

@section('content')
@include('admin.roles._form', ['role' => null, 'permissions' => $permissions, 'action' => route('roles.store'), 'method' => 'POST'])
@endsection
