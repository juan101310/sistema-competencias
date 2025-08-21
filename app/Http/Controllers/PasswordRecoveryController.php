<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SecurityQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PasswordRecoveryController extends Controller
{
    // Mostrar formulario para ingresar email
    public function showEmailForm()
    {
        return view('auth.passwords.email');
    }

    // Verificar email y mostrar preguntas de seguridad
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();
        $securityQuestions = SecurityQuestion::where('user_id', $user->id)->first();

        if (!$securityQuestions) {
            return back()->withErrors([
                'email' => 'Este usuario no tiene preguntas de seguridad configuradas. Contacte al administrador.'
            ]);
        }

        $questions = SecurityQuestion::getQuestionsByRole($user->role->nombre);
        
        return view('auth.passwords.security-questions', [
            'user' => $user,
            'questions' => $questions,
            'securityQuestions' => $securityQuestions
        ]);
    }

    // Verificar respuestas y permitir cambio de contraseña
    public function verifyAnswers(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'answer_1' => 'required|string',
            'answer_2' => 'required|string',
            'answer_3' => 'required|string',
        ]);

        $user = User::findOrFail($request->user_id);
        $securityQuestions = SecurityQuestion::where('user_id', $user->id)->first();

        // Verificar las tres respuestas
        $answer1Valid = $securityQuestions->verifyAnswer1($request->answer_1);
        $answer2Valid = $securityQuestions->verifyAnswer2($request->answer_2);
        $answer3Valid = $securityQuestions->verifyAnswer3($request->answer_3);

        if (!$answer1Valid || !$answer2Valid || !$answer3Valid) {
            return back()->withErrors([
                'answers' => 'Una o más respuestas son incorrectas. Intente nuevamente.'
            ])->withInput();
        }

        // Si todas las respuestas son correctas, mostrar formulario de nueva contraseña
        return view('auth.passwords.reset', ['user' => $user]);
    }

    // Actualizar contraseña
    public function resetPassword(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('success', 'Contraseña actualizada exitosamente. Puede iniciar sesión con su nueva contraseña.');
    }

    // Mostrar formulario para configurar preguntas de seguridad
    public function showSetupForm()
    {
        $user = auth()->user();
        $questions = SecurityQuestion::getQuestionsByRole($user->role->nombre);
        $existingQuestions = SecurityQuestion::where('user_id', $user->id)->first();

        return view('auth.security-questions.setup', [
            'questions' => $questions,
            'existingQuestions' => $existingQuestions
        ]);
    }

    // Guardar o actualizar preguntas de seguridad
    public function saveSecurityQuestions(Request $request)
    {
        $request->validate([
            'answer_1' => 'required|string|min:2',
            'answer_2' => 'required|string|min:2',
            'answer_3' => 'required|string|min:2',
        ]);

        $user = auth()->user();
        $questions = SecurityQuestion::getQuestionsByRole($user->role->nombre);

        SecurityQuestion::updateOrCreate(
            ['user_id' => $user->id],
            [
                'role_type' => $user->role->nombre,
                'question_1' => $questions[0],
                'answer_1' => $request->answer_1,
                'question_2' => $questions[1],
                'answer_2' => $request->answer_2,
                'question_3' => $questions[2],
                'answer_3' => $request->answer_3,
            ]
        );

        return redirect()->back()->with('success', 'Preguntas de seguridad configuradas exitosamente.');
    }
}