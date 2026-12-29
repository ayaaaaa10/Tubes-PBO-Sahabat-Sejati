@extends('layouts.app')

@php
    $title = 'Edit Dokter';
    $resource = 'admin.dokters';
    $idField = 'id_dokter';
    $record = $dokter;
    $editing = true;
    $fields = [
        ['name' => 'username', 'label' => 'Username', 'type' => 'text'],
        ['name' => 'password', 'label' => 'Password Baru', 'type' => 'password'],
        ['name' => 'nama_dokter', 'label' => 'Nama Dokter', 'type' => 'text'],
        ['name' => 'no_hp', 'label' => 'No. HP', 'type' => 'tel'],
        ['name' => 'spesialisasi', 'label' => 'Spesialisasi', 'type' => 'text'],
        ['name' => 'jadwal_praktik', 'label' => 'Jadwal Praktik', 'type' => 'text'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-form')
@endsection
