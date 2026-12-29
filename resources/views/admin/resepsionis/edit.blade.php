@extends('layouts.app')

@php
    $title = 'Edit Resepsionis';
    $resource = 'admin.resepsionis';
    $idField = 'id_resepsionis';
    $record = $resepsionis;
    $editing = true;
    $fields = [
        ['name' => 'username', 'label' => 'Username', 'type' => 'text'],
        ['name' => 'password', 'label' => 'Password Baru', 'type' => 'password'],
        ['name' => 'nama_resepsionis', 'label' => 'Nama Resepsionis', 'type' => 'text'],
        ['name' => 'no_hp', 'label' => 'No. HP', 'type' => 'tel'],
        ['name' => 'shift', 'label' => 'Shift', 'type' => 'select', 'options' => ['Pagi', 'Siang', 'Sore']],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-form')
@endsection
