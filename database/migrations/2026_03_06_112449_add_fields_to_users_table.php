<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | Ajuste de nome de coluna existente
            |--------------------------------------------------------------------------
            */
            if (Schema::hasColumn('users', 'path_image') && !Schema::hasColumn('users', 'path')) {
                $table->renameColumn('path_image', 'path');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | Identificação interna
            |--------------------------------------------------------------------------
            */
            if (!Schema::hasColumn('users', 'customer_id')) {
                $table->string('customer_id')->nullable()->after('account_id'); // ID do cliente vinculado
            }

            /*
            |--------------------------------------------------------------------------
            | Dados pessoais
            |--------------------------------------------------------------------------
            */
            if (!Schema::hasColumn('users', 'rg')) {
                $table->string('rg')->nullable()->after('document'); // RG
            }

            if (!Schema::hasColumn('users', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('rg'); // Data de nascimento
            }

            if (!Schema::hasColumn('users', 'birthplace')) {
                $table->string('birthplace')->nullable()->after('birth_date'); // Naturalidade
            }

            if (!Schema::hasColumn('users', 'birthplace_state')) {
                $table->string('birthplace_state', 2)->nullable()->after('birthplace'); // UF da naturalidade
            }

            if (!Schema::hasColumn('users', 'blood_type')) {
                $table->string('blood_type')->nullable()->after('birthplace_state'); // Tipo sanguíneo
            }

            if (!Schema::hasColumn('users', 'education_level')) {
                $table->string('education_level')->nullable()->after('blood_type'); // Grau de instrução
            }

            /*
            |--------------------------------------------------------------------------
            | Contato
            |--------------------------------------------------------------------------
            */
            if (!Schema::hasColumn('users', 'phone_secondary')) {
                $table->string('phone_secondary')->nullable()->after('phone'); // Segundo celular / telefone
            }

            /*
            |--------------------------------------------------------------------------
            | Endereço
            |--------------------------------------------------------------------------
            */
            // Já existem:
            // zipcode, address, number, complement, district, city, state

            /*
            |--------------------------------------------------------------------------
            | Dados profissionais
            |--------------------------------------------------------------------------
            */
            if (!Schema::hasColumn('users', 'registration')) {
                $table->string('registration')->nullable()->after('state'); // Matrícula
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->nullable()->after('registration'); // Função / cargo
            }

            if (!Schema::hasColumn('users', 'allocation')) {
                $table->string('allocation')->nullable()->after('role'); // Lotação
            }

            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department')->nullable()->after('allocation'); // Secretaria / departamento
            }

            // permission já existe

            if (!Schema::hasColumn('users', 'registration_date')) {
                $table->date('registration_date')->nullable()->after('permission'); // Data de cadastro
            }

            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->nullable()->after('registration_date'); // Status
            }

            if (!Schema::hasColumn('users', 'reason')) {
                $table->text('reason')->nullable()->after('status'); // Motivo
            }

            if (!Schema::hasColumn('users', 'amount')) {
                $table->decimal('amount', 10, 2)->nullable()->after('reason'); // Valor / parcela
            }

            if (!Schema::hasColumn('users', 'external_payment')) {
                $table->boolean('external_payment')->default(false)->after('amount'); // Paga fora
            }

            /*
            |--------------------------------------------------------------------------
            | Documentos
            |--------------------------------------------------------------------------
            */
            if (!Schema::hasColumn('users', 'cnh')) {
                $table->string('cnh')->nullable()->after('external_payment'); // CNH
            }

            if (!Schema::hasColumn('users', 'cnv')) {
                $table->string('cnv')->nullable()->after('cnh'); // CNV
            }

            if (!Schema::hasColumn('users', 'cnv_date')) {
                $table->date('cnv_date')->nullable()->after('cnv'); // Data da CNV
            }

            if (!Schema::hasColumn('users', 'last_recycling_date')) {
                $table->date('last_recycling_date')->nullable()->after('cnv_date'); // Data da última reciclagem
            }

            if (!Schema::hasColumn('users', 'work_card')) {
                $table->string('work_card')->nullable()->after('last_recycling_date'); // CTPS
            }

            if (!Schema::hasColumn('users', 'voter_registration')) {
                $table->string('voter_registration')->nullable()->after('work_card'); // Título de eleitor
            }

            if (!Schema::hasColumn('users', 'issuing_agency')) {
                $table->string('issuing_agency')->nullable()->after('voter_registration'); // Órgão expedidor
            }

            if (!Schema::hasColumn('users', 'issue_date')) {
                $table->date('issue_date')->nullable()->after('issuing_agency'); // Data de expedição
            }

            /*
            |--------------------------------------------------------------------------
            | Arquivos e imagem
            |--------------------------------------------------------------------------
            */
            // path já existe ou foi renomeado acima

            /*
            |--------------------------------------------------------------------------
            | Dados complementares
            |--------------------------------------------------------------------------
            */
            if (!Schema::hasColumn('users', 'affiliation_1')) {
                $table->string('affiliation_1')->nullable()->after('path'); // Filiação 1
            }

            if (!Schema::hasColumn('users', 'affiliation_2')) {
                $table->string('affiliation_2')->nullable()->after('affiliation_1'); // Filiação 2
            }

            if (!Schema::hasColumn('users', 'course_completion_date')) {
                $table->date('course_completion_date')->nullable()->after('affiliation_2'); // Data de formação do curso
            }

            if (!Schema::hasColumn('users', 'measurements')) {
                $table->text('measurements')->nullable()->after('course_completion_date'); // Medidas
            }

            /*
            |--------------------------------------------------------------------------
            | Controle e acesso
            |--------------------------------------------------------------------------
            */
            // password já existe
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | Dados complementares
            |--------------------------------------------------------------------------
            */
            $columnsToDrop = [
                'affiliation_1',
                'affiliation_2',
                'course_completion_date',
                'measurements',

                /*
                |--------------------------------------------------------------------------
                | Documentos
                |--------------------------------------------------------------------------
                */
                'cnh',
                'cnv',
                'cnv_date',
                'last_recycling_date',
                'work_card',
                'voter_registration',
                'issuing_agency',
                'issue_date',

                /*
                |--------------------------------------------------------------------------
                | Dados profissionais
                |--------------------------------------------------------------------------
                */
                'registration',
                'role',
                'allocation',
                'department',
                'registration_date',
                'status',
                'reason',
                'amount',
                'external_payment',

                /*
                |--------------------------------------------------------------------------
                | Contato
                |--------------------------------------------------------------------------
                */
                'phone_secondary',

                /*
                |--------------------------------------------------------------------------
                | Dados pessoais
                |--------------------------------------------------------------------------
                */
                'rg',
                'birth_date',
                'birthplace',
                'birthplace_state',
                'blood_type',
                'education_level',
            ];

            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | Reverter rename de path para path_image
            |--------------------------------------------------------------------------
            */
            if (Schema::hasColumn('users', 'path') && !Schema::hasColumn('users', 'path_image')) {
                $table->renameColumn('path', 'path_image');
            }
        });
    }
};
