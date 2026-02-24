@extends('layouts.layout')

@section('content')
<h1>Laravel Features</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Feature Name</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        @foreach($features as $feature)
        <tr>
            <td>{{ $feature->id }}</td>
            <td>{{ $feature->name }}</td>
            <td>{{ $feature->description }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<p>&copy; 2026 Web Development Technologies - Midterm Exam</p>
@endsection