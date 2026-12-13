<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'sweetwater_test';
    protected $primaryKey = 'orderid';
    public $incrementing = false;
    public $timestamps = false;

    // Static comment groups with their regex matching
    public const COMMENT_GROUPS = [
        'candy' => [
            'label' => 'Candy',
            'pattern' => '/\b(cand(y|ies)|smarties|taffys?|tootsie|bit o honey)\b/i',
        ],
        'call' => [
            'label' => 'Call',
            'pattern' => '/\b(call|contact|text|phone)\s+(me|us|the customer)\b'
            .'|\b(have|has|ask)\s+\w+(\s+\w+)?\s+call\b'
            .'|\bcall\s+(if|when|or|about|the day)\b'
            .'|\b(do\s*n[o\']?t|don\'?t|no|not)\s+(try\s+to\s+)?(call|contact|phone)'
            .'|\bno\s+(phone\s+)?calls?\b'
            .'|\banswer\s+any\s+calls\b|\bconfirmation call\b/i',
        ],
        'referral' => [
            'label' => 'Referral',
            'pattern' => '/\breferr?(al|ed)\b|\brecommendation\b|\btold me about\b|\bsold me on\b|\bheard about \S+ (through|from)\b/i',
        ],
        'signature' => [
            'label' => 'Signature',
            'pattern' => '/\bsign(ature|ed)?\b/i',
        ],
    ];

    // Returns array of group keys that matched the regex 
    public function commentGroups(): array
    {
        return array_keys(array_filter(
            self::COMMENT_GROUPS,
            fn (array $group) => preg_match($group['pattern'], $this->comments) === 1,
        ));
    }

   // Returns array<string, array{label: string, orders: OrderCollection}>
    public static function groupByComments(Collection $orders): array
    {
        $tabs = array_map(fn (array $group) => ['label' => $group['label'], 'orders' => new Collection], self::COMMENT_GROUPS);
        // Builds default collection for misc to push orders into that dont hit any commentGroups
        $tabs['misc'] = ['label' => 'Misc', 'orders' => new Collection];

        foreach ($orders as $order) {
            // Pushes order into the correct location or defaults key as misc so it has a valid group if no match 
            foreach ($order->commentGroups() ?: ['misc'] as $group) {
                $tabs[$group]['orders']->push($order);
            }
        }

        return $tabs;
    }
}
