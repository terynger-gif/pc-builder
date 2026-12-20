<x-layout title="Sestava | PC Builder">
    <section class="page">
        @if (session('message'))
            <p class="message">{{ session('message') }}</p>
        @endif

        <h1>Nová sestava</h1>

        <table class="table">
            @foreach ($rows as $row)
                <tr>
                    <td class="cell-label">{{ $row['category']->name }}</td>

                    @if ($row['component'])
                        <td>{{ $row['component']->manufacturer }} {{ $row['component']->name }}</td>
                        <td class="cell-price">{{ number_format($row['component']->price, 0, ',', ' ') }} Kč</td>
                        <td class="cell-action">
                            <a href="{{ route('builds.choose', $row['category']->id) }}" class="link">Změnit</a>
                        </td>
                    @else
                        <td class="muted">Nevybráno</td>
                        <td class="cell-price muted">—</td>
                        <td class="cell-action">
                            <a href="{{ route('builds.choose', $row['category']->id) }}" class="link link-strong">Vybrat</a>
                        </td>
                    @endif
                </tr>
            @endforeach
        </table>

        <div class="summary">
            <div class="summary-status">
                @if (count($problems) > 0)
                    @foreach ($problems as $problem)
                        <p class="error">✕ {{ $problem }}</p>
                    @endforeach
                @elseif (count($missing) > 0)
                    <p>Chybí: {{ implode(', ', $missing) }}.</p>
                @else
                    <p>✓ Všechny díly jsou kompatibilní.</p>
                @endif
            </div>

            <strong class="summary-total">Celkem {{ number_format($total, 0, ',', ' ') }} Kč</strong>

            {{-- ulozit jen kdyz nic nechybi a vse pasuje --}}
            @if (count($missing) === 0 && count($problems) === 0)
                @auth
                    <form method="POST" action="{{ route('builds.store') }}" class="save-form">
                        @csrf
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Název sestavy" class="input">
                        <button type="submit" class="button">Uložit sestavu</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="button">Uložit sestavu</a>
                @endguest
            @endif
        </div>

        @error('name')
            <p class="error summary-error">{{ $message }}</p>
        @enderror
    </section>
</x-layout>
