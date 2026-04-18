<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Configuration;


class ConfigurationController extends Controller
{
    public function index()
    {
        try {
            $configurations = Configuration::all();
            return view('administrator.configurations.index', compact('configurations'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            return view('administrator.configurations.add');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $configuration = Configuration::where('uuid', $uuid)->first();
            return view('administrator.configurations.show', compact('configuration'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required|string',
            ]);
            if (!Configuration::create($data)) {
                return redirect()->back()->with('error', 'Configuration not created!');
            }
            return redirect()->back()->with('message', 'Configuration created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required|string',
                'uuid' => 'required|exists:configurations,uuid',
            ]);
            $configuration = Configuration::where('uuid', $data['uuid'])->first();
            if (!$configuration->update($data)) {
                return redirect()->back()->with('error', 'Record not updated!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:configurations,uuid',
            ]);
            $configuration = Configuration::where('uuid', $request->input('uuid'))->first();
            if (!$configuration->delete()) {
                return redirect()->back()->with('error', 'Record not deleted!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $configurations = Configuration::onlyTrashed()->get();
            return view('administrator.configurations.trash', compact('configurations'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:configurations,uuid',
            ]);
            $configuration = Configuration::onlyTrashed()->where('uuid', $request->input('uuid'))->first();
            if (!$configuration->restore()) {
                return redirect()->back()->with('error', 'Record not restored!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $configurations = Configuration::onlyTrashed()->get();
            foreach ($configurations as $item) {
                $item->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
