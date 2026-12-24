@extends('layouts.dashboard')

@section('title', 'Formulir Pengajuan Proposal Usulan')
@section('portal_name', 'Portal Peneliti & Pelaksana')

@section('content')
    @include('dosen.proposals.partials.form-wizard', [
        'proposal' => null,
        'formAction' => route('dosen.proposals.store'),
    ])
@endsection
