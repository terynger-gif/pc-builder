<?php

namespace App\Http\Controllers;

use App\Models\Build;
use App\Models\BuildItem;
use App\Models\Category;
use App\Models\Component;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// rozdelana sestava je v session: [id kategorie => id dilu]
class BuildController extends Controller
{
    public function index()
    {
        $selected = session('build', []);
        $categories = Category::orderBy('position')->get();

        $rows = [];
        $parts = [];     // pro kontrolu kompatibility
        $missing = [];   // co jeste chybi
        $total = 0;

        foreach ($categories as $category) {
            $component = null;

            if (isset($selected[$category->id])) {
                $component = Component::find($selected[$category->id]);
            }

            if ($component) {
                $parts[$category->name] = $component;
                $total += $component->price;
            } else {
                $missing[] = mb_strtolower($category->name);
            }

            $rows[] = ['category' => $category, 'component' => $component];
        }

        $problems = $this->checkCompatibility($parts);

        return view('builds.index', [
            'rows' => $rows,
            'total' => $total,
            'missing' => $missing,
            'problems' => $problems,
        ]);
    }

    // nova sestava = smazat session
    public function create()
    {
        session()->forget('build');

        return redirect()->route('builds.index');
    }

    public function choose($id)
    {
        $category = Category::findOrFail($id);
        $components = Component::where('category_id', $category->id)->orderBy('price')->get();
        $selected = session('build', []);

        return view('builds.choose', [
            'category' => $category,
            'components' => $components,
            'selectedId' => $selected[$category->id] ?? null,
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'component_id' => 'required|exists:components,id',
        ]);

        $component = Component::find($validated['component_id']);

        $build = session('build', []);
        $build[$component->category_id] = $component->id; // v kategorii max 1 dil, prepise se
        session(['build' => $build]);

        return redirect()->route('builds.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:50',
        ], [
            'name.required' => 'Zadej název sestavy.',
            'name.min' => 'Název musí mít aspoň 3 znaky.',
            'name.max' => 'Název může mít nejvýš 50 znaků.',
        ]);

        $selected = session('build', []);

        if (count($selected) === 0) {
            return redirect()->route('builds.index');
        }

        $build = Build::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
        ]);

        foreach ($selected as $componentId) {
            BuildItem::create([
                'build_id' => $build->id,
                'component_id' => $componentId,
            ]);
        }

        session()->forget('build');

        return redirect()->route('builds.mine')->with('message', 'Sestava byla uložena.');
    }

    public function mine()
    {
        $builds = Build::where('user_id', Auth::id())
            ->with('items.component')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('builds.mine', ['builds' => $builds]);
    }

    // ulozenou sestavu nacte zpet do session
    public function open($id)
    {
        $build = $this->findOwnBuild($id);

        $selected = [];

        foreach ($build->items as $item) {
            $selected[$item->component->category_id] = $item->component_id;
        }

        session(['build' => $selected]);

        return redirect()->route('builds.index');
    }

    // build_items smaze cascade
    public function destroy($id)
    {
        $build = $this->findOwnBuild($id);
        $build->delete();

        return redirect()->route('builds.mine')->with('message', 'Sestava byla smazána.');
    }

    // aby nikdo nemohl otevrit/smazat cizi sestavu
    private function findOwnBuild($id)
    {
        $build = Build::findOrFail($id);

        if ($build->user_id != Auth::id()) {
            abort(403);
        }

        return $build;
    }

    // vraci seznam problemu, prazdny = ok
    private function checkCompatibility($parts)
    {
        $problems = [];

        $cpu = $parts['Procesor'] ?? null;
        $board = $parts['Základní deska'] ?? null;
        $ram = $parts['Paměť RAM'] ?? null;
        $psu = $parts['Zdroj'] ?? null;

        // patice
        if ($cpu && $board && $cpu->socket !== $board->socket) {
            $problems[] = "Procesor ({$cpu->socket}) nepasuje do základní desky ({$board->socket}).";
        }

        // DDR4 / DDR5
        if ($ram && $board && $ram->memory_type !== $board->memory_type) {
            $problems[] = "Paměť {$ram->memory_type} nepasuje do desky pro {$board->memory_type}.";
        }

        // zdroj: spotreba ostatnich dilu + 100 W rezerva
        if ($psu) {
            $needed = 100;

            foreach ($parts as $categoryName => $part) {
                if ($categoryName !== 'Zdroj') {
                    $needed += $part->watts ?? 0;
                }
            }

            if ($psu->watts < $needed) {
                $problems[] = "Zdroj je slabý, sestava potřebuje aspoň {$needed} W.";
            }
        }

        return $problems;
    }
}
