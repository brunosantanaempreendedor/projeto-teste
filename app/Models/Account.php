<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Account extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'is_demonstration',
        'customer_id',
        'transaction_id',
        'name',
        'email',
        'document',
        'phone',
        'term',
        'police',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Boot method to generate UUID when creating a new account.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    /**
     * Get users associated with this account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(User::class, 'account_id', 'uuid');
    }

    /**
     * Scope a query to only include accounts with a specific email.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $email
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    /**
     * Scope a query to only include accounts with a specific document.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $document
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByDocument($query, $document)
    {
        return $query->where('document', $document);
    }

    /**
     * Get formatted document (CPF/CNPJ).
     *
     * @return string|null
     */
    public function getFormattedDocumentAttribute()
    {
        if (!$this->document) {
            return null;
        }

        $document = preg_replace('/\D/', '', $this->document);

        if (strlen($document) === 11) {
            // CPF format: 000.000.000-00
            return substr($document, 0, 3) . '.' .
                   substr($document, 3, 3) . '.' .
                   substr($document, 6, 3) . '-' .
                   substr($document, 9, 2);
        } elseif (strlen($document) === 14) {
            // CNPJ format: 00.000.000/0000-00
            return substr($document, 0, 2) . '.' .
                   substr($document, 2, 3) . '.' .
                   substr($document, 5, 3) . '/' .
                   substr($document, 8, 4) . '-' .
                   substr($document, 12, 2);
        }

        return $this->document;
    }

    /**
     * Get formatted phone number.
     *
     * @return string|null
     */
    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) {
            return null;
        }

        $phone = preg_replace('/\D/', '', $this->phone);

        if (strlen($phone) === 11) {
            // Mobile format: (00) 00000-0000
            return '(' . substr($phone, 0, 2) . ') ' .
                   substr($phone, 2, 5) . '-' .
                   substr($phone, 7, 4);
        } elseif (strlen($phone) === 10) {
            // Landline format: (00) 0000-0000
            return '(' . substr($phone, 0, 2) . ') ' .
                   substr($phone, 2, 4) . '-' .
                   substr($phone, 6, 4);
        }

        return $this->phone;
    }
}
