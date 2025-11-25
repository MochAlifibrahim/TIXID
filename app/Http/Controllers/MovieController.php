<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function home()
    {
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeMovies(Request $request)
    {
        $nameMovie = $request->search_movie;
        
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->get();
        return view('movies', compact('movies'));
    }

    public function movieSchedule($movie_id, Request $request) {
        $sortirHarga = $request->sortirHarga;
        
        if ($sortirHarga) {
            $movie = Movie::where('id', $movie_id)->with(['schedule' => function($q)
            use($sortirHarga) {
                 $q->orderBy('price', $sortirHarga);
            }, 'schedule.cinema'])->first(); 
        } else {
             $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }

        $sortirAlfabet = $request->sortirAlfabet;
        if ($sortirAlfabet == 'ASC') {
            $movie->schedule = $movie->schedule->sortBy(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        } elseif ($sortirAlfabet == 'DESC') {
            $movie->schedule = $movie->schedule->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        }

        return view('schedule.detail', compact('movie'));
    }

    public function datatables()
    {
        $movie = Movie::query();
        return DataTables::of($movie)
        ->addIndexColumn()
        ->addColumn('imgPoster', function($movie) {
            $imgUrl = asset('storage/' . $movie['poster']);
            return '<img src="'. $imgUrl .'" width="120">';
        })
        ->addColumn('activeBadge', function($movie) {
            if ($movie['actived'] == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non-Aktif</span>';
            }
        })
        ->addColumn('btnActions', function($movie){
             $btnDetail = '<button class="btn btn-primary me-1" onclick=\"showmodal('. json_encode($movie) .')\'">Detail</button>';

             $btnEdit = '<a href="'. route('admin.movies.edit', $movie['id']) .'" class="btn btn-secondary">Edit</a>';

             $btnDelete = '<form action="'. route('admin.movies.delete', $movie['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE') .'
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
                        if ($movie['actived'] == 1) {
                            $btnNonAktif = '<form action="'. route('admin.movies.nonaktif', $movie['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('PATCH') .'
                            <button type="submit" class="btn btn-danger">Non-Aktif</button>
                        </form>';
                        } else {
                        $btnNonAktif = '';
                    }
                    return '<div class= "d-flex gap-2">'. $btnDetail . $btnEdit . $btnDelete . $btnNonAktif .'</div>';
                })->rawColumns(['imgPoster', 'activeBadge', 'btnActions'])->make(True);
    }

    public function nonaktif($id)
    {
        Movie::where('id', $id)->update([
            'actived' => 0
        ]);
        return redirect()->route('admin.movies.index')->with('succes', 'Berhasil Mennonaktifkan Film');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ],
        [
            // mimes memastikan ekstensi file dalam bentuk yang dikirm
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Director film harus diisi',
            'age_rating.required' => 'Umur harus diisi',
            'poster.mimes' => 'Poster film harus diisi',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis diisi minimal 10 karakter'
        ]);
        $poster = $request->file('poster');
        $namafile = rand(1, 10). "-poster." . $poster->getClientOriginalExtension();
        $path = $poster->storeAs("poster", $namafile, "public");
        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('succes', 'Berhasil membuat data');
        }else {
            return redirect()->back()->with('error', 'Gagal membuat data');
        }

}

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movies = Movie::find($id);
        return view('admin.movie.edit', compact('movies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'title' => 'required',
                'duration' => 'required',
                'genre' => 'required',
                'director' => 'required',
                'age_rating' => 'required',
                'description' => 'required|min:10'
            ],
            [
                // mimes memastikan ekstensi file dalam bentuk yang dikirm
                'title.required' => 'Judul film harus diisi',
                'duration.required' => 'Durasi film harus diisi',
                'genre.required' => 'Genre film harus diisi',
                'director.required' => 'Director film harus diisi',
                'age_rating.required' => 'Umur harus diisi',
                'description.required' => 'Sinopsis film harus diisi',
                'description.min' => 'Sinopsis diisi minimal 10 karakter'
            ]
        );
        $movies = Movie::find($id);
        if ($request->file('poster')) {
            $postersebelumnya = storage_path('app/public/' . $movies['poster']);
            if (file_exists($postersebelumnya)) {
                unlink($postersebelumnya);
            }
            $poster = $request->file('poster');
            $namafile = uniqid() . "-poster." . $poster->getClientOriginalExtension();
            $path = $poster->storeAs("poster", $namafile, "public");
        }
        $createData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path ?? $movies['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('succes', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal mengubah data');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedule = schedule::where('movie_id', $id)->count();
        if ($schedule) {
            return redirect()->route('admin.movies.index')->with('error', 'tidak dapat menghapus data film! data tertaun dengan jam tayang');
            $movie = Movie::find($id);
            if ($movie) {
                 $postersebelumnya = storage_path('app/public/' . $movies['poster']);
            if (file_exists($postersebelumnya)) {
                unlink($postersebelumnya);
                 }
            }
        }
        Movie::where('id', $id)->Delete();
        return redirect()->route('admin.movies.index')->with('succes', 'Berhasil Hapus Data Film');
    }
    public function exportExcel()
     {
        $fileName = 'data-film.xlsx';
        // memproses donwload
        return Excel::download(new MovieExport, $fileName);
     }
    
     public function trash() {
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movies = Movie::onlyTrashed()->find($id);
        $movies->restore();
        return redirect()->route('admin.movies.index', 'Berhasil mengembalikan data');
    }

    public function deletePermanen($id)
    {
        $movies = Movie::onlyTrashed()->find($id);
        $movies->forceDelete();
        return redirect()->back()->with('succes', 'Berhasil menghapus data permanen');
    }

    public function chart() 
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);      
    }
}
