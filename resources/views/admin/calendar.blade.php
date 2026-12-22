@extends('layouts.admin')

@section('title', 'Kalender 1 Bulan (Senin - Jumat)')
@section('page_title', 'Kalender Terintegrasi 1 Bulan')
@section('page_subtitle', 'Tampilan grid Senin – Jumat beserta rincian jam kosong dan jadwal terisi')

@section('content')
    @include('partials.monthly_calendar', ['filterActionUrl' => route('admin.calendar')])
@endsection
