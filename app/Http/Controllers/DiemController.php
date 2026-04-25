<?php

namespace App\Http\Controllers;

use App\Models\Diem;
use App\Models\tanganhtuan;
use Illuminate\Http\Request;

class DiemController extends Controller
{
    public function create($student_id)
    {
        $sinhVien = tanganhtuan::findOrFail($student_id);
        return view('diem.create', compact('sinhVien'));
    }

    public function store(Request $request, $student_id)
    {
        $request->validate([
            'mon_hoc' => 'required',
            'diem_so' => 'required|numeric|min:0|max:10',
        ]);

        $sinhVien = tanganhtuan::findOrFail($student_id);
        $sinhVien->diems()->create($request->all());

        return redirect()->route('sinhvien.index')->with('success', 'Thêm điểm thành công!');
    }

    public function edit($id)
    {
        $diem = Diem::with('sinhVien')->findOrFail($id);
        return view('diem.edit', compact('diem'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'mon_hoc' => 'required',
            'diem_so' => 'required|numeric|min:0|max:10',
        ]);

        $diem = Diem::findOrFail($id);
        $diem->update($request->all());

        return redirect()->route('sinhvien.index')->with('success', 'Cập nhật điểm thành công!');
    }

    public function destroy($id)
    {
        $diem = Diem::findOrFail($id);
        $diem->delete();

        return redirect()->route('sinhvien.index')->with('success', 'Xóa điểm thành công!');
    }
}
