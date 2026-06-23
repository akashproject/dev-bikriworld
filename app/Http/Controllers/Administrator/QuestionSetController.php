<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuestionSet;

class QuestionSetController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = QuestionSet::query();

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            }

            $questionSets = $query->paginate(50)->withQueryString();
            return view('administrator.questionSets.index', compact('questionSets'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $questionSets = QuestionSet::onlyTrashed()->get();
            return view('administrator.questionSets.trash', compact('questionSets'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            return view('administrator.questionSets.add');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $questionSet = QuestionSet::where('uuid', $uuid)->firstOrFail();
            return view('administrator.questionSets.show', compact('questionSet'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            $data = $request->only(['name', 'excerpt', 'description']);

            if (!QuestionSet::create($data)) {
                return redirect()->back()->with('error', 'Question Set not created!');
            }
            return redirect()->route('admin-question-sets')->with('message', 'Question Set created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:question_sets,uuid',
                'name' => 'required|string|max:255',
                'excerpt' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            $questionSet = QuestionSet::where('uuid', $request->input('uuid'))->firstOrFail();
            
            if (!$questionSet->update($request->only(['name', 'excerpt', 'description']))) {
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->route('admin-question-sets')->with('message', 'Record updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:question_sets,uuid',
            ]);

            $questionSet = QuestionSet::where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$questionSet->delete()) {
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
                'uuid' => 'required|exists:question_sets,uuid',
            ]);

            $questionSet = QuestionSet::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$questionSet->restore()) {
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
            $questionSets = QuestionSet::onlyTrashed()->get();
            foreach ($questionSets as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
