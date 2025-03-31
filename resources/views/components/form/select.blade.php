@props([
    'id' => null,
    'name' => null,
    'label' => 'Label Input',
    'options' => [],
])

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>
    <select name="{{ $name }}" id="{{ $id }}"
        class="border mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        {{ $attributes }}>
        @foreach ($options as $option)
            <option value="{{ $option['value'] }}" {{ old($name, $option['default'] ?? '') == $option['value'] ? 'selected' : '' }}>
                {{ $option['label'] }}
            </option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
