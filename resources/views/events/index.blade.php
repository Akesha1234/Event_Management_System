@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Events List</h1>
    <a href="{{ route('events.create') }}" class="btn btn-primary">Create New Event</a>
</div>

<form method="GET" action="{{ route('events.index') }}" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by title or location..." 
               value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
        @if(request('search'))
            <a href="{{ route('events.index') }}" class="btn btn-outline-danger">Clear</a>
        @endif
    </div>
</form>

@if($events->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Capacity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $event->start_at->format('M d, Y H:i') }}</td>
                    <td>{{ $event->end_at->format('M d, Y H:i') }}</td>
                    <td>
                        <span class="badge bg-{{ 
                            $event->status == 'published' ? 'success' : 
                            ($event->status == 'cancelled' ? 'danger' : 'secondary') 
                        }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </td>
                    <td>{{ $event->capacity ?? 'Unlimited' }}</td>
                    <td>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination (Bonus) -->
    {{ $events->links() }}
@else
    <div class="alert alert-info">
        No events found. <a href="{{ route('events.create') }}">Create your first event</a>
    </div>
@endif
@endsection