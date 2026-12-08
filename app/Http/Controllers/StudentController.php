<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $students = Student::query()
            ->with('user')
            ->withCount('works')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nim', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('nim')
            ->paginate(20)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $student = DB::transaction(function () use ($data) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => UserRole::Mahasiswa,
                'email_verified_at' => now(),
            ]);

            return $user->student()->create([
                'nim' => $data['nim'],
                'prodi' => $data['prodi'] ?? null,
                'angkatan' => $data['angkatan'] ?? null,
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);
        });

        return back()->with('status', "Mahasiswa {$student->user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'is_active' => ['sometimes', 'boolean'],
            'prodi' => ['sometimes', 'nullable', 'string', 'max:100'],
            'angkatan' => ['sometimes', 'nullable', 'digits:4'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        ]);

        $student->update(collect($data)->only(['is_active', 'prodi', 'angkatan', 'phone'])->all());

        if (! empty($data['password'])) {
            $student->user->update(['password' => $data['password']]);
        }

        return back()->with('status', 'Data mahasiswa berhasil diperbarui.');
    }
}
