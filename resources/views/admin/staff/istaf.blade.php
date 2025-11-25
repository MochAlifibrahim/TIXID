@extends('template.app')
@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
             <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.users.cstaf') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Admin & Staff)</h5>
        <table class="table table-bordered">
            <table class="table table-bordered" id="tableStaff">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
           @push('script')
    <script>
        $(function() {
            $("#tableStaff").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false,
                        searchable: false },
                    { data: 'name', name: 'name', orderable: true,
                        searchable: true },
                     { data: 'email', name: 'email', orderable: true,
                        searchable: true },
                    { data: 'userBadge', name: 'userBadge', orderable: true,
                        searchable: true },
                    { data: 'btnActions', name: 'btnActions', orderable: false,
                        searchable: false },
                ]
            })
        }) 
    </script>
@endpush
        </table>
    </div>
@endsection
