<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfController extends Controller
{
    public function check(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'string', 'max:255'],
        ]);

        $fileName = basename($data['file']);
        $letter = Letter::query()
            ->where('file_path', 'like', '%/' . $fileName)
            ->latest('id')
            ->first();

        if (! $letter || ! Storage::disk('public')->exists($letter->file_path)) {
            return response()->json([
                'message' => 'PDF not found',
            ], 404);
        }

        return response()->file(
            Storage::disk('public')->path($letter->file_path),
            [
                'Content-Type' => 'application/pdf',
            ]
        );
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'register_id' => ['required', 'integer', 'exists:registers,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        $registerId = $data['register_id'];
        $title = $data['title'] ?? 'Reporte PDF';
        $content = $data['content'] ?? 'Este es un PDF generado correctamente.';
        $fileName = Str::slug($title) ?: 'reporte-pdf';
        $uniqueFileId = (string) Str::uuid();
        $storedFileName = 'register-' . $registerId . '-' . $fileName . '-' . $uniqueFileId . '.pdf';
        $filePath = 'pdf/registers/' . $registerId . '/' . $storedFileName;

        Storage::disk('public')->put($filePath, Pdf::loadView('pdf.register', [
            'title' => $title,
            'content' => $content,
            'date' => now()->toDateString(),
            'employee_name' => $data['employee_name'] ?? '',
            'employee_position' => $data['employee_position'] ?? '',
            'company_name' => $data['company_name'] ?? '',
            'company_representative' => $data['company_representative'] ?? '',
            'company_representative_position' => $data['company_representative_position'] ?? '',
        ])->output());

        $letter = Letter::create([
            'register_id' => $registerId,
            'date' => now()->toDateString(),
            'title' => $title,
            'content' => $content,
            'file_path' => $filePath,
        ]);
        return response()->json([
            'letter_id' => $letter->id,
            'register_id' => $registerId,
            'file' => $storedFileName,
            'url' => $request->getSchemeAndHttpHost() . '/api/pdf/check?file=' . urlencode($storedFileName),
        ]);
    }
}
