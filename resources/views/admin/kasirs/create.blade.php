@extends('layouts.app')

@php
    $title = 'Tambah Kasir';
    $resource = 'admin.kasirs';
    $idField = 'id_kasir';
    $record = $kasir;
    $editing = false;
    $fields = [
        ['name' => 'username', 'label' => 'Username', 'type' => 'text'],
        ['name' => 'password', 'label' => 'Password', 'type' => 'password'],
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
