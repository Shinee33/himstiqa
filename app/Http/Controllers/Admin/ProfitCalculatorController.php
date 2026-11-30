<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfitCalculatorController extends Controller
{
    public function index(): View
    {
        $records = ProductCost::query()->with('product')->latest()->paginate(20);

        return view('admin.profit-calculator.index', ['records' => $records]);
    }

    public function create(): View
    {
        return view('admin.profit-calculator.form', [
            'record' => new ProductCost(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAndCompute($request);
        ProductCost::query()->create($data);

        return redirect()->route('admin.profit.index')
            ->with('success', "Kalkulasi \"{$data['label']}\" disimpan.");
    }

    public function show(ProductCost $profitCalculator): View
    {
        return view('admin.profit-calculator.form', ['record' => $profitCalculator, 'readonly' => true]);
    }

    public function edit(ProductCost $profitCalculator): View
    {
        return view('admin.profit-calculator.form', ['record' => $profitCalculator]);
    }

    public function update(Request $request, ProductCost $profitCalculator): RedirectResponse
    {
        $data = $this->validateAndCompute($request);
        $profitCalculator->update($data);

        return redirect()->route('admin.profit.index')
            ->with('success', "Kalkulasi \"{$data['label']}\" diperbarui.");
    }

    public function destroy(ProductCost $profitCalculator): RedirectResponse
    {
        $profitCalculator->delete();

        return redirect()->route('admin.profit.index')->with('success', 'Kalkulasi dihapus.');
    }

    /**
     * AJAX: live compute without saving.
     */
    public function compute(Request $request): \Illuminate\Http\JsonResponse
    {
        $items = $request->input('cost_items', []);
        $margin = (float) $request->input('margin_percent', 30);

        $baseCost       = ProductCost::sumCostItems($items);
        $suggestedPrice = ProductCost::computePrice($baseCost, $margin);
        $profit         = $suggestedPrice - $baseCost;
        $profitPct      = $baseCost > 0 ? round($profit / $suggestedPrice * 100, 2) : 0;

        return response()->json([
            'base_cost'       => $baseCost,
            'suggested_price' => $suggestedPrice,
            'profit'          => $profit,
            'profit_pct'      => $profitPct,
        ]);
    }

    private function validateAndCompute(Request $request): array
    {
        $validated = $request->validate([
            'label'              => ['required', 'string', 'max:200'],
            'margin_percent'     => ['required', 'numeric', 'min:0', 'max:99'],
            'cost_item_names'    => ['required', 'array', 'min:1'],
            'cost_item_names.*'  => ['required', 'string', 'max:120'],
            'cost_item_amounts'  => ['required', 'array', 'min:1'],
            'cost_item_amounts.*'=> ['required', 'integer', 'min:0'],
        ]);

        $costItems = [];
        foreach ($validated['cost_item_names'] as $i => $name) {
            $amount = (int) ($validated['cost_item_amounts'][$i] ?? 0);
            $costItems[] = ['name' => trim($name), 'amount' => $amount];
        }

        $baseCost       = ProductCost::sumCostItems($costItems);
        $suggestedPrice = ProductCost::computePrice($baseCost, (float) $validated['margin_percent']);

        return [
            'label'           => $validated['label'],
            'cost_items'      => $costItems,
            'margin_percent'  => $validated['margin_percent'],
            'base_cost'       => $baseCost,
            'suggested_price' => $suggestedPrice,
        ];
    }
}
