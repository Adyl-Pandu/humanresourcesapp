@extends('layouts.dashboard.index')

@section('content')
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <h3>Statistik Overview</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12 col-lg-9">
                <div class="row">
                    {{-- TOTAL EMPLOYEES --}}
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="px-4 card-body py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="mb-2 stats-icon blue">
                                            <i class="mt-2 bi bi-people-fill d-flex justify-content-center"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="font-semibold text-muted">Employees</h6>
                                        <h6 class="mb-0 font-extrabold">{{ $totalEmployees ?? '0' }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ACTIVE TASKS --}}
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="px-4 card-body py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="mb-2 stats-icon purple">
                                            <i class="mt-2 bi bi-list-task d-flex justify-content-center"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="font-semibold text-muted">Active Tasks</h6>
                                        <h6 class="mb-0 font-extrabold">{{ $totalTasks ?? '0' }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TOTAL PAYROLL (THIS MONTH) --}}
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="px-4 card-body py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="mb-2 stats-icon green">
                                            <i class="mt-2 bi bi-cash-stack d-flex justify-content-center"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="font-semibold text-muted">Payrolls</h6>
                                        <h6 class="mb-0 font-extrabold">{{ $totalPayrolls ?? '0' }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PENDING LEAVE REQUESTS --}}
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="px-4 card-body py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="mb-2 stats-icon red">
                                            <i
                                                class="mt-2 bi bi-envelope-exclamation-fill d-flex justify-content-center"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="font-semibold text-muted">Leaves</h6>
                                        <h6 class="mb-0 font-extrabold">{{ $pendingLeaves ?? '0' }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CHART SECTION --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Attendance Overview</h4>
                            </div>
                            <div class="card-body">
                                <div id="chart-profile-visit"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDEBAR (USER PROFILE & RECENT ACTIVITY) --}}
            <div class="col-12 col-lg-3">
                <div class="card">
                    <div class="px-4 py-4 card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl">
                                <img src="{{ asset('template/dist/assets/compiled/jpg/1.jpg') }}" alt="Face 1">
                            </div>
                            <div class="ms-3 name">
                                <h5 class="font-bold">{{ Auth::user()->name ?? 'User Name' }}</h5>
                                <h6 class="mb-0 text-muted">{{ session('role') }}</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Recent Activities</h4>
                    </div>
                    <div class="pb-4 card-content">
                        {{-- Contoh List Aktivitas --}}
                        <div class="px-4 py-3 recent-message d-flex">
                            <div class="avatar avatar-lg">
                                <img src="{{ asset('template/dist/assets/compiled/jpg/4.jpg') }}">
                            </div>
                            <div class="name ms-4">
                                <h5 class="mb-1">New Leave Request</h5>
                                <h6 class="mb-0 text-muted">From: Budi Setiawan</h6>
                            </div>
                        </div>

                        <div class="px-4 py-3 recent-message d-flex">
                            <div class="avatar avatar-lg">
                                <img src="{{ asset('template/dist/assets/compiled/jpg/2.jpg') }}">
                            </div>
                            <div class="name ms-4">
                                <h5 class="mb-1">Task Completed</h5>
                                <h6 class="mb-0 text-muted">Project StockFlow Pro</h6>
                            </div>
                        </div>

                        <div class="px-4">
                            <a href="#" class='mt-3 font-bold btn btn-block btn-xl btn-outline-primary'>View All Logs</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
