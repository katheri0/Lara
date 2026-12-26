@if ($errors->any())
<div {{ $attributes->merge(['class' => 'mt-4 bg-red-100 p-3 rounded-lg flex items-center justify-center text-red-900 font-bold']) }}>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
</div>
@endif
