@extends('layouts.dashboard.index')

@section('content')
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="order-last col-12 col-md-6 order-md-1">
                    <h3>Presences</h3>
                </div>
                <div class="order-first col-12 col-md-6 order-md-2">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Minimal jQuery Datatable start -->
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Edit Presences
                </h5>

            </div>
            <div class="card-body">
                <div class="mt-4 table-responsive datatable-minimal">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('presences.update', $presence->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="employees_id" class="form-label">Employees Id</label>
                            <select class="form-control" id="employees_id" name="employees_id" required>
                                <option value="">Select Employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $employee->id == $presence->employees_id ? 'selected' : '' }}>
                                        {{ $employee->fullname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="check_in" class="form-label">Check In</label>
                            <input type="date" class="form-control date @error('check_in')
                                is-invalid
                            @enderror" value="{{ old('check_in') }}" id="check_in" name="check_in" required>
                            @error('check_in')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="check_out" class="form-label">Check Out</label>
                            <input type="date" class="form-control date @error('check_out')
                                is-invalid
                            @enderror" value="{{ old('check_out') }}" id="check_out" name="check_out" required>
                            @error('check_out')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control date @error('date')
                                is-invalid
                            @enderror" value="{{ old('date') }}" id="date" name="date" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select type="text" class="form-control @error('status')
                                is-invalid
                            @enderror" value="{{ old('status') }}" id="status" name="status" required>
                                <option value="present" {{ $presence->status == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="leave" {{ $presence->status == 'leave' ? 'selected' : '' }}>Leave</option>
                                <option value="absent" {{ $presence->status == 'absent' ? 'selected' : '' }}>Absent</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Create Task</button>
                        <a href="{{ route('presences.index') }}" class="btn btn-secondary">Back To Lits</a>
                    </form>
                </div>
            </div>
        </div>

    </section>
    <!-- Minimal jQuery Datatable end -->


@endsection
