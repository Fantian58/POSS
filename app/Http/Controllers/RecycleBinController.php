<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecycleBinController extends Controller
{
    private function ensureSuperadmin(): void
    {
        if (!auth()->check() || !auth()->user()->isSuperadmin()) {
            abort(403, 'Unauthorized action.');
        }
    }

    public function users(Request $request)
    {
        $this->ensureSuperadmin();

        $query = User::onlyTrashed()->with('deletedBy')->orderByDesc('deleted_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $this->applyDateFilter($query, $request);

        $items = $query->paginate(15)->withQueryString();

        return view('recycle-bin.users', compact('items'));
    }

    public function categories(Request $request)
    {
        $this->ensureSuperadmin();

        $query = Category::onlyTrashed()->with('deletedBy')->orderByDesc('deleted_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%");
        }

        $this->applyDateFilter($query, $request);

        $items = $query->paginate(15)->withQueryString();

        return view('recycle-bin.categories', compact('items'));
    }

    public function products(Request $request)
    {
        $this->ensureSuperadmin();

        $query = Product::onlyTrashed()->with(['category' => fn ($q) => $q->withTrashed(), 'deletedBy'])->orderByDesc('deleted_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('barcode', 'like', "%{$s}%");
            });
        }

        $this->applyDateFilter($query, $request);

        $items = $query->paginate(15)->withQueryString();

        return view('recycle-bin.products', compact('items'));
    }

    public function restoreUser(int $id)
    {
        $this->ensureSuperadmin();
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();
        $user->deleted_by = null;
        $user->save();

        $this->log('restore', User::class, $user->id, ['email' => $user->email]);

        return back()->with('success', 'User berhasil di-restore.');
    }

    public function forceDeleteUser(int $id)
    {
        $this->ensureSuperadmin();
        $user = User::onlyTrashed()->findOrFail($id);

        $id = $user->id;
        $email = $user->email;
        $user->forceDelete();

        $this->log('force_delete', User::class, $id, ['email' => $email]);

        return back()->with('success', 'User berhasil dihapus permanen.');
    }

    public function restoreCategory(int $id)
    {
        $this->ensureSuperadmin();
        $category = Category::onlyTrashed()->findOrFail($id);

        $category->restore();
        $category->deleted_by = null;
        $category->save();

        $this->log('restore', Category::class, $category->id, ['name' => $category->name]);

        return back()->with('success', 'Kategori berhasil di-restore.');
    }

    public function forceDeleteCategory(int $id)
    {
        $this->ensureSuperadmin();
        $category = Category::onlyTrashed()->findOrFail($id);

        // Hard delete hanya jika sudah tidak punya produk aktif/trashed.
        if ($category->products()->withTrashed()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus permanen karena masih memiliki produk.');
        }

        $id = $category->id;
        $name = $category->name;
        $category->forceDelete();

        $this->log('force_delete', Category::class, $id, ['name' => $name]);

        return back()->with('success', 'Kategori berhasil dihapus permanen.');
    }

    public function restoreProduct(int $id)
    {
        $this->ensureSuperadmin();
        $product = Product::onlyTrashed()->findOrFail($id);

        $product->restore();
        $product->deleted_by = null;
        $product->save();

        $this->log('restore', Product::class, $product->id, ['name' => $product->name, 'barcode' => $product->barcode]);

        return back()->with('success', 'Produk berhasil di-restore.');
    }

    public function forceDeleteProduct(int $id)
    {
        $this->ensureSuperadmin();
        $product = Product::onlyTrashed()->findOrFail($id);

        $id = $product->id;
        $name = $product->name;
        $barcode = $product->barcode;
        $product->forceDelete();

        $this->log('force_delete', Product::class, $id, ['name' => $name, 'barcode' => $barcode]);

        return back()->with('success', 'Produk berhasil dihapus permanen.');
    }

    private function applyDateFilter($query, Request $request): void
    {
        if ($request->filled('date_from')) {
            $from = Carbon::parse($request->date_from)->startOfDay();
            $query->where('deleted_at', '>=', $from);
        }
        if ($request->filled('date_to')) {
            $to = Carbon::parse($request->date_to)->endOfDay();
            $query->where('deleted_at', '<=', $to);
        }
    }

    private function log(string $action, string $modelType, int $modelId, array $meta = []): void
    {
        ActivityLog::create([
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'performed_by' => auth()->id(),
            'meta' => $meta,
        ]);
    }
}

