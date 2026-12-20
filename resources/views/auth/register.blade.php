<x-layout title="Registrace | PC Builder">
    <section class="auth">
        <h1>Registrace</h1>
        <p class="muted">Účet ti umožní ukládat sestavy.</p>

        <form method="POST" action="{{ route('register') }}" class="form">
            @csrf

            <label class="field">
                <span>Jméno</span>
                <input type="text" name="name" value="{{ old('name') }}" class="input">
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label class="field">
                <span>E-mail</span>
                <input type="email" name="email" value="{{ old('email') }}" class="input">
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label class="field">
                <span>Heslo</span>
                <input type="password" name="password" class="input">
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label class="field">
                <span>Heslo znovu</span>
                <input type="password" name="password_confirmation" class="input">
            </label>

            <button type="submit" class="button button-full">Zaregistrovat se</button>
        </form>

        <p class="small">Už máš účet? <a href="{{ route('login') }}" class="link">Přihlas se.</a></p>
    </section>
</x-layout>
