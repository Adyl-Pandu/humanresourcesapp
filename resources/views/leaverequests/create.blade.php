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
                    <h3>Leave Requests</h3>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Create Leave Request</h5>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ✅ FIX ROUTE --}}
                <form action="{{ route('leave-requests.store') }}" method="POST">
                    @csrf

                    {{-- Employee --}}
                    @if(session('role') == 'HR')
                        <div class="mb-3">
                            <label class="form-label">Employee</label>
                            <select class="form-control" name="employees_id" required>
                                <option value="">Select Employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->fullname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Leave Type --}}
                    <div class="mb-3">
                        <label class="form-label">Leave Type</label>
                        <input type="text" class="form-control" name="leave_type" required>
                    </div>

                    {{-- Start Date --}}
                    <div class="mb-3">
                        <label class="form-label date">Start Date</label>
                        <input type="date" class="form-control" name="start_date" required>
                    </div>

                    {{-- End Date --}}
                    <div class="mb-3">
                        <label class="form-label date">End Date</label>
                        <input type="date" class="form-control" name="end_date" required>
                    </div>
                    @if(session('role') == 'HR')
                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status" required>
                                <option value="">Select Status</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </section>
@endsection
