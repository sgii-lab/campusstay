@props(['type' => 'success'])

<div role="{{ $type === 'error' ? 'alert' : 'status' }}" {{ $attributes->class(['rounded-lg border px-4 py-3 font-medium', match ($type) {
    'success' => 'border-leaf-300 bg-leaf-50 text-leaf-700',
    'error' => 'border-red-300 bg-red-50 text-red-800',
    'info' => 'border-navy-200 bg-navy-50 text-navy-800',
}]) }}>{{ $slot }}</div>
