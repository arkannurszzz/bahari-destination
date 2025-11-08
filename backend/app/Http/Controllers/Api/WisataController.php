<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WisataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Wisata::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama_wisata', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        // Sort by rating
        if ($request->has('sort_by')) {
            if ($request->input('sort_by') === 'rating') {
                $query->orderBy('rating', 'desc');
            }
        }

        $wisatas = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Data wisata berhasil diambil',
            'data' => $wisatas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_wisata' => 'required|string|max:100',
            'lokasi' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'content' => 'nullable|string',
            'rating' => 'required|numeric|min:0|max:5',
            'gambar_url' => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('gambar');

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $path = $image->store('wisata-images', 'public');
            // Return full URL with APP_URL
            $data['gambar_url'] = url(Storage::url($path));
        }

        // Use default image if no image provided
        if (empty($data['gambar_url'])) {
            $data['gambar_url'] = 'https://picsum.photos/seed/' . uniqid() . '/800/600.jpg';
        }

        $wisata = Wisata::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Data wisata berhasil ditambahkan',
            'data' => $wisata
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $wisata = Wisata::find($id);

        if (!$wisata) {
            return response()->json([
                'success' => false,
                'message' => 'Data wisata tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data wisata berhasil diambil',
            'data' => $wisata
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $wisata = Wisata::find($id);

        if (!$wisata) {
            return response()->json([
                'success' => false,
                'message' => 'Data wisata tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_wisata' => 'sometimes|required|string|max:100',
            'lokasi' => 'sometimes|required|string|max:100',
            'kategori' => 'sometimes|required|string|max:50',
            'deskripsi' => 'sometimes|required|string',
            'content' => 'nullable|string',
            'rating' => 'sometimes|required|numeric|min:0|max:5',
            'gambar_url' => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('gambar');

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $path = $image->store('wisata-images', 'public');
            // Return full URL with APP_URL
            $data['gambar_url'] = url(Storage::url($path));
        }

        $wisata->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data wisata berhasil diupdate',
            'data' => $wisata
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $wisata = Wisata::find($id);

        if (!$wisata) {
            return response()->json([
                'success' => false,
                'message' => 'Data wisata tidak ditemukan'
            ], 404);
        }

        $wisata->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data wisata berhasil dihapus'
        ]);
    }

    /**
     * Search wisata by query
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Query pencarian tidak boleh kosong',
                'data' => []
            ], 400);
        }

        $wisatas = Wisata::where('nama_wisata', 'like', "%{$query}%")
            ->orWhere('lokasi', 'like', "%{$query}%")
            ->orWhere('deskripsi', 'like', "%{$query}%")
            ->orWhere('kategori', 'like', "%{$query}%")
            ->orderBy('rating', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Pencarian berhasil',
            'data' => $wisatas,
            'total' => $wisatas->count()
        ]);
    }
}
