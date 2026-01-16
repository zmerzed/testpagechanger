<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function index(Request $request)
    {
        return Url::query()
            ->orderByDesc('id')
            ->paginate($request->perPage ?? 10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'url' => 'required|url|max:255',
            'email' => 'nullable|email|max:512',
            'notes' => 'nullable|string',
            'active' => 'boolean',
            'check_interval' => 'nullable|integer|min:1|max:30',
        ]);

        return Url::create($data);
    }

    public function update(Request $request, Url $url)
    {
        $data = $request->validate([
            'url' => 'required|url|max:255',
            'email' => 'nullable|email|max:512',
            'notes' => 'nullable|string',
            'active' => 'boolean',
            'check_interval' => 'nullable|integer|min:1|max:30',
        ]);

        $url->update($data);

        return $url;
    }

    public function destroy(Url $url)
    {
        $url->delete();
        return response()->noContent();
    }
}
