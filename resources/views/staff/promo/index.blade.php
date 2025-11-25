@extends('template.app')
@section('content')
    <div class="container mt-3">
        @if (Session::get('succes'))
            <div class="alert alert-success">{{ Session::get('succes') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promo.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promo.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered">
            <table class="table table-bordered" id="tablePromo">
            <thead>
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>  
            </thead>
        </table>
    </div>
@endsection

 @push('script')
    <script>
        $(function() {
            $("#tablePromo").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.promo.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false,
                        searchable: false },
                    { data: 'promo_code', name: 'promo_code', orderable: true,
                        searchable: true },
                     { data: 'discount', name: 'discount', orderable: true,
                        searchable: true },
                    { data: 'btnActions', name: 'btnActions', orderable: false,
                        searchable: false },
                ]
            })
        }) 
    </script>
@endpush