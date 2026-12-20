<x-layout title="{{ $category->name }} | PC Builder">
    <section class="page">
        <a href="{{ route('builds.index') }}" class="back">← Zpět na sestavu</a>

        <h1>{{ $category->name }}</h1>

        <table class="table">
            @foreach ($components as $component)
                <tr>
                    <td class="cell-label">{{ $component->manufacturer }}</td>
                    <td>{{ $component->name }}</td>
                    <td class="cell-price">{{ number_format($component->price, 0, ',', ' ') }} Kč</td>
                    <td class="cell-action">
                        @if ($component->id == $selectedId)
                            <span class="muted">Vybráno</span>
                        @else
                            <form method="POST" action="{{ route('builds.add') }}">
                                @csrf
                                <input type="hidden" name="component_id" value="{{ $component->id }}">
                                <button type="submit" class="link">Přidat</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </section>
</x-layout>
