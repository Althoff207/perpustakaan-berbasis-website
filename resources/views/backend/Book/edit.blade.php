@extends('layouts.app')

@section('title')
    Edit Buku
@endsection

@section('content')
<h1 class="mt-4">Book</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{route('books.index')}}">Book</a>
        </li>
        <li class="breadcrumb-item active">Edit Book</li>
    </ol>
    <div class="card mt-4">
        <div class="card-header">
            Form
        </div>
        <div class="card-body">
            <form action="{{route('books.update', $book->id)}}" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="title" class="form-label">Book Title</label>
                        <input type="text" name="title" class="form-control" id="title" value="{{$book->title}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" id="author" value="{{$book->author}}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 form-group mb-3">
                        <label for="publisher" class="form-label">Publisher</label>
                        <input type="text" name="publisher" class="form-control" id="publisher" value="{{$book->publisher}}">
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