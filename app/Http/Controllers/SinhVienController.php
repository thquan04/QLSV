<?php

namespace App\Http\Controllers;

use App\Models\tanganhtuan;
use Illuminate\Http\Request;

class SinhVienController extends Controller
{
    public function index()
    {
        $sinhViens = tanganhtuan::with('diems')->get();
        return view('sinhvien.index', compact('sinhViens'));
    }

    public function create()
    {
        return view('sinhvien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ho_ten' => 'required',
            'ma_sv' => 'required|unique:sinh_viens',
        ]);

        tanganhtuan::create($request->all());
        return redirect()->route('sinhvien.index')->with('success', 'Thêm sinh viên thành công!');
    }

    public function edit($id)
    {
        $sinhVien = tanganhtuan::findOrFail($id);
        return view('sinhvien.edit', compact('sinhVien'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ho_ten' => 'required',
            'ma_sv' => 'required|unique:sinh_viens,ma_sv,' . $id,
        ]);

        $sinhVien = tanganhtuan::findOrFail($id);
        $sinhVien->update($request->all());
        return redirect()->route('sinhvien.index')->with('success', 'Cập nhật sinh viên thành công!');
    }

    public function destroy($id)
    {
        $sinhVien = tanganhtuan::findOrFail($id);
        $sinhVien->delete();
        return redirect()->route('sinhvien.index')->with('success', 'Xóa sinh viên thành công!');
    }
}
