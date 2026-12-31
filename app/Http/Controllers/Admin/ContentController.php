<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Content;
use App\Support\Uploads;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ContentController extends Controller
{
    public function edit(): View
    {
        return view('admin.content', ['content' => Content::all()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = Content::fields();
        $rules = Arr::map($fields, fn (array $field) => match ($field['type'] ?? 'text') {
            'image' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:5120'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'email' => ['required', 'email', 'max:190'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            default => [empty($field['required']) ? 'nullable' : 'required', 'string', 'max:5000'],
        });
        $values = $request->validate($rules, [], Arr::map($fields, fn (array $field) => $field['label']));

        $old = Content::all();
        foreach (['photo', 'resume'] as $name) {
            if ($request->hasFile($name)) {
                $values[$name] = Uploads::save($request->file($name), $name);
            } else {
                unset($values[$name]);
            }
        }

        foreach ($values as $name => $value) {
            Setting::updateOrCreate(['name' => $name], ['value' => (string) $value]);
        }

        // Old files go only after the new paths are saved.
        foreach (['photo', 'resume'] as $name) {
            if (isset($values[$name])) {
                Uploads::delete($old[$name]);
            }
        }

        return redirect()->route('content')->with('status', 'Saved. Your site is updated.');
    }
}
