@extends('layouts.dashboard.index')
@section('content') <header class="mb-3"> <a href="#" class="burger-btn d-block d-xl-none"> <i
                class="bi bi-justify fs-3"></i> </a> </header>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="order-last col-12 col-md-6 order-md-1">
                    <h3>Payrolls</h3>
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
                <h5 class="card-title"> Payrolls List </h5>
                <div class="d-flex ">
                    @if (session('role') == 'HR')
                        <a href="{{ route('payrolls.create') }}" class="mb-3 btn btn-primary ms-auto">AddsNew</a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="mt-4 table-responsive datatable-minimal"> @if (session('success'))
                <div class="alert alert-success"> {{ session('success') }} </div> @endif <table
                        class="table table-striped table-hover" id="table2">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3">Employees Id</th>
                                <th class="py-3">Salary</th>
                                <th class="py-3">Bonus</th>
                                <th class="py-3">Deductions</th>
                                <th class="py-3">Net Salary</th>
                                <th class="py-3">Pay Date</th>
                                <th class="py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payrolls as $payroll)
                                <tr>
                                    <td class="text-bold-500">{{ $payroll->employee->fullname ?? '-' }}</td>
                                    <td>{{ $payroll->salary }}</td>
                                    <td>{{ $payroll->bonus }}</td>
                                    <td>{{ $payroll->deductions }}</td>
                                    <td>{{ $payroll->net_salary }}</td>
                                    <td>{{ $payroll->pay_date }}</td>
                                    <td class="d-flex justify-content-center">
                                        <a href="{{ route('payrolls.show', $payroll->id) }}"
                                            class="btn btn-sm btn-info me-2">Slary Slip</a>
                                            @if (session('role') == 'HR')
                                            <a href="{{ route('payrolls.edit', $payroll->id) }}"
                                                class="btn btn-sm btn-warning me-2">Edit</a>
                                            <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this payroll?')">Delete</button>
                                            </form>
                                            @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section> <!-- Minimal jQuery Datatable end -->
@endsection
