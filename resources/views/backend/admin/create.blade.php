@extends('layouts.app')

@section('title')
    Tambah Admin
@endsection

@section('content')
<h1 class="mt-4">Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{route('admins.index')}}">Admin</a>
        </li>
        <li class="breadcrumb-item active">Add Admin</li>
    </ol>
    <div class="card mt-4">
        <div class="card-header">
            Form
        </div>
        <div class="card-body">
            <form action="{{route('admins.store')}}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" id="username" value="{{old('username')}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" id="email" value="{{old('email')}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" id="password" value="{{old('password')}}">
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