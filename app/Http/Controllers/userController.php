<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\userModel;

class userController extends Controller
{
    public function index()
    {
        $users = userModel::orderBy('updated_at')->get();
        return view('user.index', compact('users'));
    }
    public function show($id)
    {
        $user = userModel::findOrFail($id);
        return view('user.show', compact('user'));
    }
    public function create()
    {
        return view('user.create');
    }
        public function store(Request $request)
    {
        $request->validate([
        'kode' => 'required|string|max:20|unique:users,kode',
        'nama' => 'required|string|max:100',
        'jenjang' => 'required|string|max:20',
        'akreditasi' => 'required|string|max:10',
        'keterangan' => 'required|string',
    ]);
        userModel::create([
        'kode' => $request->kode,
        'nama' => $request->nama,
        'jenjang' => $request->jenjang,
        'akreditasi' => $request->akreditasi,
        'keterangan' => $request->keterangan,
    ]);
        return redirect()->route('user.index')
        ->with('success', 'Data user berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = userModel::findOrFail($id);
        return view('user.edit',
        compact('user'));
    }
    public function update(Request $request, $id){
        $user = userModel::findOrFail($id);
        $request->validate([
            'kode' => 'required|string|max:20|unique:users,kode,' . $id,
            'nama' => "required|string|max:100",
            'jenjang' => 'required|string|max:20',
            'akreditasi' => 'required|string|max:10',
            'keterangan' => 'required|string',
        ]);
        $user->update([
            'kode' => $request->kode,
            'nama'=> $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
                
        ]);
        return redirect()->route('user.index')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
