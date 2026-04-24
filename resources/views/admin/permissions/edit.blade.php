@extends('layouts.admin')

@section('title', 'Edit Permission')
@section('header', 'Edit Permission')

@section('content')
@include('admin.permissions._form', ['permission' => $permission, 'action' => route('permissions.update', $permission), 'method' => 'PUT'])
@endsection
