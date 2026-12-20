<x-layout title="Moje sestavy | PC Builder">
    <section class="page">
        @if (session('message'))
            <p class="message">{{ session('message') }}</p>
        @endif

        <h1>Moje sestavy</h1>

        @if (count($builds) === 0)
            <p class="muted">Zatím nemáš žádnou uloženou sestavu.</p>
        @else
            <table class="table table-tall">
                @foreach ($builds as $build)
                    <tr>
                        <td class="cell-label">{{ $build->created_at->format('j. n. Y') }}</td>
                        <td>{{ $build->name }}</td>
                        <td class="cell-price">{{ number_format($build->totalPrice(), 0, ',', ' ') }} Kč</td>
                        <td class="cell-action">
                            <a href="{{ route('builds.open', $build->id) }}" class="link">Otevřít</a>
                        </td>
                        <td class="cell-action">
                            <form method="POST" action="{{ route('builds.destroy', $build->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link link-strong">Smazat</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif

        <div class="actions">
            <a href="{{ route('builds.create') }}" class="button button-secondary">Nová sestava</a>
        </div>
    </section>
</x-layout>
