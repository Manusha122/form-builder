<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    public function index(string $formId)
    {
        if (! extension_loaded('mongodb')) {
            $items = $this->readSubmissionsFromStorage($formId);
            return response()->json($items);
        }

        $form = Form::findOrFail($formId);
        $submissions = $form->submissions()->latest()->get();
        return response()->json($submissions);
    }

    public function store(Request $request, string $formId)
    {
        $data = $request->validate([
            'data' => 'required|array'
        ]);
        if (! extension_loaded('mongodb')) {
            $submission = [
                'id' => (string) Str::uuid(),
                'form_id' => (string) $formId,
                'data' => $data['data'],
                'ip_address' => $request->ip(),
                'created_at' => now()->toISOString(),
            ];
            $this->writeSubmissionToStorage($submission);
            return response()->json($submission, 201);
        }

        $form = Form::findOrFail($formId);
        $submission = $form->submissions()->create([
            'data' => $data['data'],
            'ip_address' => $request->ip()
        ]);

        return response()->json($submission, 201);
    }

    public function show(string $formId, string $submissionId)
    {
        if (! extension_loaded('mongodb')) {
            $items = $this->readSubmissionsFromStorage($formId);
            foreach ($items as $s) {
                if (($s['id'] ?? '') === $submissionId) {
                    return response()->json($s);
                }
            }
            return response()->json(['error' => 'Submission not found'], 404);
        }

        $form = Form::findOrFail($formId);
        $submission = Submission::where('form_id', $form->id)->where('_id', $submissionId)->first();
        if (! $submission) {
            return response()->json(['error' => 'Submission not found'], 404);
        }

        return response()->json($submission);
    }

    private function submissionsPath(): string
    {
        return storage_path('app/submissions.json');
    }

    private function readSubmissionsFromStorage(string $formId): array
    {
        if (! file_exists($this->submissionsPath())) {
            return [];
        }
        $raw = @file_get_contents($this->submissionsPath());
        $all = json_decode($raw, true);
        $all = is_array($all) ? $all : [];
        return array_values(array_filter($all, fn ($s) => ($s['form_id'] ?? '') === $formId));
    }

    private function writeSubmissionToStorage(array $submission): void
    {
        $all = [];
        if (file_exists($this->submissionsPath())) {
            $raw = @file_get_contents($this->submissionsPath());
            $all = json_decode($raw, true) ?: [];
        }
        $all[] = $submission;
        @file_put_contents($this->submissionsPath(), json_encode($all), LOCK_EX);
    }
}