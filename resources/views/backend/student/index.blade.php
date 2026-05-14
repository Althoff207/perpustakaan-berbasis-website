@extends('layouts.app')

@section('title')
    Student
@endsection

@section('content')
    <h1 class="mt-4">Student</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">List Student</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <div>
                Data Student

                <a href="{{route('students.create')}}" class="btn btn-sm btn-primary ms-3">Tambah Student</a>
            </div>
        </div>
        <div class="card-header">
            <table id="#bookTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Nis</th>
                        <th>Created</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $item)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$item->name}}</td>
                            <td>{{$item->nis}}</td>
                            <td>{{date('d/m/y H:i:s', strtotime($item->created_at))}}</td>
                            <td>{{date('d/m/y H:i:s', strtotime($item->updated_at))}}</td>
                            <td>
                                <a href="{{route('students.edit', $item->id)}}" class="btn btn-sm btn-success">Edit</a>

                                <form action="{{route('students.destroy', $item->id)}}" method="POST" class="d-inline-block">
                                    <input type="hidden" name="_method" value="DELETE">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('You sure you want to delete it?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('js')
    <script>
        new simpleDatatables.DataTable(document.getElementById('#bookTable'));
    </script>
@endpush
