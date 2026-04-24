@extends('layouts.admin')

@section('title', 'Edit User')
@section('header', 'Edit User')

@section('content')
@include('admin.users._form', ['user' => $user, 'roles' => $roles, 'action' => route('users.update', $user), 'method' => 'PUT'])
@endsection
