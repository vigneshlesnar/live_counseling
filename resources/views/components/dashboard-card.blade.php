@props(['title', 'value', 'note'])

<div class="bg-white p-4 rounded shadow">
  <h2 class="text-sm text-gray-600">{{ $title }}</h2>
  <p class="text-2xl font-bold text-green-600">{{ $value }}</p>
  <p class="text-xs text-gray-500">{{ $note }}</p>
</div>
