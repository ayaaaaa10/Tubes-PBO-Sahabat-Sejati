@extends('layouts.app')

@php
    $title = 'Edit Kasir';
    $resource = 'admin.kasirs';
    $idField = 'id_kasir';
    $record = $kasir;
    $editing = true;
    $fields = [
        ['name' => 'username', 'label' => 'Username', 'type' => 'text'],
        ['name' => 'password', 'label' => 'Password Baru', 'type' => 'password'],
        ['name' => 'nama_kasir', 'label' => 'Nama Kasir', 'type' => 'text'],
        ['name' => 'no_hp', 'label' => 'No. HP', 'type' => 'tel'],
        ['name' => 'loket', 'label' => 'Loket', 'type' => 'text'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-form')
@endsection
