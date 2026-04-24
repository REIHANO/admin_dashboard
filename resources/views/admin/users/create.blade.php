@extends('layouts.admin')

@section('title', 'Tambah User')
@section('header', 'Tambah User')

@section('content')
@include('admin.users._form', ['user' => null, 'roles' => $roles, 'action' => route('users.store'), 'method' => 'POST'])
@endsection
