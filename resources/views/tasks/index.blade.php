@extends('layouts.tasks')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"> Tasks List</h5>
                    @if(auth()->user()->role !== 'admin')
                        <a href="{{ route('tasks.create') }}" class="btn btn-light text-primary fw-bold btn-sm shadow-sm">➕ Create New Task</a>
                    @endif
                </div>

                <div class="card-body p-0">
                    @if($tasks->isEmpty())
                        <div class="p-5 text-center text-muted">
                            <h5 class="mb-0">No tasks found. Create one to get started!</h5>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Title</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        @if(auth()->user()->role === 'admin')
                                            <th>Assigned User</th>
                                        @endif
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $task)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-semibold text-dark">{{ $task->title }}</div>
                                                <small class="text-muted d-block text-truncate" style="max-width: 300px;">{{ $task->description ?? 'No description.' }}</small>
                                            </td>
                                            <td>
                                                @if($task->status === 'Pending')
                                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                                @elseif($task->status === 'In Progress')
                                                    <span class="badge bg-info text-dark px-3 py-2">In Progress</span>
                                                @else
                                                    <span class="badge bg-success px-3 py-2">Completed</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>
                                            </td>
                                            @if(auth()->user()->role === 'admin')
                                                <td>
                                                    <span class="badge bg-secondary px-2 py-1">{{ $task->user->name ?? 'N/A' }}</span>
                                                </td>
                                            @endif
                                            <td class="text-end pe-4">
                                                <div class="d-inline-flex gap-2">
                                                    @if(auth()->user()->role === 'admin' || $task->user_id === auth()->id())
                                                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-primary btn-sm px-3">Edit</a>
                                                    @endif

                                                    @if(auth()->user()->role === 'admin')
                                                        <button type="button" class="btn btn-outline-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#deleteTaskModal" data-task-id="{{ $task->id }}" data-task-title="{{ $task->title }}">
                                                            Delete
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Task Confirmation Modal -->
<div class="modal fade" id="deleteTaskModal" tabindex="-1" aria-labelledby="deleteTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold" id="deleteTaskModalLabel">⚠️ Delete Task</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 text-center">
                <div class="text-danger mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" fill="currentColor" class="bi bi-exclamation-triangle-fill" viewBox="0 0 16 16">
                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                    </svg>
                </div>
                <h5 class="fw-bold mb-2">Are you sure you want to delete this task?</h5>
                <p class="text-muted mb-0">
                    Task name: "<strong id="deleteTaskTitle" class="text-dark"></strong>"<br>
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer bg-light border-0 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary px-4 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteTaskForm" action="" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4 fw-semibold shadow-sm">Confirm Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var deleteTaskModal = document.getElementById('deleteTaskModal');
        if (deleteTaskModal) {
            deleteTaskModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var taskId = button.getAttribute('data-task-id');
                var taskTitle = button.getAttribute('data-task-title');
                
                var form = deleteTaskModal.querySelector('#deleteTaskForm');
                var titleSpan = deleteTaskModal.querySelector('#deleteTaskTitle');
                
                form.action = '/tasks/' + taskId;
                titleSpan.textContent = taskTitle;
            });
        }
    });
</script>
@endsection
