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
                    <h3 class="fw-bold">Task Management</h3> {{-- Nama lebih profesional --}}
                    <p class="text-subtitle text-muted">Detailed information about the assigned task.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb mt-2"> {{-- Sedikit margin top agar sejajar teks kiri --}}
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Task</a></li>
                            <li class="breadcrumb-item active" aria-current="page">View Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8"> {{-- Responsif lebar pada layar besar --}}
                <div class="card shadow border-0"> {{-- Shadow lebih tegas sedikit --}}

                    {{-- Header dengan aksen garis bawah --}}
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-dark">Task Information</h5>
                        <span
                            class="badge rounded-pill {{ $task->status == 'done' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
                            <i class="bi {{ $task->status == 'done' ? 'bi-check-circle' : 'bi-clock' }} me-1"></i>
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>

                    <div class="card-body p-4 p-md-5"> {{-- Tambah padding lebih besar di layar desktop --}}
                        {{-- Judul Task & Deskripsi --}}
                        <div class="mb-5">
                            <h2 class="text-primary fw-bold mb-3">{{ $task->title }}</h2>
                            <p class="text-muted fs-5 lh-base" style="max-width: 90%;">
                                {{ $task->description }}
                            </p>
                        </div>

                        <div class="row g-4 pt-2">
                            {{-- Info Karyawan --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded-4 d-flex align-items-center transition-hover">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-person-badge text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block text-uppercase ls-1 fw-semibold"
                                            style="font-size: 0.7rem;">Assigned To</small>
                                        <span class="fw-bold fs-6 text-dark">{{ $task->employee->fullname }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Info Deadline --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded-4 d-flex align-items-center transition-hover">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-calendar-check text-info fs-4"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block text-uppercase ls-1 fw-semibold"
                                            style="font-size: 0.7rem;">Due Date</small>
                                        <span
                                            class="fw-bold fs-6 text-dark">{{ \Carbon\Carbon::parse($task->due_date)->format('d F Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer dengan tombol yang lebih proporsional --}}
                    <div class="card-footer bg-light border-0 p-4 d-flex justify-content-between align-items-center">
                        <a href="{{ route('tasks.index') }}"
                            class="btn btn-link text-decoration-none text-secondary fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Back to List
                        </a>
                        <div class="gap-2 d-flex">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-pencil-square me-1"></i> Edit Task
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
