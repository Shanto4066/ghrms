<?php

namespace App\Models;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Memo extends Model
{
    use CreatedUpdatedBy, SoftDeletes;

    protected $table = 'memos';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_APPROVAL = 'pending_approval';
    public const STATUS_ISSUED = 'issued';
    public const STATUS_ACKNOWLEDGED = 'acknowledged';
    public const STATUS_WITHDRAWN = 'withdrawn';

    protected $fillable = [
        'memo_no',
        'memo_date',
        'memo_type_id',
        'memo_template_id',
        'audience_type',
        'department_id',
        'company_type',
        'company_id',
        'addressed_to_label',
        'cc_text',
        'subject',
        'subject_bn',
        'body',
        'body_bn',
        'require_acknowledgement',
        'is_confidential',
        'notify_portal_email',
        'post_to_service_book',
        'reply_due_date',
        'status',
        'prepared_by',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'approved_by',
        'approved_at',
        'issued_at',
        'withdrawn_by',
        'withdrawn_at',
        'withdraw_reason',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'memo_date'               => 'date:Y-m-d',
        'reply_due_date'          => 'date:Y-m-d',
        'require_acknowledgement' => 'boolean',
        'is_confidential'         => 'boolean',
        'notify_portal_email'     => 'boolean',
        'post_to_service_book'    => 'boolean',
        'submitted_at'            => 'datetime',
        'reviewed_at'             => 'datetime',
        'approved_at'             => 'datetime',
        'issued_at'               => 'datetime',
        'withdrawn_at'            => 'datetime',
    ];

    public function memoType()
    {
        return $this->belongsTo(MemoType::class, 'memo_type_id', 'id');
    }

    public function template()
    {
        return $this->belongsTo(MemoTemplate::class, 'memo_template_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(departments::class, 'department_id', 'id');
    }

    public function recipients()
    {
        return $this->hasMany(MemoRecipient::class, 'memo_id', 'id');
    }

    public function activityLogs()
    {
        return $this->hasMany(MemoActivityLog::class, 'memo_id', 'id')->latest('created_at');
    }

    public function preparedBy()
    {
        return $this->belongsTo(User::class, 'prepared_by', 'id');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    public function withdrawnBy()
    {
        return $this->belongsTo(User::class, 'withdrawn_by', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
