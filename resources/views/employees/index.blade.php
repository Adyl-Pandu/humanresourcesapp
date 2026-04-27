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
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Employees</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">DataTable Employees</li>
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
                    Employees List
                </h5>
                <div class="d-flex ">
                    <a href="{{ route('employees.create') }}" class="btn btn-primary ms-auto mb-3">Add New Employees</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive datatable-minimal mt-4">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <table class="table table-striped table-hover" id="table2">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3">Full Name</th>
                                <th class="py-3">Email</th>
                                <th class="py-3">Department Id</th>
                                <th class="py-3">Role Id</th>
                                <th class="py-3">Salary</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-center">Option</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($employees as $employee)
                                <tr>
                                    <td class="py-3">{{ $employee->fullname }}</td>
                                    <td class="py-3">{{ $employee->email }}</td>
                                    <td class="py-3">{{ $employee->department->name }}</td>
                                    <td class="py-3">{{ $employee->role->title }}</td>
                                    <td class="py-3">{{ number_format($employee->salary) }}</td>
                                    <td class="py-3">
                                        @if ($employee->status == 'active')
                                            <a href="#" class="btn btn-sm btn-success">
                                                <span>{{ ucfirst($employee->status) }}</span>
                                            </a>
                                        @else
                                            <a href="#" class="btn btn-sm btn-danger">
                                                <span>{{ ucfirst($employee->status) }}</span>
                                            </a>
                                        @endif
                                    </td>

                                    <td class="py-3 text-center">
                                        <div class="d-flex flex-wrap gap-2 justify-content-center">

                                            <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-sm btn-info">
                                                View
                                            </a>

                                            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                                style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confrim('are you sure')">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>
    <!-- Minimal jQuery Datatable end -->


@endsection
