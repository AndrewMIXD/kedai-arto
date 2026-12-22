@if (session('toast') || session('success') || $errors->any())
    <div class="toast" role="status">
        <x-ikon :nama="$errors->any() ? 'warning-circle' : 'check'" :ukuran="20" />
        <span>{{ $errors->any() ? $errors->first() : (session('toast') ?? session('success')) }}</span>
    </div>
@endif
