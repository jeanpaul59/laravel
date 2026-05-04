@extends('layout.app')
@section('content')
<div class="card w-50">
    <a class="bi bi-arrow-right" href="{{ route('student.index') }}">Back</a>
    <h1><strong>Update Customers</strong></h1>
  @if($errors->any())
<div>
    <ul>
        @foreach ($errors->all() as $error )
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
    <form action="{{ route('student.update',$students->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="id" value="{{ $students->id }}"><br><br>
        <input type="text" name="fname" value="{{ $students->fname }}"><br><br>
        <input type="text" name="lname" value="{{ $students->lname }}"><br><br>
     <button name="update" onclick="return conform('are you sure you want to update this customer?')">update</button>
    </form>
</div>
