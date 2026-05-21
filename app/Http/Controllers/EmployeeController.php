<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data karyawan untuk dipasang di tabel bawah
        $employees = Employee::all();

        // 2. HITUNG DATA ASLI: Menghitung total seluruh karyawan di database
        $totalKaryawan = Employee::count();
        
        // 3. Tampilkan ke view dan ikut sertakan variabel $totalKaryawan ke dalam compact
        return view('employee.index', compact('employees', 'totalKaryawan'));
    }

    // buat bikin tambah karyawan
    public function create()
    {
        return view('employee.create');
    }

    // buat simpan data karyawan
    public function store(EmployeeRequest $request)
    {
        Employee::create($request->validated());
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    // buat menampilkan form edit data(editing data)
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());

        return redirect()->route('karyawan.index')->with('success', 'Data berhasil di update');   
    }

    // ini buat delete data karyawan
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('karyawan.index')->with('succes', 'berhasil menghapus data');
    }
}