<?php
namespace App\Http\Controllers;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $brand = $request->user()->brand ?: new Brand();
        return view('account.brand', ['brand' => $brand]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['nullable','string','max:255'],
            'address' => ['nullable','string','max:500'],
            'color' => ['nullable','string','max:16'],
            'contact_email' => ['nullable','email','max:255'],
            'phone' => ['nullable','string','max:40'],
            'website' => ['nullable','url','max:255'],
            'whatsapp' => ['nullable','string','max:40'],
            'tiktok' => ['nullable','url','max:255'],
            'instagram' => ['nullable','url','max:255'],
            'facebook' => ['nullable','url','max:255'],
            'banner_url' => ['nullable','url','max:255'],
            'custom_css' => ['nullable','string','max:5000'],
        ]);
        $socials = [
            'whatsapp' => $data['whatsapp'] ?? null,
            'tiktok' => $data['tiktok'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'facebook' => $data['facebook'] ?? null,
        ];
        $brand = $request->user()->brand ?: new Brand(['user_id' => $request->user()->id]);
        $brand->fill([
            'company_name' => $data['company_name'] ?? null,
            'address' => $data['address'] ?? null,
            'color' => $data['color'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'website' => $data['website'] ?? null,
            'socials' => $socials,
            'banner_url' => $data['banner_url'] ?? null,
            'custom_css' => $data['custom_css'] ?? null,
        ]);
        foreach (['logo','favicon','banner'] as $f) {
            if ($request->hasFile($f)) {
                $path = $request->file($f)->store('brands', 'public');
                $brand->{$f . '_path'} = $path;
            }
        }
        $brand->user_id = $request->user()->id;
        $brand->save();
        return back()->with('status','Marca guardada.');
    }
}
