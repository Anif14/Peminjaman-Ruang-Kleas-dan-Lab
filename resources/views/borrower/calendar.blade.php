@extends('layouts.borrower')

@section('title', 'Kalender & Ketersediaan Ruangan')

@section('content')
    @include('partials.monthly_calendar', ['filterActionUrl' => route('borrower.calendar')])
@endsection
