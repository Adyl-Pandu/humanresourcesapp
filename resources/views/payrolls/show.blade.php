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
    </div>

    <!-- Minimal jQuery Datatable start -->
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Ditail Payolls
                </h5>

            </div>
            <div class="card-body">
                <div id="print-area">
                    <div class="mt-4">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <div class="border-0 shadow-sm card">
                                    <div class="card-body">
                                        <h6 class="text-muted">Employee</h6>
                                        <h5 class="fw-bold">{{ $payroll->employee->fullname }}</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 col-md-6">
                                <div class="border-0 shadow-sm card">
                                    <div class="card-body">
                                        <h6 class="text-muted">Pay Date</h6>
                                        <h5 class="fw-bold">{{ $payroll->pay_date }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <div class="text-center border-0 shadow-sm card">
                                    <div class="card-body">
                                        <h6 class="text-muted">Salary</h6>
                                        <h4 class="fw-bold text-primary">
                                            Rp {{ number_format($payroll->salary, 0, ',', '.') }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 col-md-4">
                                <div class="text-center border-0 shadow-sm card">
                                    <div class="card-body">
                                        <h6 class="text-muted">Bonus</h6>
                                        <h4 class="fw-bold text-success">
                                            Rp {{ number_format($payroll->bonus, 0, ',', '.') }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 col-md-4">
                                <div class="text-center border-0 shadow-sm card">
                                    <div class="card-body">
                                        <h6 class="text-muted">Deductions</h6>
                                        <h4 class="fw-bold text-danger">
                                            Rp {{ number_format($payroll->deductions, 0, ',', '.') }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 border-0 shadow-sm card">
                            <div class="text-center card-body">
                                <h6 class="text-muted">Net Salary</h6>
                                <h2 class="fw-bold text-dark">
                                    Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="gap-2 mt-4 d-flex">
                    <button class="btn btn-primary" id="printButton">
                        🖨 Print
                    </button>

                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                </div>

            </div>
        </div>

    </section>

    <script>
        document.getElementById('printButton').addEventListener('click', function () {
            let printContents = document.getElementById('print-area').innerHTML;
            let originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;

            location.reload(); // penting biar balik normal
        });
    </script>
@endsection
