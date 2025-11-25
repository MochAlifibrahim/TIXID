@extends('template.app')
@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.users.istaf')}}" class="btn btn-primary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Admin & Staff)</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($users as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    <td class="text-center">
                        @if ($item['role'] == 'admin')
                            <span class="badge badge-primary">Admin</span>
                        @elseif ($item['role'] == 'staff')
                            <span class="badge badge-success">Staff</span>
                        @endif
                    </td>
                    <td class="d-flex gap-2 justify-content-center">
                         <form action="{{ route('admin.users.restore', $item['id'])}}" method="POST">
                         @csrf
                            @method('PATCH')
                         <button type="submit" class="btn btn-success">Kembalikan</button>
                         </form>
                        <form action="{{ route('admin.users.deletePermanen', $item['id'])}}" method="POST">
                           @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection