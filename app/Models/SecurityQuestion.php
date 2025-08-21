<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class SecurityQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'role_type',
        'question_1',
        'answer_1',
        'question_2',
        'answer_2',
        'question_3',
        'answer_3',
    ];

    protected $hidden = [
        'answer_1',
        'answer_2',
        'answer_3',
    ];

    // Relación con el usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Encriptar respuestas antes de guardar
    public function setAnswer1Attribute($value)
    {
        $this->attributes['answer_1'] = Hash::make(strtolower(trim($value)));
    }

    public function setAnswer2Attribute($value)
    {
        $this->attributes['answer_2'] = Hash::make(strtolower(trim($value)));
    }

    public function setAnswer3Attribute($value)
    {
        $this->attributes['answer_3'] = Hash::make(strtolower(trim($value)));
    }

    // Verificar respuestas
    public function verifyAnswer1($answer)
    {
        return Hash::check(strtolower(trim($answer)), $this->answer_1);
    }

    public function verifyAnswer2($answer)
    {
        return Hash::check(strtolower(trim($answer)), $this->answer_2);
    }

    public function verifyAnswer3($answer)
    {
        return Hash::check(strtolower(trim($answer)), $this->answer_3);
    }

    // Preguntas predefinidas por rol
    public static function getQuestionsByRole($role)
    {
        $questions = [
            'Administrador' => [
                '¿Cuál es el nombre de la primera institución educativa donde trabajaste?',
                '¿Cuál es el nombre completo de tu primer supervisor o jefe directo?',
                '¿En qué año obtuviste tu primer título universitario?'
            ],
            'Director' => [
                '¿Cuál es el nombre del primer semillero de investigación que dirigiste?',
                '¿Cuál es el apellido de tu mentor académico más influyente?',
                '¿En qué ciudad realizaste tu formación de posgrado?'
            ],
            'Estudiante' => [
                '¿Cuál es el nombre de tu colegio de bachillerato?',
                '¿Cuál es el primer nombre de tu mejor amigo de la infancia?',
                '¿Cuál es el nombre de la primera mascota que tuviste?'
            ]
        ];

        return $questions[$role] ?? [];
    }
}