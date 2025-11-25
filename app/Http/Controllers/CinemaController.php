<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;
use App\Models\Schedule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemasExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
    }

    public function datatables()
    {
        $cinema = Cinema::query();
        return DataTables::of($cinema)
        ->addIndexColumn()
        ->addColumn('btnActions', function($cinema) {
            $btnEdit = '<a href="'.route('admin.cinemas.edit', $cinema['id'] ).'" class=btn btn-secondary">Edit</a>';
            $btnDelete = '<form action="'. route('admin.cinemas.delete', $cinema['id']) .'"method="POST">' .
                            csrf_field() . 
                            method_field('DELETE') . ' 
                            <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';
            return '<div class="d-flex gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['btnActions'])
        ->make(true);
    }

        /**
         * Show the form for creating a new resource.
         */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ],[
            'name.required' => 'Nama bioskop harus diisi',
            'location.required' => 'Lokasi bioskop harus diisi',
            'location.min' => 'Lokasi bioskop harus diisi minimal 10 karakter'
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('succes', 'Berhasil tambah data');
        }else {
            return redirect()->back()->with('error', 'Login gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ],[
            'name.required' => 'Nama bioskop harus diisi',
            'location.required' => 'Lokasi bioskop harus diisi',
            'location.min' => 'lokasi bioskop harus diisi minimal 10 karakter'
        ]);
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('succes', 'Berhasil mengubah data');
        }else {
            return redirect()->back()->with('error', 'Gagal mengubah data');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedule = Schedule::where('cinema_id', $id)->count();
        if ($schedule) {
            return redirect()->route('admin.cinema.index')->with
            ('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jam tayang');
        }
        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('succes', 'Berhasil hapus data');
    }
   public function exportExcel()
    {
        $fileName ='data-bioskop.xlsx';
        return Excel::download(new CinemasExport, $fileName);
    }

    public function trash() {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }

    public function restore($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        $cinemas->restore();
        return redirect()->route('admin.cinemas.index', 'Berhasil mengembalikan data');
    }

    public function deletePermanen($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        $cinemas->forceDelete();
        return redirect()->back()->with('succes', 'Berhasil menghapus data permanen');
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas')); 
    }

    public function cinemaSchedule($cinema_id)
    {
        $schedules = Schedule::where('cinema_id', $cinema_id)->with
        ('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedule', compact('schedules'));
    }
}
