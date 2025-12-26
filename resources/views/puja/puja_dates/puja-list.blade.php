<!-- resources/views/pujas/dates.blade.php -->
@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="container">
    <h2>{{ $puja->name }} - Puja Dates</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dates as $date)
            <tr>
                <td>{{ $date->date }}</td>
                <td>
                    <!-- Optional: Add edit or delete actions -->
                    <form action="{{ route('remedies.date.destroy', ['id' => $date->id, 'puja_id' => $puja->id]) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('remedies.dates.add') }}" class="btn btn-success">Add New Date</a>
</div>
@endsection
