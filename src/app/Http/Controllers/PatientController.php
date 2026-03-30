<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class PatientController extends Controller
{
    public function index()
    {
        return Patient::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string',
            'age'=>'required',
            'disease'=>'required|string',
            'symptoms'=>'required|string',
            'treatment'=>'required|string|'
        ]);
        
        $patient = Patient::create($data);
        return $patient;
    }

    public function show(Patient $patient)
    {
        return $patient;
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($request->all());
        return $patient;
    }

    public function destroy(Patient $patient)
    {
         $patient->delete();
        return response()->json(['message'=>'deleted']);
    }

    public function generateResume(Patient $patient)
    {
        $response = OpenAI::chat()->create([
            'model' => 'openai/gpt-oss-20b',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => "Fais un résumé médical clair avec ces données : " . json_encode($patient)
                ]
            ],
            'max_tokens' => 2000
        ]);
        $resume = $response->choices[0]->message->content;
        return response()->json($resume);
    }
}