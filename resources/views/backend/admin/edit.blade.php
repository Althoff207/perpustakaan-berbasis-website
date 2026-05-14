@extends('layouts.app')

@section('title')
    Edit Admin
@endsection

@section('content')
<h1 class="mt-4">Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{route('authors.index')}}">Admin</a>
        </li>
        <li class="breadcrumb-item active">Edit Admin</li>
    </ol>
    <div class="card mt-4">
        <div class="card-header">
            Form
        </div>
        <div class="card-body">
            <form action="{{route('admins.update', $admin->id)}}" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="title" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{$admin->name}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="author" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" id="username" value="{{$admin->username}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="emailAdmin" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" id="email" value="{{$admin->email}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" id="password" value="{{$admin->passwordpassword}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                        <button type="submit" class="btn btn-sm btn-danger">Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection