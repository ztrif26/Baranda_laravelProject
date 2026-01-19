<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        $items = $query->latest()->get();
        $categories = Category::orderBy('name')->get();

        $stats = [
            'totalItems' => Item::count(),
            'activeItems' => Item::where('status', 'Active')->count(),
            'totalCategories' => Category::count(),
        ];

        $recentItems = Item::with('category')->latest()->take(5)->get();

        return view('clothing.items', compact('items', 'categories', 'stats', 'recentItems'));
    }

    public function trash(Request $request)
    {
        $query = Item::onlyTrashed()->with('category');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        $items = $query->latest()->get();
        $categories = Category::orderBy('name')->get();

        return view('clothing.trash', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateItem($request);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Item added successfully.');
    }

    public function update(Request $request, Item $item)
    {
        $validated = $this->validateItem($request, $item->id);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item moved to trash successfully.');
    }

    public function restore($id)
    {
        $item = Item::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()->route('items.trash')->with('success', 'Item restored successfully.');
    }

    public function forceDelete($id)
    {
        $item = Item::onlyTrashed()->findOrFail($id);
        
        // Delete photo if exists
        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }
        
        $item->forceDelete();

        return redirect()->route('items.trash')->with('success', 'Item permanently deleted.');
    }

    public function exportPdf(Request $request)
    {
        try {
            $query = Item::with('category');

            // Apply same filters as index
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            if ($request->filled('plan_id')) {
                $query->where('plan_id', $request->plan_id);
            }

            $items = $query->latest()->get();

            // Render the view to HTML
            $html = view('clothing.items-pdf', compact('items'))->render();
            
            // Use DomPDF directly with full namespace (bypassing Laravel wrapper)
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            
            $filename = 'items_' . date('Y-m-d_His') . '.pdf';
            
            return response()->streamDownload(function () use ($dompdf) {
                echo $dompdf->output();
            }, $filename, [
                'Content-Type' => 'application/pdf',
            ]);
        } catch (\Exception $e) {
            Log::error('PDF Export Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('items.index')
                ->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }

    protected function validateItem(Request $request, ?int $itemId = null): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'join_date' => 'required|date',
            'status' => 'required|in:Active,Inactive,Suspended',
            'plan_id' => 'nullable|exists:plans,id',
            'notes' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ];

        return $request->validate($rules);
    }
}

