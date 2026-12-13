@if (session('success'))
    <div class="ok">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="loi">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
