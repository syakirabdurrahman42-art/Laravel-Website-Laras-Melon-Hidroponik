@if (session('sukses'))
    <div class="alert alert-sukses" role="status">{!! icon('circle-check', 18) !!}<span>{{ session('sukses') }}</span></div>
@endif
@if ($errors->any())
    <div class="alert alert-error" role="alert">{!! icon('circle-alert', 18) !!}<span>{{ $errors->first() }}</span></div>
@endif
