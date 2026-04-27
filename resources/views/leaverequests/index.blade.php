@extends('layouts.dashboard.index')
@section('content') <header class="mb-3"> <a href="#" class="burger-btn d-block d-xl-none"> <i
                class="bi bi-justify fs-3"></i> </a> </header>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="order-last col-12 col-md-6 order-md-1">
                    <h3>Leave Request</h3>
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
    </div> <!-- Minimal jQuery Datatable start -->
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"> Leave Request List </h5>
                <div class="d-flex ">
                    <a href="{{ route("leave-requests.create") }}" class="mb-3 btn btn-primary ms-auto">Add New</a>
                </div>
            </div>
            <div class="card-body">
                <div class="mt-4 table-responsive datatable-minimal"> @if (session('success'))
                <div class="alert alert-success"> {{ session('success') }} </div> @endif <table
                        class="table table-striped table-hover" id="table2">
                        <thead class="table-light">

                            <tr>
                                <th class="py-3">Employees Id</th>
                                <th class="py-3">Leave Type</th>
                                <th class="py-3">Start Date</th>
                                <th class="py-3">End Date</th>
                                <th class="py-3">status</th>
                                @if (session('role') == 'HR')
                                    <th class="py-3 text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leaverequests as $leaverequest)
                                <tr>
                                    <td class="text-bold-500">{{ $leaverequest->employees->fullname ?? '-' }}</td>
                                    <td>{{ $leaverequest->leave_type }}</td>
                                    <td>{{ $leaverequest->start_date }}</td>
                                    <td>{{ $leaverequest->end_date }}</td>
                                    <td class="py-3">
                                        @if($leaverequest->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($leaverequest->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @else
                                            <span class="badge bg-secondary">Rejected</span>
                                        @endif
                                    </td>
                                    @if (session('role') == 'HR')
                                        <td class="text-center">
                                            <a href="{{ route('leave-requests.edit', $leaverequest->id) }}"
                                                class="btn btn-sm btn-warning me-2">Edit</a>

                                            {{-- Confirm --}}
                                            @if($leaverequest->status == 'approved')

                                                {{-- kalau sudah approved → bisa reject --}}
                                                <form action="{{ route('leave-requests.reject', $leaverequest->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-secondary me-2"
                                                        onclick="return confirm('Reject this request?')">
                                                        Reject
                                                    </button>
                                                </form>

                                            @elseif($leaverequest->status == 'pending')

                                                {{-- kalau pending → bisa confirm --}}
                                                <form action="{{ route('leave-requests.confirm', $leaverequest->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success me-2"
                                                        onclick="return confirm('Approve this request?')">
                                                        Confirm
                                                    </button>
                                                </form>

                                            @endif
                                            {{-- Delete --}}
                                            <form action="{{ route('leave-requests.destroy', $leaverequest->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this leave request?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section> <!-- Minimal jQuery Datatable end -->
@endsection
