@extends('layouts.app')

@section('title')
    Tambah Student
@endsection

@section('content')
<h1 class="mt-4">Student</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{route('students.index')}}">Student</a>
        </li>
        <li class="breadcrumb-item active">Add Student</li>
    </ol>
    <div class="card mt-4">
        <div class="card-header">
            Form
        </div>
        <div class="card-body">
            <form action="{{route('students.store')}}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{old('name')}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="nis" class="form-label">Nis</label>
                        <input type="text" name="nis" class="form-control" id="nis" value="{{old('nis')}}">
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