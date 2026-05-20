@extends('layouts')

@section('content')
    <div class="container mt-5">
        <div class="card shadow">

            <div class="card-header">
                <h3>Apply Leave</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="/leave">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">
                                Start Date
                            </label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                        </div>
                        <div class="col-md-12 mt-3">
                            <label class="form-label">Description (optional)</label>
                            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <button class="btn btn-primary">Apply Leave</button>
                        <a href="{{ route('time-log') }}" class="btn btn-secondary ml-2">Time log</a>
                    </div>
                </form>

            </div>
        </div>

        <!-- Applied Leave List -->
        <div class="card shadow mt-4 mb-5">
            <div class="card-header">
                <h4>Applied Leaves</h4>
            </div>

            <div class="card-body">

                @if ($leaves->count())
                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Description</th>
                                <th>Total Days</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($leaves as $leave)
                                <tr>
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $leave->start_date }}
                                    </td>

                                    <td>
                                        {{ $leave->end_date }}
                                    </td>

                                    <td>
                                        {{ $leave->description }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                @else
                    <div class="alert alert-info">
                        No leave applied yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection