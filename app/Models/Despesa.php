<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Despesa extends Model
{
    use HasFactory;

    protected $table = 'despesas';

    public const STATUS_PENDENTE = 'pendente';

    public const STATUS_CONVERTIDA = 'convertida';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'valor_original',
        'moeda_original',
        'cotacao',
        'valor_real',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valor_original' => 'decimal:4',
            'cotacao' => 'decimal:4',
            'valor_real' => 'decimal:4',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
