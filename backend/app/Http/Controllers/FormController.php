<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormController extends Controller
{
    public function index()
    {
        if (! extension_loaded('mongodb')) {
            $forms = $this->readFormsFromStorage();
            return response()->json($forms);
        }

        $forms = Form::all();
        return response()->json($forms);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'fields' => 'required|array'
        ]);

        if (! extension_loaded('mongodb')) {
            $form = [
                'id' => (string) Str::uuid(),
                'title' => $request->input('title'),
                'fields' => $request->input('fields'),
            ];
            $this->writeFormToStorage($form);
            return response()->json($form, 201);
        }

        $form = Form::create($request->all());
        return response()->json($form, 201);
    }

    public function show(string $formId)
    {
        if (! extension_loaded('mongodb')) {
            $forms = $this->readFormsFromStorage();
            foreach ($forms as $f) {
                if (($f['id'] ?? '') === $formId) {
                    return response()->json($f);
                }
            }
            return response()->json(['error' => 'Form not found'], 404);
        }

        $form = Form::findOrFail($formId);
        return response()->json($form);
    }

    public function update(Request $request, string $formId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'fields' => 'required|array'
        ]);
        if (! extension_loaded('mongodb')) {
            $updated = [
                'id' => (string) $formId,
                'title' => $request->input('title'),
                'fields' => $request->input('fields')
            ];
            $this->updateFormInStorage($updated);
            return response()->json($updated);
        }

        $form = Form::findOrFail($formId);
        $form->update($request->all());
        return response()->json($form);
    }

    public function destroy(string $formId)
    {
        if (! extension_loaded('mongodb')) {
            $this->deleteFormFromStorage($formId);
            return response()->json(null, 204);
        }

        $form = Form::findOrFail($formId);
        $form->delete();
        return response()->json(null, 204);
    }

    private function storagePath(): string
    {
        return storage_path('app/forms.json');
    }

    private function readFormsFromStorage(): array
    {
        if (! file_exists($this->storagePath())) {
            return [];
        }
        $raw = @file_get_contents($this->storagePath());
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    private function writeFormToStorage(array $form): void
    {
        $forms = $this->readFormsFromStorage();
        $forms[] = $form;
        @file_put_contents($this->storagePath(), json_encode($forms), LOCK_EX);
    }

    private function updateFormInStorage(array $updated): void
    {
        $forms = $this->readFormsFromStorage();
        foreach ($forms as $i => $f) {
            if (($f['id'] ?? '') === ($updated['id'] ?? '')) {
                $forms[$i] = $updated;
                break;
            }
        }
        @file_put_contents($this->storagePath(), json_encode($forms), LOCK_EX);
    }

    private function deleteFormFromStorage(string $id): void
    {
        $forms = $this->readFormsFromStorage();
        $forms = array_values(array_filter($forms, fn ($f) => ($f['id'] ?? '') !== $id));
        @file_put_contents($this->storagePath(), json_encode($forms), LOCK_EX);
    }
}