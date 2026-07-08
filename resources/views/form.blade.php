@extends('layouts.app')

@section('content')
    <h1>Oil Change Checker</h1>

    <form method="POST" action="{{ route('check') }}">
        @csrf

        <div class="field">
            <label for="current_odometer">Current Odometer (km)</label>
            <input
                type="number"
                id="current_odometer"
                name="current_odometer"
                value="{{ old('current_odometer') }}"
                min="0"
                placeholder="e.g. 85000"
            >
            @error('current_odometer')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="last_oil_change_date">Date of Previous Oil Change</label>
            <input
                type="date"
                id="last_oil_change_date"
                name="last_oil_change_date"
                value="{{ old('last_oil_change_date') }}"
                max="{{ date('Y-m-d', strtotime('yesterday')) }}"
            >
            @error('last_oil_change_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="last_oil_change_odometer">Odometer at Previous Oil Change (km)</label>
            <input
                type="number"
                id="last_oil_change_odometer"
                name="last_oil_change_odometer"
                value="{{ old('last_oil_change_odometer') }}"
                min="0"
                placeholder="e.g. 79000"
            >
            @error('last_oil_change_odometer')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Check</button>
    </form>
@endsection
