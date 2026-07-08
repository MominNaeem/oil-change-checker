@extends('layouts.app')

@section('content')
    <h1>Oil Change Result</h1>

    @if ($check->needs_oil_change)
        <div class="result-box due">
            Your car is due for an oil change.
        </div>
    @else
        <div class="result-box ok">
            Your car does not need an oil change yet.
        </div>
    @endif

    <dl class="details">
        <dt>Current Odometer</dt>
        <dd>{{ number_format($check->current_odometer) }} km</dd>

        <dt>Date of Previous Oil Change</dt>
        <dd>{{ $check->last_oil_change_date->format('F j, Y') }}</dd>

        <dt>Odometer at Previous Oil Change</dt>
        <dd>{{ number_format($check->last_oil_change_odometer) }} km</dd>

        <dt>KM Since Last Change</dt>
        <dd>{{ number_format($check->current_odometer - $check->last_oil_change_odometer) }} km</dd>

        <dt>Months Since Last Change</dt>
        <dd>{{ $check->last_oil_change_date->diffInMonths(now()) }}</dd>
    </dl>

    <a href="{{ url('/') }}" class="btn btn-secondary">Check Another Car</a>
@endsection
