<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Lead::query();

            // Column-wise filtering
            if ($request->filled('name')) {
                $name = $request->input('name');
                $query->where(function($q) use ($name) {
                    $q->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $name . '%')
                      ->orWhere('first_name', 'like', '%' . $name . '%')
                      ->orWhere('last_name', 'like', '%' . $name . '%');
                });
            }

            if ($request->filled('mobile')) {
                $query->where('mobile', 'like', '%' . $request->input('mobile') . '%');
            }

            if ($request->filled('email')) {
                $query->where('email', 'like', '%' . $request->input('email') . '%');
            }

            if ($request->filled('lead_type')) {
                $query->where('lead_type', 'like', '%' . $request->input('lead_type') . '%');
            }

            if ($request->filled('utm_source')) {
                $query->where('utm_source', 'like', '%' . $request->input('utm_source') . '%');
            }

            if ($request->filled('city')) {
                $query->where('city', 'like', '%' . $request->input('city') . '%');
            }

            if ($request->filled('crm_status')) {
                $query->where('crm_status', $request->input('crm_status'));
            }

            if ($request->filled('otp_status')) {
                $query->where('otp_status', $request->input('otp_status'));
            }

            if ($request->filled('whatsapp_status')) {
                $query->where('whatsapp_status', $request->input('whatsapp_status'));
            }

            // Order by latest created lead
            $leads = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

            return view('administrator.leads.index', compact('leads'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $lead = Lead::where('uuid', $uuid)->firstOrFail();
            return view('administrator.leads.show', compact('lead'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($uuid)
    {
        try {
            $lead = Lead::where('uuid', $uuid)->firstOrFail();
            return view('administrator.leads.edit', compact('lead'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:leads,uuid',
                'first_name' => 'required|string|max:100',
                'last_name' => 'required|string|max:100',
                'mobile' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
                'state_id' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:100',
                'pincode' => 'nullable|string|max:20',
                'lead_type' => 'nullable|string|max:100',
                'store_area' => 'required|in:0,1',
                'crm_status' => 'required|in:0,1',
                'otp_status' => 'required|in:0,1',
                'whatsapp_status' => 'required|in:0,1',
            ]);

            $lead = Lead::where('uuid', $request->input('uuid'))->firstOrFail();
            
            if (!$lead->update($request->all())) {
                return redirect()->back()->with('error', 'Lead details not updated!');
            }

            return redirect()->route('admin-leads')->with('message', 'Lead updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:leads,uuid',
            ]);

            $lead = Lead::where('uuid', $request->input('uuid'))->firstOrFail();
            
            if (!$lead->delete()) {
                return redirect()->back()->with('error', 'Lead not deleted!');
            }

            return redirect()->back()->with('message', 'Lead deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $leads = Lead::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
            return view('administrator.leads.trash', compact('leads'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:leads,uuid',
            ]);

            $lead = Lead::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            
            if (!$lead->restore()) {
                return redirect()->back()->with('error', 'Lead not restored!');
            }

            return redirect()->back()->with('message', 'Lead restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreAll()
    {
        try {
            $leads = Lead::onlyTrashed()->get();
            foreach ($leads as $lead) {
                $lead->restore();
            }
            return redirect()->back()->with('message', 'All leads restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
