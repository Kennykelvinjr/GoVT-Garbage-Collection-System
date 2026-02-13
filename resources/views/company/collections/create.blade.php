@extends('layouts.vertical')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Create Collection Task</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('company.collections.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="household_id" class="form-label">Select Household</label>
                        <select name="household_id" id="household_id" class="form-control" required>
                            <option value="">-- Select Household --</option>
                            @foreach($households as $household)
                                <option value="{{ $household->id }}">{{ $household->address }} ({{ $household->street->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Create Task</button>
                    <a href="{{ route('company.collections.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
