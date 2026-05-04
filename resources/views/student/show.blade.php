@extends('layout.app')
@section('content')
<br><br><br>
<center>
<div class="card w-50">
    <div class="card-body">
        <h1 class="card-titlen  text-white bg-success rounded">All Details About this Id</h1>
        <p class="card-text"><strong>ID: </strong>{{ $students->id }}</p>
        <p class="card-text"><strong>FIRST NAME: </strong>{{ $students->fname }}</p>
        <p class="card-text"><strong>LAST NAME: </strong>{{ $students->lname }}</p>
    </div>
</div></center>
