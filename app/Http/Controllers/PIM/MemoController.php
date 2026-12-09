<?php

namespace App\Http\Controllers\PIM;

use App\Http\Controllers\Controller;
use App\Models\Memo;
use App\Models\MemoType;
use App\Models\departments;
use Illuminate\Http\Request;

class MemoController extends Controller
{
    public const STATUS_LABELS = [
        Memo::STATUS_DRAFT            => 'Draft',
        Memo::STATUS_PENDING_APPROVAL => 'Pending approval',
        Memo::STATUS_ISSUED           => 'Issued',
        Memo::STATUS_ACKNOWLEDGED     => 'Acknowledged',
        Memo::STATUS_WITHDRAWN        => 'Withdrawn',
    ];

    public function index(Request $request)
    {
        $memoTypes = MemoType::where('status', true)
            ->orderBy('type_name')
            ->get(['id', 'type_name']);

        $departments = departments::orderBy('depart_name')
            ->get(['id', 'depart_name']);

        return view('PIM.memo.memoList', [
            'layout'      => $request->query('layout', 'side-menu'),
            'memoTypes'   => $memoTypes,
            'departments' => $departments,
            'statuses'    => self::STATUS_LABELS,
        ]);
    }

    public function data(Request $request)
    {
        $memos = Memo::with([
            'memoType:id,type_name',
            'department:id,depart_name',
            'preparedBy:id,name',
            'createdBy:id,name',
        ])
            ->orderByDesc('memo_date')
            ->orderByDesc('id')
            ->get();

        $rows = $memos->map(function (Memo $memo) {
            return [
                'id'                 => $memo->id,
                'memo_no'            => $memo->memo_no,
                'memo_date'          => $memo->memo_date ? $memo->memo_date->format('d M Y') : '',
                'memo_date_iso'      => $memo->memo_date ? $memo->memo_date->format('Y-m-d') : '',
                'subject'            => $memo->subject,
                'memo_type_id'       => $memo->memo_type_id,
                'memo_type_name'     => optional($memo->memoType)->type_name ?? '—',
                'audience_type'      => $memo->audience_type,
                'department_id'      => $memo->department_id,
                'department_name'    => optional($memo->department)->depart_name,
                'addressed_to_label' => $memo->addressed_to_label ?: ucfirst(str_replace('_', ' ', (string) $memo->audience_type)),
                'status'             => $memo->status,
                'status_label'       => self::STATUS_LABELS[$memo->status] ?? ucfirst(str_replace('_', ' ', (string) $memo->status)),
                'prepared_by_name'   => optional($memo->preparedBy)->name ?? optional($memo->createdBy)->name ?? '—',
            ];
        })->values();

        return response()->json(['data' => $rows]);
    }

    public function create(Request $request)
    {
        return view('PIM.memo.memoNew', [
            'layout' => $request->query('layout', 'side-menu'),
        ]);
    }

    public function show(Request $request, $id)
    {
        $memo = Memo::with([
            'memoType:id,type_name',
            'department:id,depart_name',
            'preparedBy:id,name',
            'createdBy:id,name',
        ])->findOrFail($id);

        return response()->json([
            'id'                 => $memo->id,
            'memo_no'            => $memo->memo_no ?: 'DRAFT',
            'memo_date'          => $memo->memo_date ? $memo->memo_date->format('d M Y') : '—',
            'subject'            => $memo->subject,
            'body'               => $memo->body,
            'memo_type_name'     => optional($memo->memoType)->type_name ?? '—',
            'addressed_to_label' => $memo->addressed_to_label ?: ucfirst(str_replace('_', ' ', (string) $memo->audience_type)),
            'cc_text'            => $memo->cc_text ?: '—',
            'status'             => $memo->status,
            'status_label'       => self::STATUS_LABELS[$memo->status] ?? ucfirst(str_replace('_', ' ', (string) $memo->status)),
            'is_confidential'    => (bool) $memo->is_confidential,
            'prepared_by_name'   => optional($memo->preparedBy)->name ?? optional($memo->createdBy)->name ?? '—',
        ]);
    }

    public function edit(Request $request, $id)
    {
        $memo = Memo::with(['memoType:id,type_name', 'department:id,depart_name'])->findOrFail($id);

        return view('PIM.memo.memoNew', [
            'layout' => $request->query('layout', 'side-menu'),
            'memo'   => $memo,
        ]);
    }
}
