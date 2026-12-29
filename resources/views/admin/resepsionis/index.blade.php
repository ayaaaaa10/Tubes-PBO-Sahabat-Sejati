@extends('layouts.app')

@php
    $title = 'Kelola Resepsionis';
    $singular = 'Resepsionis';
    $resource = 'admin.resepsionis';
    $idField = 'id_resepsionis';
    $records = $resepsionis;
    $columns = [
        ['label' => 'ID', 'name' => 'id_resepsionis'],
        ['label' => 'Username', 'name' => 'username'],
        ['label' => 'Nama Resepsionis', 'name' => 'nama_resepsionis'],
        ['label' => 'No. HP', 'name' => 'no_hp'],
        ['label' => 'Shift', 'name' => 'shift'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-index')
@endsection
