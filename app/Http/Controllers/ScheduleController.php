<?php

namespace App\Http\Controllers;

use App\Exports\ScheduleExport;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;


class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinema = Cinema::all();
        $movie = Movie::all();
        $schedule = schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinema', 'movie', 'schedule'));
    }

    public function datatables()
    {
        $schedule = Schedule::with(['cinema', 'movie'])->get();
        return DataTables::of($schedule)
        ->addIndexColumn()
        ->addColumn('cinemaName', function($schedule) {
            return $schedule->cinema->name;
        })
         ->addColumn('movieTitle', function($schedule) {
            return $schedule->movie->title;
        })
         ->addColumn('priceFormatted', function($schedule) {
            return 'Rp' . number_format($schedule->price,0,',','.');
        })
         ->addColumn('hours', function($schedule) {
            if (is_array($schedule->hours)) {
                $list = '<ul class="mb-0">';
                foreach ($schedule->hours as $hour) {
                    $list .= "<li>{$hour}</li>"; 
                }
                $list .= "</ul>";
                return $list;
            }
            return $schedule->hours;
        })

        ->addColumn('btnActions', function($promo) {
            $btnEdit = '<a href="'.route('staff.promo.edit', $promo['id'] ).'" class=btn btn-secondary">Edit</a>';
            $btnDelete = '<form action="'. route('staff.promo.delete', $promo['id']) .'"method="POST">' .
                            csrf_field() . 
                            method_field('DELETE') . ' 
                            <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';

            return '<div class="d-flex gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['cinemaName', 'movieTitle', 'priceFormatted', 'hours', 'btnActions'])
        ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ],[
            'cinema_id.required' => 'Bioskop Harus Di Pilih',
            'movie_id.required' => 'Film harus Dipilih',
            'price.required' => 'Harga Harus Di isi',
            'hours.*.required' => 'Jam Tayang Harus Di Isi Minimal 1 Data',
            'hours.*.date_format' => 'Jam Tayang Harus Di Isi Dengan Jam :Menit'
        ]);

        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');

        $hoursBefore = $hours ?? [];
        $mergeHours = array_merge($hoursBefore, $request->hours);
        $newhours = array_unique($mergeHours);

        $createData = Schedule::UpdateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            'hours' => $newhours
        ]);



        $createData = Schedule::create([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedule.index')->with('succes', 'Berhasil menambah jadwal');
        } else { 
            return redirect()->back()->wirh('error', 'Jadwal gagal di tambahkan');
        }
    }   

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => ' required|numeric',
             'hours.*' => ' required|date_format:H:i'
        ], [
            'price.required' => 'harga harus di isi',
            'price.numeric' => 'harga harus di isi dengan angka',
            'hours.*.date_format' => 'Jam tayang harus di isi dengan format jam:menit',
        ]);

        if($updatedata){
            return redirect()->route('staff.schedule.index')->with
            ('success', 'berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'gagal coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */ 
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->Delete();
        return redirect()->route('staff.schedule.index')->with('succes', 'data berhasil di hapus!');
    }

    public function trash() {
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedule.index')->with('succes', 'Berhasil mengembalikan data');
    }

    public function deletePermanen($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->back()->with('succes', 'Berhasil menghapus data permanen');
    }

    public function exportExcel()
    {
        $filename = 'Jadwal-tayang.xlsx';
        return Excel::download(new ScheduleExport, $filename);
    }
}



