        <div class="mb-4">
            <x-form-label for="title">{{$slot}}</x-form-label>
            <input
            {{$attributes->merge(['class'=>'w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100'])}}
            >
        </div>
