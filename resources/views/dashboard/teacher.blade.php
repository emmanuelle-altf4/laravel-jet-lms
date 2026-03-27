@extends('layouts.teacher')

@section('header', 'Teacher Dashboard')

@section('content')
<div style="background-color: green; color: white; padding: 20px; text-align: center; font-size: 24px; margin: 10px; border-radius: 5px;">
    <h1>✅ IT WORKS!</h1>
    <p>Welcome {{ auth()->user()->name }}</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: {{ auth()->user()->role }}</p>
</div>

<div style="background-color: #f0f0f0; padding: 20px; margin: 10px; border-radius: 5px;">
    <h2>Debug Info:</h2>
    @if(isset($data))
        <p style="color: green;">✓ Data is passed from controller</p>
        <pre style="background: white; padding: 10px;">{{ print_r($data['stats'] ?? 'No stats', true) }}</pre>
    @else
        <p style="color: red;">✗ No data from controller</p>
    @endif
</div>
@endsection