@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>

        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi-person-circle fs-1 me-3"></i>
                    <h5 class="mb-0">{{ $user->name }}</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" class="form-control"
                        value="{{ $user->name }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" class="form-control"
                        value="{{ $user->email }}" readonly>
                </div>
            </div>
        </div>
    </div>
@endsection
