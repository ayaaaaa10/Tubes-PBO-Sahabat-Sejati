@extends('layouts.app')

@php
    $title = 'Kelola Dokter';
    $singular = 'Dokter';
    $resource = 'admin.dokters';
    $idField = 'id_dokter';
    $records = $dokters;
    $columns = [
        ['label' => 'ID', 'name' => 'id_dokter'],
        ['label' => 'Username', 'name' => 'username'],
        ['label' => 'Nama Dokter', 'name' => 'nama_dokter'],
        ['label' => 'No. HP', 'name' => 'no_hp'],
        ['label' => 'Spesialisasi', 'name' => 'spesialisasi'],
        ['label' => 'Jadwal Praktik', 'name' => 'jadwal_praktik'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-index')
@endsection
