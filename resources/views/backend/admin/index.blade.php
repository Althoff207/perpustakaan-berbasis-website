@extends('layouts.app')

@section('title')
    Admin
@endsection

@section('content')
    <h1 class="mt-4">Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">List Admin</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <div>
                Data Admin

                <a href="{{route('admins.create')}}" class="btn btn-sm btn-primary ms-3">Tambah Admin</a>
            </div>
        </div>
        <div class="card-header">
            <table id="#adminTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Created</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $item)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$item->name}}</td>
                            <td>{{$item->username}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->password}}</td>
                            <td>{{date('d/m/y H:i:s', strtotime($item->created_at))}}</td>
                            <td>{{date('d/m/y H:i:s', strtotime($item->updated_at))}}</td>
                            <td>
                                <a href="{{route('admins.edit', $item->id)}}" class="btn btn-sm btn-success">Edit</a>

                                <form action="{{route('admins.destroy', $item->id)}}" method="POST" class="d-inline-block">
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
