@extends('layouts.app')

@section('title')
    Edit Category
@endsection

@section('content')
<h1 class="mt-4">Category</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{route('categories.index')}}">Category</a>
        </li>
        <li class="breadcrumb-item active">Edit Category</li>
    </ol>
    <div class="card mt-4">
        <div class="card-header">
            Form
        </div>
        <div class="card-body">
            <form action="{{route('categories.update', $category->id)}}" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="title" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{$category->name}}">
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