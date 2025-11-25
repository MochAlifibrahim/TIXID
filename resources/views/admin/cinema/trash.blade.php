@extends('template.app')
@section('content')
    <div class="container mt-3">
        @if (Session::get('succes'))
            <div class="alert alert-success">{{ Session::get('succes') }}</div>
        @endif
        @if (Session::get('error'))
        <div class="alrt alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end">
              <a href="{{route('admin.cinemas.index')}}" class="btn btn-primary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($cinemas as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['location'] }}</td>
                    <td class="d-flex gap-2 justify-content-center">
                        <form action="{{ route('admin.cinemas.restore', $item['id'])}}" method="POST">
                         @csrf
                            @method('PATCH')
                         <button type="submit" class="btn btn-success">Kembalikan</button>
                         </form>
                        <form action="{{ route('admin.cinemas.deletePermanen', $item['id'])}}" method="POST">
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
