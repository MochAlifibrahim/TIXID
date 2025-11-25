<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;
class UserController extends Controller
{
    public function register(request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                // validasi inputan
                'first_name' => 'required|min:3',
                'last_name' => 'required|min:3',
                'email' => 'required|email|min:3',
                'password' => 'required',
            ],
            [ // validasi pesan
                'first_name.required' => 'Nama depan wajib diisi',
                'first_name.min' => 'Nama depan diisi minimal 3 karakter',
                'last_name.required' => 'Nama belakang wajib diisi',
                'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Email harus diisi dengan data yang valid',
                'password.required' => 'Password wajib diisi'
            ]
        );
        $createData = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => hash::make($request->password),
            'role' => 'user'
        ]);
        if ($createData) {
            // redirect memindahkan halaman
            // with mengrim notifikasi
            return redirect()->route('auth.login')->with('success', 'Berhasil membuat akun, Silahkan login.');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function loginAuth(request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email Harus Diisi',
            'password.required' => 'Password Harus Diisi'
        ]);
        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) { // attempt mencocokkan data
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dasboard')->with('succes', 'Berhasil Login');
            } elseif(Auth::user()->role == 'staff'){
                return redirect()->route('staff.promo.index')->with('succes', 'Berhasil Login');
            } else {
                return redirect()->route('home')->with('succes', 'Login Berhasil');
            }
        } else {
            return redirect()->back()->with('error', 'Login Gagal');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda sudah logout! silahkan login kembali untuk akses');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'staff'])->get();
        return view('admin.staff.istaf', compact('users'));
    }

    public function datatables()
    {
        $staffs = User::wherein('role', ['admin', 'staff'])->get();
        return DataTables::of($staffs)
        ->addIndexColumn()
        ->addColumn('userBadge', function($staff) {
           if ($staff->role == 'admin'){
            return '<span class="badge badge-primary">Admin</span>';
           } else{
            return '<span class="badge badge-success">Staff</span>';
           }
        })
        ->addColumn('btnActions', function($staff) {
            $btnEdit = '<a href="'.route('admin.users.estaf', $staff['id'] ).'" class=btn btn-secondary">Edit</a>';
            $btnDelete = '<form action="'. route('admin.users.dstaf', $staff['id']) .'"method="POST">' .
                            csrf_field() . 
                            method_field('DELETE') . ' 
                            <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';
            return '<div class="d-flex gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
         ->rawColumns(['userBadge', 'btnActions'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.cstaf');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => hash::make($request->password),
            'role' => 'staff'
        ]);
        if ($createData) {
            return redirect()->route('admin.users.istaf')->with('success', 'Berhasil Menambah Data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $users = User::find($id);
        return view('admin.staff.estaf', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi'
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.istaf')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.istaf')->with('success', 'Berhasil hapus data');
    }
     public function exportExcel()
    {
       $fileName = 'data-pengguna.xlsx';
       // memproses donwload
       return Excel::download(new UserExport, $fileName);
    }

     public function trash() {
        $users = User::onlyTrashed()->get();
        return view('admin.staff.trash', compact('users'));
    }

    public function restore($id)
    {
        $users = User::onlyTrashed()->find($id);
        $users->restore();
        return redirect()->route('admin.users.istaf', 'Berhasil mengembalikan data');
    }

    public function deletePermanen($id)
    {
        $users = User::onlyTrashed()->find($id);
        $users->forceDelete();
        return redirect()->back()->with('succes', 'Berhasil menghapus data permanen');
    }
}
