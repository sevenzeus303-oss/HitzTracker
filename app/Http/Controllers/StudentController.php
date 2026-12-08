<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();

        $students = Student::query()
            ->with('user')
            ->withCount('works')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nim', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('nim')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Student $student): array => [
                'id' => $student->id,
                'nim' => $student->nim,
                'name' => $student->user->name,
                'email' => $student->user->email,
                'prodi' => $student->prodi,
                'angkatan' => $student->angkatan,
                'phone' => $student->phone,
                'is_active' => $student->is_active,
                'works_count' => (int) ($student->works_count ?? 0),
            ]);

        $totalStudents = Student::query()->count();
        $activeStudents = Student::query()->where('is_active', true)->count();

        return Inertia::render('students/index', [
            'students' => $students,
            'filters' => [
                'q' => $search,
            ],
            'stats' => [
                'total' => $totalStudents,
                'active' => $activeStudents,
                'inactive' => $totalStudents - $activeStudents,
            ],
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $student = DB::transaction(function () use ($data): Student {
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

        $message = "Mahasiswa {$student->user->name} berhasil ditambahkan.";

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $message,
        ]);

        return back()->with('status', $message);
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

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Data mahasiswa berhasil diperbarui.',
        ]);

        return back()->with('status', 'Data mahasiswa berhasil diperbarui.');
    }
}
