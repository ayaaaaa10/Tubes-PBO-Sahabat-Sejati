@extends('layouts.app')

@php
    $title = 'Edit Admin';
    $resource = 'admin.admins';
    $idField = 'id_admin';
    $record = $admin;
    $editing = true;
    $fields = [
        ['name' => 'username', 'label' => 'Username', 'type' => 'text'],
        ['name' => 'password', 'label' => 'Password Baru', 'type' => 'password'],
        ['name' => 'nama_admin', 'label' => 'Nama Admin', 'type' => 'text'],
        ['name' => 'no_hp', 'label' => 'No. HP', 'type' => 'tel'],
        ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-form')
@endsection
