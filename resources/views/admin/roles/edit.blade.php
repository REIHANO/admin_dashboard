@extends('layouts.admin')

@section('title', 'Edit Role')
@section('header', 'Edit Role')

@section('content')
@include('admin.roles._form', ['role' => $role, 'permissions' => $permissions, 'action' => route('roles.update', $role), 'method' => 'PUT'])
@endsection
