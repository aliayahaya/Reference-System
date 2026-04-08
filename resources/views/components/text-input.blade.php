@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block mt-1 w-full rounded-md border border-gray-400 dark:border-gray-600 
                       bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm leading-tight
                       shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:focus:ring-indigo-600']) }}>
