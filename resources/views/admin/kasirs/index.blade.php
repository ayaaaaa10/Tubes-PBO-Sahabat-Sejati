@extends('layouts.app')

@php
    $title = 'Kelola Kasir';
    $singular = 'Kasir';
    $resource = 'admin.kasirs';
    $idField = 'id_kasir';
    $records = $kasirs;
    $columns = [
        ['label' => 'ID', 'name' => 'id_kasir'],
        ['label' => 'Username', 'name' => 'username'],
        ['label' => 'Nama Kasir', 'name' => 'nama_kasir'],
        ['label' => 'No. HP', 'name' => 'no_hp'],
        ['label' => 'Loket', 'name' => 'loket'],
    ];
@endphp

@section('title', $title)
@section('heading', $title)
@section('content')
    @include('admin.partials.master-index')
@endsection
