<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LinkController extends Controller
{

    public function index()
    {
        $links = auth()->check()
            ? auth()->user()->links()->latest()->get()
            : collect();
        return view('home', compact('links'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'original_url' => 'required|url|max:2048',
            'custom_code' => 'nullable|alpha_dash|min:3|max:20|unique:links,short_code',
        ], [
            'custom_code.unique' => 'Такой короткий код уже занят!',
            'custom_code.alpha_dash' => 'Можно использовать только латинские буквы, цифры, дефис и подчёркивание!',
            'custom_code.min' => 'Минимум 3 символа!',
            'custom_code.max' => 'Максимум 20 символов!',
        ]);

        $code = $request->custom_code ?: Str::random(6);

        $link = auth()->user()->links()->create([
            'original_url' => $request->original_url,
            'short_code' => $code,
        ]);

        return redirect()->route('home')->with('short_url', url($link->short_code));

    }


    public function redirect($code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();
        $link->increment('clicks');
        return redirect()->away($link->original_url);
    }


    public function destroy(Link $link)
    {

        if ($link->user_id !== auth()->id()) {
            abort(403);
        }

        $link->delete();

        return redirect()->route('home')->with('success', 'Ссылка была удалена');
    }

}
