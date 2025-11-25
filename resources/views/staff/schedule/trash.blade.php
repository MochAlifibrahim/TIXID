@extends('template.app')
@section('content')
    <div class="container my-3">
        <div class="d-flex justify-content-end">
            <a href="{{route('staff.schedule.index')}}" class="btn btn-primary">Kembali</a>
        </div>
    </div>
    <h3 class="my-3">Data Jadwal tayangan</h3>
    @if (Session::get('succes'))
        <div class="alert alert-success">{{ Session::get('succes')   }}</div>
    @endif
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama Bioskop</th>
            <th>Judul Film</th>
            <th>Jam Tayang</th>
            <th>Aksi</th>
        </tr>
        @foreach ($scheduleTrash as $key => $schedule)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $schedule['cinema']['name'] }}</td>
            <td>{{ $schedule['movie']['title'] }}</td>
             <td>
                <ul>
                    @foreach ($schedule['hours'] as $hours)
                    <li>{{$hours}}</li>
                    @endforeach
                </ul>
            </td>

            <td class="d-flex gap-2 justify-content-center">
                 <form action="{{ route('staff.schedule.restore', $schedule['id'])}}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success">Kembalikan</button>
                </form>
                 <form action="{{ route('staff.schedule.deletePermanen', $schedule['id'])}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
                 </form>
             </td>
         </tr>
      @endforeach
@endsection