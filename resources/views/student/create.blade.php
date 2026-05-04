@extends('layout.app')
@section('content')
<center>
    <style>
        ::placeholder{
            text-align: center;
        }
    </style>
    <div class="card  w-50 rounded bg-black">
<a  class="bi bi-arrow-left"href="{{ route('student.index') }}">Back</a>
<h1 class="text-center text-white">CREATE HERE</h1>
<form action="{{ route('student.store') }}" method="POST">
    @csrf
    @method('POST')
    <input type="text" name="fname" placeholder="Enter you first name" class="form-control max-auto w-25"><br><br>
    <input type="text" name="lname" placeholder="Enter you last name" class="form-control max-auto w-25"><br><br>
    <button name="create" class="btn btn-success form-control max-auto w-25">Create</button>
</form></div>
</center>
