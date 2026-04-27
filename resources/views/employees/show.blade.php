@extends('layouts.dashboard.index')

@section('content')
    {{-- Header untuk Mobile --}}
    <header class="mb-3 d-block d-xl-none">
        <a href="#" class="burger-btn">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <div class="page-title mb-4"> {{-- Tambah margin bottom --}}
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3 class="fw-bold">Employee Details</h3> {{-- Nama lebih profesional --}}
                    <p class="text-subtitle text-muted">Detailed information about the employee.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb mt-2"> {{-- Sedikit margin top agar sejajar teks kiri --}}
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
                            <li class="breadcrumb-item active" aria-current="page">View Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Employee Information</h5>

        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <strong>Full Name:</strong> {{ $employee->fullname }}
            </li>
            <li class="list-group-item">
                <strong>Email:</strong> {{ $employee->email }}
            </li>
            <li class="list-group-item">
                <strong>Phone Number:</strong> {{ $employee->phone_number }}
            </li>
            <li class="list-group-item">
                <strong>Address:</strong> {{ $employee->address }}
            </li>
            <li class="list-group-item">
                <strong>Birth Date:</strong>
                {{ \Carbon\Carbon::parse($employee->birth_date)->format('d F Y') }}
            </li>
            <li class="list-group-item">
                <strong>Hire Date:</strong>
                {{ \Carbon\Carbon::parse($employee->hire_date)->format('d F Y') }}
            </li>
            <li class="list-group-item">
                <strong>Department:</strong>
                {{ $employee->department->name ?? '-' }}
            </li>
            <li class="list-group-item">
                <strong>Role:</strong>
                {{ $employee->role->title ?? '-' }}
            </li>
            <li class="list-group-item">
                <strong>Status:</strong>
                <span class="badge bg-success">{{ $employee->status }}</span>
            </li>
            <li class="list-group-item">
                <strong>Salary:</strong>
                Rp {{ number_format($employee->salary, 0, ',', '.') }}
            </li>
        </ul>
    </div>
@endsection
