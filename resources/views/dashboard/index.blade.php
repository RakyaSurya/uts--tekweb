@extends('layouts.app')
@section('content_title','Dashboard')
@section('content')
<div class="card">
    <div class="card-body">
        Welcome to Web POS, <strong class="Capitalize">{{ auth()->user()->name }}</strong>
    </div>
</div>
@endsection