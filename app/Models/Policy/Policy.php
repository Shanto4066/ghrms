<?php

namespace App\Models\Policy;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class Policy extends Model
{
    protected $table = 'policies';

    protected $fillable = [
        'type', 'title', 'org_name', 'issuing_department', 'version', 'effective_date',
        'intro', 'rules_heading', 'rules', 'ack_text', 'authorizer_heading', 'authorizer_label',
        'office_copy_label', 'staff_copy_note', 'office_copy_note',
        'attachment_path', 'attachment_name', 'status', 'published_at', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'published_at'   => 'datetime',
    ];

    public const TYPES    = ['Advisory', 'Policy'];
    public const STATUSES = ['Draft', 'Published', 'Archived'];

    public function acknowledgements()
    {
        return $this->hasMany(PolicyAcknowledgement::class, 'policy_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'Published');
    }

    /**
     * Employees who must acknowledge: active employee with an active login.
     * One employee may have several logins, so callers count DISTINCT e.id.
     */
    public static function activeEmployeesQuery(): Builder
    {
        return DB::table('emps as e')
            ->join('users as u', 'u.emp_id', '=', 'e.id')
            ->where('e.status', 'Active')
            ->where('u.active', 1)
            ->whereNull('u.deleted_at');
    }

    public static function activeEmployeeCount(): int
    {
        return (int) self::activeEmployeesQuery()->distinct()->count('e.id');
    }

    /** Whether this login belongs to an employee who must acknowledge policies. */
    public static function userIsBound(?User $user): bool
    {
        if (! $user || ! $user->emp_id || (int) $user->active !== 1) {
            return false;
        }

        return DB::table('emps')->where('id', $user->emp_id)->where('status', 'Active')->exists();
    }

    /** Published policies this user's employee has not acknowledged yet, oldest first. */
    public static function pendingFor(User $user)
    {
        return self::published()
            ->whereNotExists(function ($q) use ($user) {
                $q->select(DB::raw(1))
                    ->from('policy_acknowledgements as pa')
                    ->whereColumn('pa.policy_id', 'policies.id')
                    ->where('pa.emp_id', $user->emp_id);
            })
            ->orderBy('published_at')
            ->orderBy('id');
    }

    /** Acknowledged count among currently active employees. */
    public function acknowledgedActiveCount(): int
    {
        return (int) DB::table('policy_acknowledgements as pa')
            ->where('pa.policy_id', $this->id)
            ->whereIn('pa.emp_id', self::activeEmployeesQuery()->select('e.id'))
            ->count();
    }

    public function getTitleBarAttribute(): string
    {
        return mb_strtoupper($this->title);
    }

    public function getVersionLabelAttribute(): string
    {
        $parts = ['Version ' . $this->version];
        if ($this->effective_date) {
            $parts[] = 'Effective date: ' . $this->effective_date->format('d-M-Y');
        }

        return implode('   |   ', $parts);
    }

    /** Acknowledgment statement with {version} / {title} placeholders filled in. */
    public function getAckTextRenderedAttribute(): string
    {
        $text = $this->ack_text
            ?: 'I confirm that I have received and read this ' . $this->title . ' (Version {version}). I understand it and agree to follow it.';

        return strtr($text, ['{version}' => $this->version, '{title}' => $this->title]);
    }

    public function getStaffCopyNoteTextAttribute(): string
    {
        return $this->staff_copy_note
            ?: 'Staff copy: keep this signed copy for your reference. Both copies must be signed by the employee and IT.';
    }

    public function getOfficeCopyNoteTextAttribute(): string
    {
        return $this->office_copy_note
            ?: 'IT Department copy: return this signed copy to the IT Department for filing.';
    }

    /**
     * Split the rich-text rules into table rows: each top-level <li> is one row.
     * Falls back to one row per paragraph when no list was used.
     *
     * @return string[] sanitized HTML fragments
     */
    public function ruleItems(): array
    {
        $html = trim((string) $this->rules);
        if ($html === '') {
            return [];
        }

        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root  = $doc->getElementById('root') ?: $doc->documentElement;
        $items = [];

        foreach ($root->childNodes as $node) {
            if ($node instanceof \DOMElement && in_array(strtolower($node->nodeName), ['ol', 'ul'], true)) {
                foreach ($node->childNodes as $li) {
                    if ($li instanceof \DOMElement && strtolower($li->nodeName) === 'li') {
                        $items[] = $this->innerHtml($li);
                    }
                }
            } elseif ($node instanceof \DOMElement && trim($node->textContent) !== '') {
                $items[] = $this->innerHtml($node);
            } elseif ($node instanceof \DOMText && trim($node->textContent) !== '') {
                $items[] = e(trim($node->textContent));
            }
        }

        return array_values(array_filter(array_map('trim', $items), fn ($i) => $i !== ''));
    }

    private function innerHtml(\DOMElement $el): string
    {
        $out = '';
        foreach ($el->childNodes as $child) {
            $out .= $el->ownerDocument->saveHTML($child);
        }

        return $out;
    }

    /** Clean editor HTML before storing (bold/italic/underline/lists/links/paragraphs only). */
    public static function cleanHtml(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        return clean($html, [
            'HTML.Allowed' => 'p,br,b,strong,i,em,u,ul,ol,li,a[href|title|target],span',
            'AutoFormat.RemoveEmpty' => true,
        ]);
    }
}
