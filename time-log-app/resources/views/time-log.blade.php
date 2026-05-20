@extends('layouts')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="card shadow">

            <div class="card-header">
                <h3>Time Log Form</h3>
            </div>

            <div class="card-body">
                <form method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="date" name="work_date" class="form-control" max="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <hr>

                    <table class="table" id="taskTable">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Description</th>
                                <th>Hours:Minutes</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <select name="tasks[0][project_id]" class="form-select">
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}">
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <textarea name="tasks[0][task_description]" class="form-control"></textarea>
                                </td>

                                <td>
                                    <input type="text" name="tasks[0][time]" placeholder="hh:mm" class="form-control">
                                </td>

                                <td>
                                    <button type="button" class="btn btn-danger remove">Remove</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="button-group mb-4 d-flex justify-content-between">
                        <div>
                            <button type="button" id="addTask" class="btn btn-primary">Add Task</button>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                        <a href="{{ route('leave') }}" class="btn btn-secondary ml-2">Apply Leave</a>
                    </div>
                </form>
            </div>

            <hr>

            <div class="tasks-list p-3">
                <h5 class="text-center mb-4">Added Tasks</h5>

                <table class="table table-bordered" id="taskListTable">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Description</th>
                            <th>Added for (Date)</th>
                            <th>Added on (Date/Time)</th>
                            <th>Task duration</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($timeLogs as $log)
                            <tr>
                                <td>{{ $log->project->name }}</td>
                                <td>{{ $log->task_description }}</td>
                                <td>{{ $log->work_date }}</td>
                                <td>{{ $log->created_at }}</td>
                                <td>{{ $log->formatted_time }} hrs</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let count = 1;
        $('#addTask').click(function() {
            let row = `<tr>

                <td>
                    <select name="tasks[${count}][project_id]" class="form-select">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </td>


                <td>
                    <textarea name="tasks[${count}][task_description]" class="form-control"> </textarea>
                </td>

                <td>
                    <input type="text" name="tasks[${count}][time]" placeholder="hh:mm" class="form-control">
                </td>

                <td>
                    <button type="button" class="btn btn-danger remove"> Remove </button>
                </td>

            </tr>`;

            $('#taskTable tbody').append(row);

            count++;

        });

        $(document).on('click', '.remove', function() {
            $(this).closest('tr').remove();
        });
    </script>
@endsection