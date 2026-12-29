@extends('layouts.app')

@php
    $title = 'Kelola Admin';
    $singular = 'Admin';
    $resource = 'admin.admins';
    $idField = 'id_admin';
    $records = $admins;
    $columns = [
        ['label' => 'ID', 'name' => 'id_admin'],
        ['label' => 'Username', 'name' => 'username'],
        ['label' => 'Nama Admin', 'name' => 'nama_admin'],
        ['label' => 'No. HP', 'name' => 'no_hp'],
        ['label' => 'Jabatan', 'name' => 'jabatan'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-index')
@endsection
