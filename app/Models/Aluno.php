<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    // Nome da Tabela
    protected $table = 'alunos';

    // Chave primária
    protected $primaryKey = 'id';
}
