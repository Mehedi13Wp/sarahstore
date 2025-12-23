<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    private function getAll(): array
    {
        return SeoSetting::pluck('value', 'key')->toArray();
    }

    private function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            SeoSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_null($value) ? null : (string)$value]
            );
        }
    }

    public function global()
    {
        $seo = $this->getAll();
        return view('admin.seo.global', compact('seo'));
    }

    public function globalSave(Request $request)
    {
        $data = $request->validate([
            'home_title' => 'nullable|string|max:255',
            'home_description' => 'nullable|string|max:2000',
            'home_og_image' => 'nullable|string|max:2000',
            'home_canonical' => 'nullable|string|max:2000',
            'home_noindex' => 'nullable|in:0,1',
        ]);

        // checkbox fix: if missing then 0
        if (!isset($data['home_noindex'])) $data['home_noindex'] = '0';

        $this->setMany($data);

        return back()->with('ok', 'Global SEO saved ✅');
    }

    public function products()
    {
        $seo = $this->getAll();
        return view('admin.seo.products', compact('seo'));
    }

    public function productsSave(Request $request)
    {
        $data = $request->validate([
            'product_title_tpl' => 'nullable|string|max:255',
            'product_desc_tpl'  => 'nullable|string|max:2000',
            'product_keywords'  => 'nullable|string|max:2000',
        ]);

        $this->setMany($data);

        return back()->with('ok', 'Product SEO saved ✅');
    }
}
