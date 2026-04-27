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
                    <h3>Task</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">DataTable jQuery</li>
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
                    Task List
                </h5>
                <div class="d-flex ">
                    @if (session('role') == 'HR')
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary ms-auto mb-3">Add New</a>
                    @endif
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
                                <th class="py-3">Title</th>
                                <th class="py-3">Description</th>
                                <th class="py-3">Assigned To</th>
                                <th class="py-3">Due Date</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    <td class="py-3">{{ Str::limit($task->title, 10) }}</td>

                                    <td class="py-3 text-muted">
                                        {{ Str::limit($task->description, 20) }}
                                    </td>

                                    <td class="py-3">{{ $task->employee->fullname }}</td>

                                    <td class="py-3">
                                        {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
                                    </td>

                                    <td class="py-3">
                                        @if($task->status == 'done')
                                            <span class="badge bg-success">Done</span>
                                        @elseif($task->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @else
                                            <span class="badge bg-secondary">Unknown</span>
                                        @endif
                                    </td>

                                    <td class="py-3 text-center">
                                        <div class="d-flex flex-wrap gap-2 justify-content-center">

                                            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-info">
                                                View
                                            </a>

                                            @if ($task->status == 'pending')
                                                <a href="{{ route('tasks.done', $task->id) }}" class="btn btn-sm btn-success">
                                                    Mark as Done
                                                </a>
                                            @elseif($task->status == 'done')
                                                <a href="{{ route('tasks.pending', $task->id) }}" class="btn btn-sm btn-warning">
                                                    Mark as Pending
                                                </a>
                                            @else
                                                <a href="#" class="btn btn-sm btn-secondary">
                                                    Unknown
                                                </a>
                                            @endif
                                            @if (session('role') == 'HR')
                                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">
                                                    Edit
                                                </a>

                                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                                    style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif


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