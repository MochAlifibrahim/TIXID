@extends('template.app')

@section('content')
<div class="container my-5">
    @if (Session::get('succes'))
            <div class="alert alert-success">{{ Session::get('succes') }}</div>
        @endif  
    <div class="d-flex justify-content-end">
    <a href="{{route('admin.movies.index')}}" class="btn btn-primary">Kembali</a>
</div>
<h5 class="mb-3">Data film</h5>
<table class="table table-bordered">
    <tr>
        <th>#</th>
        <th>Poster</th>
        <th>Judul</th>
        <th>Status Aktif</th>
        <th>Aksi</th>
    </tr>
     @foreach ($movies as $key => $item)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120" alt="Gambar">
                    </td>
                    <td>{{ $item['title'] }}</td>
                    <td class="text-center">
                        @if ($item['actived'] == 1)
                            <span class="badge badge-primary">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="d-flex gap-2 justify-content-center">
                        <form action="{{ route('admin.movies.restore', $item['id'])}}" method="POST">
                         @csrf
                            @method('PATCH')
                         <button type="submit" class="btn btn-success">Kembalikan</button>
                         </form>
                        <form action="{{ route('admin.movies.deletePermanen', $item['id'])}}" method="POST">
                           @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
 </div>
@endsection