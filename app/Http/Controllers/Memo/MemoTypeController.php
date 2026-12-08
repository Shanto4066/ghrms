<?php

namespace App\Http\Controllers\Memo;

use App\Http\Controllers\Controller;
use App\Models\MemoType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemoTypeController extends Controller
{
    public function index(Request $request)
    {
        $memoTypes = MemoType::with(['createdBy', 'updatedBy'])
            ->orderByDesc('id')
            ->get();

        return view('basic_settings.memoType', [
            'memoTypes' => $memoTypes,
            'layout'    => $request->query('layout', 'side-menu'),
        ]);
    }

    public function store(Request $request)
    {
        $id = $request->filled('id') ? (int) $request->input('id') : null;
        $uniqueTypeName = Rule::unique('memo_types', 'type_name');
        if ($id) {
            $uniqueTypeName->ignore($id);
        }

        $data = $request->validate([
            'id'                    => ['nullable', 'integer', 'exists:memo_types,id'],
            'type_name'             => [
                'required',
                'string',
                'max:255',
                $uniqueTypeName,
            ],
            'type_name_bn'          => ['nullable', 'string', 'max:255'],
            'linked_to_service_book'=> ['nullable', 'boolean'],
        ]);

        unset($data['id']);
        $data['linked_to_service_book'] = $request->boolean('linked_to_service_book');

        if ($id) {
            $memoType = MemoType::findOrFail($id);
            $data['updated_by'] = (string) $request->user()->id;
            $memoType->update($data);
            $message = 'Memo type updated successfully.';
        } else {
            $data['status'] = true;
            $data['created_by'] = (string) $request->user()->id;
            MemoType::create($data);
            $message = 'Memo type created successfully.';
        }

        return redirect()->route('memo-type.index', ['layout' => 'side-menu'])->with('success', $message);
    }

    public function updateStatus(Request $request, MemoType $memoType)
    {
        $data = $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        $memoType->update([
            'status'     => (bool) $data['status'],
            'updated_by' => (string) $request->user()->id,
        ]);

        return redirect()->route('memo-type.index', ['layout' => 'side-menu'])->with('success', 'Memo type status updated.');
    }

    public function destroy(MemoType $memoType)
    {
        $memoType->delete();

        return redirect()->route('memo-type.index', ['layout' => 'side-menu'])->with('success', 'Memo type deleted.');
    }
}
