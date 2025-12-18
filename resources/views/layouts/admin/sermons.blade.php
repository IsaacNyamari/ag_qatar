@extends('layouts.app')
@section('title', 'Sermons')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Church Sermons</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Speaker</th>
                                    <th>Series</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sermons as $sermon)
                                    <tr>
                                        <td>{{ $sermon->title }}</td>
                                        <td>{{ $sermon->speaker ?? 'Main Pastor' }}</td>
                                        <td>
                                            @if ($sermon->series)
                                                {{ $sermon->series->title }}
                                            @else
                                                <span class="text-muted">No series</span>
                                            @endif
                                        </td>
                                        <td>{{ $sermon->created_at ? \Carbon\Carbon::parse($sermon->created_at)->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('admin.sermons.show', $sermon->id) }}"
                                                    class="btn btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.sermons.edit', $sermon->id) }}"
                                                    class="btn btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.sermons.destroy', $sermon->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger"
                                                        onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($sermons->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">No sermons found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
