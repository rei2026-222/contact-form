<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('index', compact('categories'));
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'last_name'   => ['required', 'string', 'max:255'],
            'first_name'  => ['required', 'string', 'max:255'],
            'gender'      => ['required', 'in:1,2,3'],
            'email'       => ['required', 'email', 'max:255'],
            'postcode'    => ['required', 'string', 'max:20'],
            'address'     => ['required', 'string', 'max:255'],
            'building'    => ['nullable', 'string', 'max:255'],
            'detail'      => ['required', 'string', 'max:120'],
        ]);

        if ($request->input('action') === 'back') {
            return redirect()
                ->route('contacts.index')
                ->withInput($request->except('action'));
        }

        $category = Category::findOrFail($validated['category_id']);

        return view('confirm', [
            'contact'  => $validated,
            'category' => $category,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->input('action') === 'back') {
            return redirect()
                ->route('contacts.index')
                ->withInput($request->except('action'));
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'last_name'   => ['required', 'string', 'max:255'],
            'first_name'  => ['required', 'string', 'max:255'],
            'gender'      => ['required', 'in:1,2,3'],
            'email'       => ['required', 'email', 'max:255'],
            'postcode'    => ['required', 'string', 'max:20'],
            'address'     => ['required', 'string', 'max:255'],
            'building'    => ['nullable', 'string', 'max:255'],
            'detail'      => ['required', 'string', 'max:120'],
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.thanks');
    }

    public function thanks()
    {
        return view('thanks');
    }
}