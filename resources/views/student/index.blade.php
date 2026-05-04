@extends('layout.app')
@section('content')
<center>
    <h1 class="bi bi-people text-white bg-success fs-1 fw-border">WELCOME IN MY PROJECT</h1>
    <a class="bi bi-plus-circle-fill" href="{{ route('student.create') }}">ADD</a>

    @if (Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
<center>
    <table border="3" class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
           @foreach ($students as $customer)
    <tr>
        <td>{{ $customer->id }}</td>
        <td>{{ $customer->fname }}</td>
        <td>{{ $customer->lname }}</td>
        <td>
            <form action="{{ route('student.destroy', $customer->id) }}" method="POST">
                @csrf
                @method('DELETE')
                 <a class="btn btn-primary" href="{{ route('student.show', $customer->id) }}">Show</a>
            <a class="btn btn-primary" href="{{ route('student.edit', $customer->id) }}">Edit</a>

                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-success">Delete</button>
            </form>
        </td>
    </tr>
@endforeach

        </tbody>
    </table>
@endsection
</center>
