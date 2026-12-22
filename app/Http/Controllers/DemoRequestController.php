<?php

namespace App\Http\Controllers;

use App\Http\Requests\DemoRequestRequest;
use App\Mail\DemoRequestReceived;
use App\Models\DemoRequest;
use App\Models\Product;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoRequestController extends Controller
{
    public function create(Request $request): View
    {
        seo()->title('Demander une démonstration')
            ->description('Planifiez une démonstration personnalisée de nos logiciels avec un expert IMR Digital.');

        return view('pages.demo', [
            'products' => Product::query()->published()->ordered()->get(),
            'selected' => $request->query('logiciel'),
        ]);
    }

    public function store(DemoRequestRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $product = filled($data['product'] ?? null)
            ? Product::query()->published()->where('slug', $data['product'])->first()
            : null;

        $demo = DemoRequest::query()->create([
            ...collect($data)->except(['product', 'consent', 'website'])->all(),
            'product_id' => $product?->id,
            'ip_address' => $request->ip(),
        ]);

        Notifier::send(new DemoRequestReceived($demo));

        return back()->withFragment('envoi')->with([
            'status' => 'demo-sent',
            'receipt' => [
                'ref' => $demo->id,
                'at' => $demo->created_at->format('d/m/Y H:i'),
                'lines' => ['Démonstration' => $product?->name ?? 'À préciser', 'Au nom de' => $demo->full_name, 'Entreprise' => $demo->company],
            ],
        ]);
    }
}
