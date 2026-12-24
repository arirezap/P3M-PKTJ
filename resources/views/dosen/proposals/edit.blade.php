@extends('layouts.dashboard')

@section('title', 'Ubah Usulan: ' . $proposal->kode_usulan)
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
    @include('dosen.proposals.partials.form-wizard', [
        'proposal' => $proposal,
        'formAction' => route('dosen.proposals.update', $proposal),
    ])
@endsection
