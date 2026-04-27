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
                    <h3>Presences</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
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
                    Craete Presences
                </h5>

            </div>
            <div class="card-body">
                <div class="table-responsive datatable-minimal mt-4">
                    @if (session('role') == 'HR')
                        <form action="{{ route('presences.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="employees_id" class="form-label">Employees Id</label>
                                <select class="form-control" id="employees_id" name="employees_id" required>
                                    <option value="">Select Employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->fullname }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="check_in" class="form-label">Check In</label>
                                <input type="date" class="form-control date @error('check_in')
                                    is-invalid
                                @enderror" id="check_in" name="check_in" required>
                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="check_out" class="form-label">Check Out</label>
                                <input type="date" class="form-control date @error('check_out')
                                    is-invalid
                                @enderror" id="check_out" name="check_out" required>
                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control date @error('date')
                                    is-invalid
                                @enderror" id="date" name="date" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select type="text" class="form-control @error('status')
                                    is-invalid
                                @enderror" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="present">Present</option>
                                    <option value="pending">Pending</option>
                                    <option value="absent">Absent</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Create Task</button>
                            <a href="{{ route('presences.index') }}" class="btn btn-secondary">Back To Lits</a>
                        </form>
                    @else
                    
                        <form action="{{ route('presences.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <b>Note</b> : Mohon ijin kan akses lokasi, supaya bisa abesen
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Latitude</label>
                                <input type="text" class="form-control @error('latitude')
                                    is-invalid
                                @enderror" id="latitude" name="latitude" required>
                                @error('latitude')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">longitude</label>
                                <input type="text" class="form-control @error('longitude')
                                    is-invalid
                                @enderror" id="longitude" name="longitude" required>
                                @error('longitude')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <iframe src="" width="500" height="300" scrolling="no" marginheight="0" frameborder="0"></iframe>
                            </div>

                            <button type="submit" class="btn btn-primary" id="btn-present" >Present</button>
                        </form>

                    @endif
                </div>
            </div>
        </div>
    </section>
    <script>
        const iframe = document.querySelector('iframe');
        const officelat = -6.1984777386617935;
        const officelot = 106.51795333346584;
        const threshold = 0.01;

        document.addEventListener('DOMContentLoaded', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lot = position.coords.longitude;

                    // isi input
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lot;

                    // tampilkan map
                    iframe.src = `https://www.google.com/maps?q=${lat},${lot}&output=embed`;

                    // hitung jarak sederhana
                    const distance = Math.sqrt(
                        Math.pow(lat - officelat, 2) +
                        Math.pow(lot - officelot, 2)
                    );

                    if (distance <= threshold) {
                        alert('kamu di kantor, selamat kerja');
                        document.getElementById('btn-present').removeAttribute('disabled');
                    } else {
                        alert('absen gagal kamu jauh dari kantor');
                    }
                });
            } else {
                alert('Browser tidak support geolocation');
            }
        });
    </script>


@endsection
