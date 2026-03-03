<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionParticipant extends Model
{
    /** @use HasFactory<\Database\Factories\SessionParticipantFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'poker_session_id',
        'display_name',
        'guest_key',
        'is_host',
    ];

    /**
     * @return BelongsTo<PokerSession, $this>
     */
    public function pokerSession(): BelongsTo
    {
        return $this->belongsTo(PokerSession::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_host' => 'bool',
        ];
    }
}
