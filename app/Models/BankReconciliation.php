<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankReconciliation extends Model
{
    protected $fillable = ['bank_account_id', 'accounting_period_id', 'statement_balance', 'book_balance', 'reconciled_by', 'reconciled_at'];

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(AccountingPeriod::class, 'accounting_period_id');
    }

    public function reconciler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    protected function casts(): array
    {
        return [
            'statement_balance' => 'decimal:4',
            'book_balance' => 'decimal:4',
            'reconciled_at' => 'datetime',
        ];
    }
}
