<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Answer;
use App\Models\Question;

class AnswerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Answer::with('question');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            if ($request->filled('question_id')) {
                $query->where('question_id', $request->input('question_id'));
            }

            $answers = $query->paginate(50)->withQueryString();
            $questions = Question::orderBy('name', 'asc')->get();

            return view('administrator.answers.index', compact('answers', 'questions'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $answers = Answer::onlyTrashed()->with('question')->get();
            return view('administrator.answers.trash', compact('answers'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $questions = Question::orderBy('name', 'asc')->get();
            return view('administrator.answers.add', compact('questions'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $answer = Answer::where('uuid', $uuid)->firstOrFail();
            $questions = Question::orderBy('name', 'asc')->get();
            return view('administrator.answers.show', compact('answer', 'questions'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'question_id' => 'required|exists:questions,id',
                'answers' => 'required|array|min:1',
                'answers.*.name' => 'required|string|max:255',
                'answers.*.excerpt' => 'nullable|string',
                'answers.*.description' => 'nullable|string',
                'answers.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            ]);

            $questionId = $request->input('question_id');
            $answers = $request->input('answers');

            \Illuminate\Support\Facades\DB::transaction(function () use ($questionId, $answers, $request) {
                foreach ($answers as $index => $answer) {
                    $iconPath = null;
                    if ($request->hasFile("answers.{$index}.icon")) {
                        $file = $request->file("answers.{$index}.icon");
                        $extension = $file->getClientOriginalExtension();
                        $fileName = 'answer_' . uniqid() . '_' . time() . '.' . $extension;
                        $destinationPath = public_path('answer');
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0755, true);
                        }
                        $file->move($destinationPath, $fileName);
                        $iconPath = "public/answer/{$fileName}";
                    }

                    Answer::create([
                        'question_id' => $questionId,
                        'name' => $answer['name'],
                        'icon' => $iconPath,
                        'excerpt' => $answer['excerpt'] ?? null,
                        'description' => $answer['description'] ?? null,
                    ]);
                }
            });

            return redirect()->route('admin-answers')->with('message', 'Answers created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:answers,uuid',
                'question_id' => 'required|exists:questions,id',
                'name' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'description' => 'nullable|string',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            ]);

            $answer = Answer::where('uuid', $request->input('uuid'))->firstOrFail();
            
            $data = $request->only(['question_id', 'name', 'excerpt', 'description']);

            if ($request->hasFile('icon')) {
                // Delete old file if exists
                if ($answer->icon && file_exists(public_path(str_replace('public/', '', $answer->icon)))) {
                    @unlink(public_path(str_replace('public/', '', $answer->icon)));
                } elseif ($answer->icon && file_exists(public_path($answer->icon))) {
                    @unlink(public_path($answer->icon));
                }

                $file = $request->file('icon');
                $extension = $file->getClientOriginalExtension();
                $fileName = 'answer_' . uniqid() . '_' . time() . '.' . $extension;
                $destinationPath = public_path('answer');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $fileName);
                $data['icon'] = "public/answer/{$fileName}";
            }

            if (!$answer->update($data)) {
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->route('admin-answers')->with('message', 'Record updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:answers,uuid',
            ]);

            $answer = Answer::where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$answer->delete()) {
                return redirect()->back()->with('error', 'Record not deleted!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:answers,uuid',
            ]);

            $answer = Answer::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$answer->restore()) {
                return redirect()->back()->with('error', 'Record not restored!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreAll()
    {
        try {
            $answers = Answer::onlyTrashed()->get();
            foreach ($answers as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
