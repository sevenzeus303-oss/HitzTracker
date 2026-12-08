<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\Work;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $query = Work::query()
            ->with(['student.user', 'period'])
            ->where('status', WorkStatus::Approved)
            ->when($request->filled('period'), fn ($query) => $query->where('period_id', $request->integer('period')))
            ->when($request->filled('student'), fn ($query) => $query->where('student_id', $request->integer('student')))
            ->orderBy('student_id')
            ->orderBy('published_at');

        $filename = 'rekap-karya-ph-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'NIM',
                'Nama',
                'Prodi',
                'Angkatan',
                'Periode',
                'Judul Karya',
                'Jenis',
                'Platform',
                'Tanggal Terbit',
                'Link',
            ]);

            $query->lazy()->each(function (Work $work) use ($output) {
                fputcsv($output, [
                    $work->student->nim,
                    $work->student->user->name,
                    $work->student->prodi,
                    $work->student->angkatan,
                    $work->period?->name,
                    $work->title,
                    $work->type->label(),
                    $work->platform,
                    $work->published_at?->format('d/m/Y'),
                    $work->url,
                ]);
            });

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
