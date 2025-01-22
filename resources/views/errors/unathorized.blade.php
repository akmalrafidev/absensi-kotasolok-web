@extends('layouts.app')

@section('content')
    <div class="text-center mt-5">
        <h1 class="display-4">Unauthorized Access</h1>
        <p class="lead">You do not have permission to access this page.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
    </div>
@endsection
