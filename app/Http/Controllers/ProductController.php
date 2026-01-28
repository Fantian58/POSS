<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Models\Product;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Picqer\Barcode\Renderers\SvgRenderer;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search by name or barcode
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Filter by category (only if category_id is not empty and not null)
        if ($request->filled('category_id') && $request->category_id !== '') {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->orderBy('name')->paginate(15);
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        
        // Normalisasi barcode:
        // - kosong => generate EAN-13 unik
        // - 12 digit => jadi 13 digit (checksum) sebelum disimpan
        if (empty($data['barcode'])) {
            $data['barcode'] = $this->generateUniqueBarcode();
        } else {
            $normalized = $this->normalizeToEan13($data['barcode']);
            if ($normalized) {
                $data['barcode'] = $normalized;
            }
        }
        
        Product::create($data);
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }
    
    /**
     * Generate unique barcode.
     */
    private function generateUniqueBarcode(): string
    {
        return $this->generateUniqueEan13();
    }

    /**
     * Generate unique EAN-13 (13 digit) barcode.
     * Format: 12 digit random + checksum digit (EAN-13).
     */
    private function generateUniqueEan13(): string
    {
        do {
            // Prefix 20 biasanya dipakai untuk internal/in-store codes.
            // Total 12 digit (tanpa checksum)
            $base12 = '20' . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
            $barcode = $this->appendEan13Checksum($base12);
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }

    /**
     * Append EAN-13 checksum digit to 12-digit string.
     */
    private function appendEan13Checksum(string $base12): string
    {
        $base12 = preg_replace('/\D+/', '', $base12) ?? '';
        $base12 = substr($base12, 0, 12);

        if (strlen($base12) !== 12) {
            throw new \InvalidArgumentException('EAN-13 base harus 12 digit.');
        }

        $sum = 0;
        // EAN-13: checksum dihitung dari 12 digit pertama (index 0..11)
        // Posisi ganjil (2,4,6,...) dikali 3 jika dihitung dari kiri (index 1,3,5,...)
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $base12[$i];
            $sum += ($i % 2 === 0) ? $digit : ($digit * 3);
        }
        $check = (10 - ($sum % 10)) % 10;

        return $base12 . (string) $check;
    }

    /**
     * Normalize barcode to EAN-13 if possible:
     * - If 12 digits => append checksum
     * - If 13 digits => return as-is
     * - Else => return null
     */
    private function normalizeToEan13(?string $barcode): ?string
    {
        if ($barcode === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $barcode) ?? '';

        if (strlen($digits) === 12) {
            return $this->appendEan13Checksum($digits);
        }

        if (strlen($digits) === 13) {
            return $digits;
        }

        return null;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Show product detail.
     */
    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Normalisasi 12 digit => 13 digit sebelum update
        $normalized = $this->normalizeToEan13($data['barcode'] ?? null);
        if ($normalized) {
            $data['barcode'] = $normalized;
        }

        $product->update($data);
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if (!auth()->user()->isSuperadmin()) {
            abort(403, 'Unauthorized action.');
        }

        $product->deleted_by = auth()->id();
        $product->save();
        $product->delete();

        ActivityLog::create([
            'action' => 'soft_delete',
            'model_type' => Product::class,
            'model_id' => $product->id,
            'performed_by' => auth()->id(),
            'meta' => ['name' => $product->name, 'barcode' => $product->barcode],
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Restock product.
     */
    public function restock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:1',
        ]);

        $product->increment('stock', $request->stock);
        return redirect()->route('products.index')
            ->with('success', 'Stok produk berhasil ditambahkan.');
    }

    /**
     * Get product by barcode (for AJAX).
     */
    public function getByBarcode(Request $request)
    {
        $product = Product::where('barcode', $request->barcode)->first();
        
        if (!$product) {
            return response()->json(['error' => 'Produk tidak ditemukan.'], 404);
        }

        return response()->json($product);
    }
    
    /**
     * Generate barcode image.
     */
    public function generateBarcode(Request $request, $barcode = null)
    {
        try {
            // Ambil barcode dari route parameter atau query string
            if (empty($barcode) && $request->has('code')) {
                $barcode = $request->get('code');
            }
            
            // Decode URL jika perlu
            $barcode = urldecode($barcode);
            
            // Validasi barcode tidak kosong
            if (empty($barcode)) {
                abort(404, 'Barcode tidak ditemukan');
            }
            
            $barcode = trim((string) $barcode);

            // Bersihkan karakter kontrol (scanner kadang kirim \r\n)
            $barcode = preg_replace('/[\x00-\x1F\x7F]/u', '', $barcode) ?? '';

            if ($barcode === '') {
                abort(404, 'Barcode tidak valid');
            }

            // Jika barcode numeric 12/13 digit, buat EAN-13 agar hasil seperti contoh (dengan angka bawah).
            $ean13 = $this->normalizeToEan13($barcode);
            $barcodeValue = $ean13 ?? $barcode;

            // Prioritas PNG jika GD/Imagick ada, kalau tidak fallback ke SVG (tetap bisa ditampilkan & di-print)
            $canRenderPng = extension_loaded('gd') || extension_loaded('imagick');

            if ($canRenderPng) {
                $generator = new BarcodeGeneratorPNG();
                $barcodeType = $ean13 ? $generator::TYPE_EAN_13 : $generator::TYPE_CODE_128;

                // Generate bar image (tanpa teks)
                $barPng = $generator->getBarcode($barcodeValue, $barcodeType, 2, 70);

                // Render ulang dengan background putih + teks angka di bawah
                $barcodeImage = $this->addHumanReadableTextToPng(
                    $barPng,
                    $barcodeType === $generator::TYPE_EAN_13 ? $barcodeValue : (string) $barcodeValue,
                    $barcodeType === $generator::TYPE_EAN_13
                );

                if (empty($barcodeImage)) {
                    abort(500, 'Gagal generate barcode image');
                }

                return response($barcodeImage)
                    ->header('Content-Type', 'image/png')
                    ->header('Cache-Control', 'public, max-age=31536000')
                    ->header('Content-Disposition', 'inline; filename="barcode-' . urlencode((string) $barcodeValue) . '.png"');
            }

            // Fallback SVG (tidak butuh GD/Imagick)
            $svg = $this->renderBarcodeSvgWithText((string) $barcodeValue, $ean13 !== null);

            return response($svg)
                ->header('Content-Type', 'image/svg+xml; charset=utf-8')
                ->header('Cache-Control', 'public, max-age=31536000')
                ->header('Content-Disposition', 'inline; filename="barcode-' . urlencode((string) $barcodeValue) . '.svg"');
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Barcode generation error: ' . $e->getMessage(), [
                'barcode' => $barcode ?? 'null',
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return error image
            abort(500, 'Gagal generate barcode: ' . $e->getMessage());
        }
    }

    /**
     * Render barcode SVG with human-readable text under it.
     * Works without GD/Imagick.
     */
    private function renderBarcodeSvgWithText(string $barcode, bool $isEan13): string
    {
        $barcode = preg_replace('/[\x00-\x1F\x7F]/u', '', $barcode) ?? '';

        // Pakai generator data dari BarcodeGeneratorPNG parent logic (melalui getBarcodeData)
        // Instansiasi BarcodeGeneratorPNG tidak dipakai untuk render, hanya untuk akses getBarcodeData via subclass.
        $tmp = new class extends \Picqer\Barcode\BarcodeGenerator {
            public function publicGetBarcodeData(string $code, string $type): \Picqer\Barcode\Barcode
            {
                return $this->getBarcodeData($code, $type);
            }
        };

        $type = $isEan13 ? \Picqer\Barcode\BarcodeGenerator::TYPE_EAN_13 : \Picqer\Barcode\BarcodeGenerator::TYPE_CODE_128;
        $barcodeData = $tmp->publicGetBarcodeData($barcode, $type);

        $renderer = new SvgRenderer();
        $renderer->setBackgroundColor([255, 255, 255]);
        $renderer->setForegroundColor([0, 0, 0]);

        // tinggi ekstra untuk teks
        $barHeight = 70;
        $textHeight = 18;
        $totalHeight = $barHeight + $textHeight;
        $width = (int) max(200, $barcodeData->getWidth() * 2);

        $svg = $renderer->render($barcodeData, $width, $barHeight);

        // Format teks EAN13 seperti umum: 1 6 6
        $text = $barcode;
        if ($isEan13) {
            $digits = preg_replace('/\D+/', '', $barcode) ?? '';
            if (strlen($digits) === 13) {
                $text = substr($digits, 0, 1) . ' ' . substr($digits, 1, 6) . ' ' . substr($digits, 7, 6);
            } else {
                $text = $digits;
            }
        }

        // Inject: tambah height SVG + tambahkan <text> + background putih untuk area bawah
        $svg = preg_replace('/<svg width="([^"]+)" height="([^"]+)" viewBox="0 0 ([^"]+) ([^"]+)"/', '<svg width="$1" height="' . $totalHeight . '" viewBox="0 0 $3 ' . $totalHeight . '"', $svg, 1) ?? $svg;
        $svg = str_replace('</svg>', '', $svg);

        $svg .= "\t" . '<rect x="0" y="' . $barHeight . '" width="100%" height="' . $textHeight . '" fill="rgb(255,255,255)"/>' . PHP_EOL;
        $svg .= "\t" . '<text x="50%" y="' . ($barHeight + 13) . '" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="14" fill="rgb(0,0,0)">' . htmlspecialchars($text) . '</text>' . PHP_EOL;
        $svg .= '</svg>' . PHP_EOL;

        return $svg;
    }

    /**
     * Add human-readable text under barcode PNG (requires GD).
     * Output: white background PNG with black bars & text.
     */
    private function addHumanReadableTextToPng(string $barPng, string $text, bool $isEan13 = false): string
    {
        if (!function_exists('imagecreatefromstring')) {
            // Jika GD tidak tersedia, fallback ke bar image saja.
            return $barPng;
        }

        $barImg = @imagecreatefromstring($barPng);
        if (!$barImg) {
            return $barPng;
        }

        $barW = imagesx($barImg);
        $barH = imagesy($barImg);

        // Format teks EAN13 seperti umum: 1 6 6 (contoh: 7 056322 085943)
        if ($isEan13) {
            $digits = preg_replace('/\D+/', '', $text) ?? '';
            if (strlen($digits) === 13) {
                $text = substr($digits, 0, 1) . ' ' . substr($digits, 1, 6) . ' ' . substr($digits, 7, 6);
            } else {
                $text = $digits;
            }
        }

        $font = 5; // built-in GD font (no external file)
        $textH = imagefontheight($font);
        $paddingTop = 6;
        $paddingBottom = 8;
        $finalH = $barH + $paddingTop + $textH + $paddingBottom;

        $finalImg = imagecreatetruecolor($barW, $finalH);
        $white = imagecolorallocate($finalImg, 255, 255, 255);
        $black = imagecolorallocate($finalImg, 0, 0, 0);
        imagefill($finalImg, 0, 0, $white);

        // Copy barcode bars
        imagecopy($finalImg, $barImg, 0, 0, 0, 0, $barW, $barH);

        // Centered text
        $textW = imagefontwidth($font) * strlen($text);
        $x = (int) max(0, floor(($barW - $textW) / 2));
        $y = (int) ($barH + $paddingTop);
        imagestring($finalImg, $font, $x, $y, $text, $black);

        ob_start();
        imagepng($finalImg);
        $out = (string) ob_get_clean();

        imagedestroy($barImg);
        imagedestroy($finalImg);

        return $out;
    }
    
    /**
     * Generate random barcode for form (AJAX).
     */
    public function generateRandomBarcode()
    {
        $barcode = $this->generateUniqueBarcode();
        return response()->json(['barcode' => $barcode]);
    }

    /**
     * Print barcode for a single product.
     */
    public function printBarcode(Product $product, Request $request)
    {
        // qty (baru) atau copies (legacy). Default 1.
        $qty = $request->input('qty', $request->input('copies', 1));

        $validated = validator(['qty' => $qty], [
            'qty' => 'required|integer|min:1|max:200',
        ], [
            'qty.required' => 'Jumlah barcode harus diisi.',
            'qty.integer' => 'Jumlah barcode harus berupa angka.',
            'qty.min' => 'Jumlah barcode minimal 1.',
            'qty.max' => 'Jumlah barcode maksimal 200.',
        ])->validate();

        $copies = (int) $validated['qty'];
        
        return view('products.print-single', compact('product', 'copies'));
    }
}
