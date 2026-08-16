<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\QuestionSet;
use App\Models\Question;
use App\Models\Answer;

class QuestionController extends Controller
{
    public function index()
    {
        $device = json_decode(Cookie::get('device'), true) ?? [];
        $deviceId = $device['device']['id'] ?? null;
        if (!$deviceId) {
            return redirect()->route('selling-category')->withErrors(['error' => 'Please select a device first.']);
        }
        
        $deviceModel = \App\Models\Device::find($deviceId);
        if (!$deviceModel) {
            return redirect()->route('selling-category')->withErrors(['error' => 'Device not found.']);
        }
        
        // Get all question sets with their questions and answers
        $questionSets = \App\Models\QuestionSet::whereHas('questions')->with('questions.answers')->get();
        
        if ($questionSets->isEmpty()) {
            return redirect()->route('get-exact-price');
        }
        
        return view('sell.question.index', compact('device', 'deviceModel', 'questionSets'));
    }

    public function saveAnswer(Request $request)
    {
        $request->validate([
            'question_ids' => 'required|array',
            'answers_grouped' => 'nullable|array',
        ]);
        
        $device = json_decode(Cookie::get('device'), true) ?? [];
        
        if (!isset($device['question'])) {
            $device['question'] = [];
        }
        
        $questionIds = $request->question_ids;
        $answersGrouped = $request->answers_grouped ?? [];
        
        // Clear previous answers in the cookie for the questions in the current step
        foreach ($questionIds as $qId) {
            unset($device['question'][$qId]);
        }
        
        // Save the new selected answers
        foreach ($answersGrouped as $qId => $ansIds) {
            $device['question'][$qId] = (array) $ansIds;
        }
        
        Cookie::queue('device', json_encode($device), 600000);
        
        return response()->json([
            'success' => true,
            'message' => 'Answers saved successfully',
            'data' => $device['question']
        ]);
    }

    public function getExactPrice(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('device-calculation')->with('error', 'Please login to get the exact value.');
        }

        $device = json_decode(Cookie::get('device'), true) ?? [];
        $deviceId = $device['device']['id'] ?? null;
        if (!$deviceId) {
            return redirect()->route('selling-category')->withErrors(['error' => 'Please select a device first.']);
        }

        $deviceModel = \App\Models\Device::with('item')->find($deviceId);
        if (!$deviceModel) {
            return redirect()->route('selling-category')->withErrors(['error' => 'Device not found.']);
        }

        // Collect selected answer IDs
        $selectedQuestions = $device['question'] ?? [];
        $flatAnswerIds = [];
        foreach ($selectedQuestions as $questionId => $answers) {
            if (is_array($answers)) {
                $flatAnswerIds = array_merge($flatAnswerIds, $answers);
            } else if ($answers) {
                $flatAnswerIds[] = $answers;
            }
        }

        // Fetch selected answers from database to display summary of answers
        $selectedAnswers = \App\Models\Answer::whereIn('id', $flatAnswerIds)->with('question')->get();

        // Calculate price
        $configurationPrice = $device['configuration']['price'] ?? $deviceModel->max_price;
        $calculatedPrice = $deviceModel->calculatePrice($flatAnswerIds, $configurationPrice);

        // Save calculated price in cookie
        $device['calculated_price'] = $calculatedPrice;
        Cookie::queue('device', json_encode($device), 600000);

        return view('sell.question.exact-price', compact('device', 'deviceModel', 'selectedAnswers', 'calculatedPrice'));
    }
}
