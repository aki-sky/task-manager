<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:50|unique:tags,name',
            ],
            [
                'name.required' => 'タグ名を入力してください',
                'name.max' => 'タグ名は50文字以内で入力してください',
                'name.unique' => 'そのタグ名は既に使用されています',
            ]
        );

        Tag::create($validated);
        return redirect()
            ->route('admin.index')
            ->with('success', 'タグを追加しました');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'max:50',
                    Rule::unique('tags', 'name')->ignore($tag->id),
                ],
            ],
            [
                'name.required' => 'タグ名を入力してください。',
                'name.max' => 'タグ名は50文字以内で入力してください。',
                'name.unique' => 'このタグ名は既に使用されています。',
            ]
        );

        $tag->update($validated);
        return redirect()
            ->route('admin.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()
            ->route('admin.index')
            ->with('success', 'タグを削除しました');
    }
    public function create(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|max:50|unique:tags,name',
            ],
            [
                'name.required' => 'タグ名を入力してください。',
                'name.max' => 'タグ名は50文字以内で入力してください。',
                'name.unique' => 'このタグ名は既に使用されています。',
            ]
        );
        Tag::create($validated);
        return redirect('/admin');
    }
}
