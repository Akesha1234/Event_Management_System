@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>Event Details</h2>
                <div>
                    <a href="{{ route('events.edit', $event) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Title:</dt>
                    <dd class="col-sm-9">{{ $event->title }}</dd>
                    
                    <dt class="col-sm-3">Description:</dt>
                    <dd class="col-sm-9">{{ $event->description ?? 'No description' }}</dd>
                    
                    <dt class="col-sm-3">Location:</dt>
                    <dd class="col-sm-9">{{ $event->location }}</dd>
                    
                    <dt class="col-sm-3">Start Date:</dt>
                    <dd class="col-sm-9">{{ $event->start_at->format('l, F j, Y \a\t g:i A') }}</dd>
                    
                    <dt class="col-sm-3">End Date:</dt>
                    <dd class="col-sm-9">{{ $event->end_at->format('l, F j, Y \a\t g:i A') }}</dd>
                    
                    <dt class="col-sm-3">Duration:</dt>
                    <dd class="col-sm-9">{{ $event->start_at->diffForHumans($event->end_at, true) }}</dd>
                    
                    <dt class="col-sm-3">Capacity:</dt>
                    <dd class="col-sm-9">{{ $event->capacity ?? 'Unlimited' }}</dd>
                    
                    <dt class="col-sm-3">Status:</dt>
                    <dd class="col-sm-9">
                        <span class="badge bg-{{ 
                            $event->status == 'published' ? 'success' : 
                            ($event->status == 'cancelled' ? 'danger' : 'secondary') 
                        }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </dd>
                    
                    <dt class="col-sm-3">Created:</dt>
                    <dd class="col-sm-9">{{ $event->created_at->diffForHumans() }}</dd>
                    
                    <dt class="col-sm-3">Last Updated:</dt>
                    <dd class="col-sm-9">{{ $event->updated_at->diffForHumans() }}</dd>
                </dl>
                
                <div class="mt-4">
                    <a href="{{ route('events.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection