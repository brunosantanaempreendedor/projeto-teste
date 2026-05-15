<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        /*
    |--------------------------------------------------------------------------
    | Identificação interna
    |--------------------------------------------------------------------------
    */
        'uuid', // UUID do usuário
        'account_id', // ID da conta vinculada
        'customer_id', // ID do cliente vinculado

        /*
    |--------------------------------------------------------------------------
    | Dados pessoais
    |--------------------------------------------------------------------------
    */
        'name', // Nome completo
        'document', // CPF
        'rg', // RG
        'birth_date', // Data de nascimento
        'birthplace', // Naturalidade
        'birthplace_state', // UF da naturalidade
        'blood_type', // Tipo sanguíneo
        'education_level', // Grau de instrução

        /*
    |--------------------------------------------------------------------------
    | Contato
    |--------------------------------------------------------------------------
    */
        'email', // E-mail
        'phone', // Celular / telefone principal
        'phone_secondary', // Segundo celular / telefone

        /*
    |--------------------------------------------------------------------------
    | Endereço
    |--------------------------------------------------------------------------
    */
        'zipcode', // CEP
        'address', // Endereço
        'number', // Número do endereço
        'complement', // Complemento do endereço
        'district', // Bairro
        'city', // Cidade
        'state', // UF

        /*
    |--------------------------------------------------------------------------
    | Dados profissionais
    |--------------------------------------------------------------------------
    */
        'registration', // Matrícula
        'role', // Função / cargo
        'allocation', // Lotação
        'department', // Secretaria / departamento
        'employer', // Empregador
        'post', // Posto
        'post_date', // Data do posto
        'permission', // Permissão do usuário
        'registration_date', // Data de cadastro
        'status', // Status
        'reason', // Motivo
        'amount', // Valor / parcela
        'external_payment', // Paga fora

        /*
    |--------------------------------------------------------------------------
    | Documentos
    |--------------------------------------------------------------------------
    */
        'cnh', // CNH
        'cnv', // CNV
        'cnv_date', // Data da CNV
        'last_recycling_date', // Data da última reciclagem
        'work_card', // CTPS
        'voter_registration', // Título de eleitor
        'issuing_agency', // Órgão expedidor
        'issue_date', // Data de expedição

        /*
    |--------------------------------------------------------------------------
    | Arquivos e imagem
    |--------------------------------------------------------------------------
    */
        'path', // Caminho de arquivo, foto ou documento
        'path_image', // Caminho de arquivo, foto ou documento

        /*
    |--------------------------------------------------------------------------
    | Dados complementares
    |--------------------------------------------------------------------------
    */
        'affiliation_1', // Filiação 1
        'affiliation_2', // Filiação 2
        'course_completion_date', // Data de formação do curso
        'measurements', // Medidas

        /*
    |--------------------------------------------------------------------------
    | Controle e acesso
    |--------------------------------------------------------------------------
    */
        'password', // Senha
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            if (empty($data->uuid)) {
                $data->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'uuid');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
