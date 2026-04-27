@extends('layouts.dashboard.index')
@section('content') <header class="mb-3"> <a href="#" class="burger-btn d-block d-xl-none"> <i
                class="bi bi-justify fs-3"></i> </a> </header>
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
    </div> <!-- Minimal jQuery Datatable start -->
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"> Presence List </h5>
                <div class="d-flex ">
                    <a href="{{ route('presences.create') }}" class="btn btn-primary ms-auto mb-3">Add New</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive datatable-minimal mt-4"> @if (session('success'))
                <div class="alert alert-success"> {{ session('success') }} </div> @endif <table
                        class="table table-striped table-hover" id="table2">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3">Employees Id</th>
                                <th class="py-3">Check In</th>
                                <th class="py-3">Check Out</th>
                                <th class="py-3">Date</th>
                                <th class="py-3">Status</th>
                                @if (session('role') == 'HR')
                                    <th class="py-3 text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody> @foreach ($presences as $presence) <tr>
                            <td class="py-3">{{ optional($presence->employees)->fullname }}</td>
                            <td class="py-3"> {{ \Carbon\Carbon::parse($presence->check_in)->format('d M Y') }} </td>
                            <td class="py-3"> {{ \Carbon\Carbon::parse($presence->check_out)->format('d M Y') }} </td>
                            <td class="py-3"> {{ \Carbon\Carbon::parse($presence->date)->format('d M Y') }} </td>
                            <td class="py-3"> @if($presence->status == 'present') <span
                            class="badge bg-success">Present</span> @else <span
                                    class="badge bg-secondary">{{ ucfirst($presence->status) }}</span> @endif </td>
                            @if (session('role') == 'HR')
                                <td class="py-3 text-center">
                                    <div class="d-flex flex-wrap gap-2 justify-content-center"> <a
                                            href="{{ route('presences.edit', $presence->id) }}"
                                            class="btn btn-sm btn-primary"> Edit </a>
                                        <form action="{{ route('presences.destroy', $presence->id) }}" method="POST"
                                            style="display:inline"> @csrf @method('DELETE') <button type="submit"
                                                class="btn btn-danger btn-sm"> Delete </button> </form>
                                    </div>
                                </td>
                            @endif
                        </tr> @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section> <!-- Minimal jQuery Datatable end -->
@endsection
