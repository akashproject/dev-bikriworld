<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\QuestionSet;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Question::with('questionSet');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            if ($request->filled('set_id')) {
                $query->where('set_id', $request->input('set_id'));
            }

            $questions = $query->paginate(50)->withQueryString();
            $questionSets = QuestionSet::orderBy('name', 'asc')->get();

            return view('administrator.questions.index', compact('questions', 'questionSets'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $questions = Question::onlyTrashed()->with('questionSet')->get();
            return view('administrator.questions.trash', compact('questions'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $questionSets = QuestionSet::orderBy('name', 'asc')->get();
            $types = ['text', 'select', 'radio', 'checkbox', 'textarea'];
            return view('administrator.questions.add', compact('questionSets', 'types'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $question = Question::where('uuid', $uuid)->firstOrFail();
            $questionSets = QuestionSet::orderBy('name', 'asc')->get();
            $types = ['text', 'select', 'radio', 'checkbox', 'textarea'];
            return view('administrator.questions.show', compact('question', 'questionSets', 'types'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'set_id' => 'required|exists:question_sets,id',
                'name' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'description' => 'nullable|string',
                'type' => 'required|string|in:text,select,radio,checkbox,textarea',
            ]);

            $data = $request->only(['set_id', 'name', 'excerpt', 'description', 'type']);

            if (!Question::create($data)) {
                return redirect()->back()->with('error', 'Question not created!');
            }
            return redirect()->route('admin-questions')->with('message', 'Question created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:questions,uuid',
                'set_id' => 'required|exists:question_sets,id',
                'name' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'description' => 'nullable|string',
                'type' => 'required|string|in:text,select,radio,checkbox,textarea',
            ]);

            $question = Question::where('uuid', $request->input('uuid'))->firstOrFail();
            
            if (!$question->update($request->only(['set_id', 'name', 'excerpt', 'description', 'type']))) {
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->route('admin-questions')->with('message', 'Record updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:questions,uuid',
            ]);

            $question = Question::where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$question->delete()) {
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
                'uuid' => 'required|exists:questions,uuid',
            ]);

            $question = Question::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$question->restore()) {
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
            $questions = Question::onlyTrashed()->get();
            foreach ($questions as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
