@props(['folder'])

@php
    $colorMap = [
        'blue'    => ['bg' => 'bg-blue-50',    'border' => 'border-blue-200',  'icon' => 'text-blue-600',    'hover' => 'hover:border-blue-300',    'badge' => 'bg-blue-100 text-blue-700'],
        'indigo'  => ['bg' => 'bg-indigo-50',  'border' => 'border-indigo-200','icon' => 'text-indigo-600',  'hover' => 'hover:border-indigo-300',  'badge' => 'bg-indigo-100 text-indigo-700'],
        'emerald' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200','icon' => 'text-emerald-600','hover' => 'hover:border-emerald-300', 'badge' => 'bg-emerald-100 text-emerald-700'],
        'amber'   => ['bg' => 'bg-amber-50',   'border' => 'border-amber-200', 'icon' => 'text-amber-600',  'hover' => 'hover:border-amber-300',   'badge' => 'bg-amber-100 text-amber-700'],
        'rose'    => ['bg' => 'bg-rose-50',    'border' => 'border-rose-200',  'icon' => 'text-rose-600',    'hover' => 'hover:border-rose-300',    'badge' => 'bg-rose-100 text-rose-700'],
        'violet'  => ['bg' => 'bg-violet-50',  'border' => 'border-violet-200','icon' => 'text-violet-600',  'hover' => 'hover:border-violet-300',  'badge' => 'bg-violet-100 text-violet-700'],
    ];
    $c = $colorMap[$folder->color] ?? $colorMap['indigo'];
@endphp

<div id="folder-card-{{ $folder->id }}" class="group relative flex flex-col justify-between p-5 bg-white rounded-[5px] border border-gray-200 {{ $c['hover'] }} hover:-translate-y-0.5 transition-all duration-200 shadow-sm hover:shadow-md">
    <div>
        <!-- Ícono y Acciones -->
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-[5px] flex items-center justify-center {{ $c['bg'] }} {{ $c['icon'] }}">
                <span class="folder-icon-wrapper" data-icon="{{ $folder->icon ?: 'folder' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </span>
            </div>

            <!-- Botones de Acción -->
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                <button onclick="openEditModal({{ $folder->id }})" class="p-1.5 rounded-[5px] text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors cursor-pointer" title="Editar carpeta">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </button>
                <button onclick="confirmDeleteFolder({{ $folder->id }}, '{{ addslashes($folder->name) }}')" class="p-1.5 rounded-[5px] text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer" title="Eliminar carpeta">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Nombre y Descripción -->
        <h3 class="text-[15px] font-bold text-gray-900 break-words leading-snug">{{ $folder->name }}</h3>
        <p class="text-sm text-gray-400 mt-1 line-clamp-2 h-10 break-words leading-relaxed">{{ $folder->description ?: 'Sin descripción.' }}</p>
    </div>

    <!-- Pie de tarjeta -->
    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
        <span class="text-[11px] text-gray-400 font-medium">{{ $folder->created_at->diffForHumans() }}</span>
        <a href="#" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-700 font-semibold text-xs">
            Ver notas
            <svg class="w-3 h-3 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
</div>
