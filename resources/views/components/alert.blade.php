@props(['type' => null, 'message' => null])

@if ($message)
    <div class="alert alert-{{ $type ?? 'info' }}" role="alert">
        {{ $message }}
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success" role="status">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        {{ session('error') }}
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Revisá los siguientes errores:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif