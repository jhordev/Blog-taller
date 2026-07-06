<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NoteFlow - Organizador de Notas</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        /* Scrollbar sutil */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full min-h-screen flex flex-col antialiased bg-[#f4f6fb] text-gray-800">

    <!-- ═══════════════════════════════════════ -->
    <!-- HEADER / NAVBAR                        -->
    <!-- ═══════════════════════════════════════ -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-[0_1px_3px_rgba(0,0,0,0.04)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[60px]">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-[5px] bg-indigo-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900 leading-tight">NoteFlow</h1>
                        <p class="text-[11px] text-gray-400 leading-none font-medium">Organizador de notas</p>
                    </div>
                </div>

                <!-- Botón Nueva Carpeta -->
                <button onclick="openCreateModal()" id="btn-new-folder" class="inline-flex items-center gap-2 px-4 h-9 rounded-[5px] bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700 active:scale-[0.97] transition-all shadow-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Nueva Carpeta
                </button>
            </div>
        </div>
    </header>

    <!-- ═══════════════════════════════════════ -->
    <!-- MAIN CONTENT                           -->
    <!-- ═══════════════════════════════════════ -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Hero / Bienvenida -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 sm:p-8 rounded-[5px] border border-gray-200 shadow-sm">
            <div>
                <h2 class="text-2xl sm:text-[26px] font-extrabold text-gray-900 tracking-tight">Mis Carpetas</h2>
                <p class="text-gray-500 mt-1.5 max-w-xl text-sm leading-relaxed">
                    Organiza tus pensamientos, ideas y proyectos. Crea carpetas temáticas para clasificar tus notas.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-center px-5 py-3 bg-indigo-50 rounded-[5px] border border-indigo-100 min-w-[90px]">
                    <div id="folders-count" class="text-2xl font-extrabold text-indigo-600">{{ $folders->count() }}</div>
                    <div class="text-[11px] text-indigo-400 uppercase tracking-wider font-bold mt-0.5">Carpetas</div>
                </div>
            </div>
        </div>

        <!-- Grid de Carpetas -->
        <div id="folders-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($folders as $folder)
                <x-folder-card :folder="$folder" />
            @empty
                <!-- Estado Vacío -->
                <div id="empty-state" class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-16 h-16 rounded-[5px] bg-gray-100 flex items-center justify-center mb-4 border border-gray-200">
                        <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700">Aún no tienes carpetas</h3>
                    <p class="text-gray-400 text-sm mt-1 max-w-sm">Organiza tus notas de forma estructurada creando tu primera carpeta ahora mismo.</p>
                    <button onclick="openCreateModal()" class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-[5px] bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm active:scale-[0.97] transition-all cursor-pointer shadow-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Crear mi primera carpeta
                    </button>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white py-5 text-center text-xs text-gray-400">
        <p>&copy; 2026 NoteFlow. Diseñado con amor.</p>
    </footer>

    <!-- ═══════════════════════════════════════════════ -->
    <!-- MODAL: CREAR / EDITAR CARPETA                  -->
    <!-- ═══════════════════════════════════════════════ -->
    <div id="folder-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2px] opacity-0 pointer-events-none transition-all duration-200">
        <div class="w-full max-w-md bg-white rounded-[5px] border border-gray-200 shadow-xl overflow-hidden transform scale-95 transition-transform duration-200">
            <!-- Encabezado del Modal -->
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/60">
                <h3 id="modal-title" class="text-base font-bold text-gray-900">Nueva Carpeta</h3>
                <button onclick="closeModal()" class="p-1 rounded-[5px] text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Formulario -->
            <form id="folder-form" onsubmit="saveFolder(event)">
                <input type="hidden" id="folder-id">

                <div class="p-6 space-y-5">
                    <!-- Nombre -->
                    <div>
                        <label for="input-name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre de la carpeta <span class="text-red-500">*</span></label>
                        <input type="text" id="input-name" required maxlength="50" class="w-full h-10 px-3 bg-white border border-gray-300 rounded-[5px] text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all" placeholder="Ej. Proyectos, Personal, Universidad">
                        <p id="error-name" class="text-red-500 text-xs mt-1 hidden"></p>
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="input-description" class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción <span class="text-gray-400 font-normal">(Opcional)</span></label>
                        <textarea id="input-description" rows="3" maxlength="255" class="w-full p-3 bg-white border border-gray-300 rounded-[5px] text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all resize-none" placeholder="Breve detalle sobre lo que almacenarás aquí..."></textarea>
                        <p id="error-description" class="text-red-500 text-xs mt-1 hidden"></p>
                    </div>

                    <!-- Selector de Color -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Color temático</label>
                        <div class="flex flex-wrap gap-2.5">
                            <label class="relative flex items-center justify-center w-8 h-8 rounded-full bg-blue-500 cursor-pointer hover:scale-110 active:scale-95 transition-all shadow-sm">
                                <input type="radio" name="color" value="blue" checked class="sr-only peer">
                                <span class="w-3.5 h-3.5 border-2 border-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                            </label>
                            <label class="relative flex items-center justify-center w-8 h-8 rounded-full bg-indigo-500 cursor-pointer hover:scale-110 active:scale-95 transition-all shadow-sm">
                                <input type="radio" name="color" value="indigo" class="sr-only peer">
                                <span class="w-3.5 h-3.5 border-2 border-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                            </label>
                            <label class="relative flex items-center justify-center w-8 h-8 rounded-full bg-emerald-500 cursor-pointer hover:scale-110 active:scale-95 transition-all shadow-sm">
                                <input type="radio" name="color" value="emerald" class="sr-only peer">
                                <span class="w-3.5 h-3.5 border-2 border-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                            </label>
                            <label class="relative flex items-center justify-center w-8 h-8 rounded-full bg-amber-500 cursor-pointer hover:scale-110 active:scale-95 transition-all shadow-sm">
                                <input type="radio" name="color" value="amber" class="sr-only peer">
                                <span class="w-3.5 h-3.5 border-2 border-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                            </label>
                            <label class="relative flex items-center justify-center w-8 h-8 rounded-full bg-rose-500 cursor-pointer hover:scale-110 active:scale-95 transition-all shadow-sm">
                                <input type="radio" name="color" value="rose" class="sr-only peer">
                                <span class="w-3.5 h-3.5 border-2 border-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                            </label>
                            <label class="relative flex items-center justify-center w-8 h-8 rounded-full bg-violet-600 cursor-pointer hover:scale-110 active:scale-95 transition-all shadow-sm">
                                <input type="radio" name="color" value="violet" class="sr-only peer">
                                <span class="w-3.5 h-3.5 border-2 border-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Selector de Ícono -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ícono representativo</label>
                        <div class="grid grid-cols-6 gap-2">
                            <!-- Folder -->
                            <label class="flex items-center justify-center h-10 bg-gray-50 border border-gray-200 hover:border-gray-300 rounded-[5px] cursor-pointer relative transition-colors">
                                <input type="radio" name="icon" value="folder" checked class="sr-only peer">
                                <span class="absolute inset-0 rounded-[5px] border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 pointer-events-none"></span>
                                <svg class="w-5 h-5 relative z-10 text-gray-500 peer-checked:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                            </label>
                            <!-- Briefcase -->
                            <label class="flex items-center justify-center h-10 bg-gray-50 border border-gray-200 hover:border-gray-300 rounded-[5px] cursor-pointer relative transition-colors">
                                <input type="radio" name="icon" value="briefcase" class="sr-only peer">
                                <span class="absolute inset-0 rounded-[5px] border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 pointer-events-none"></span>
                                <svg class="w-5 h-5 relative z-10 text-gray-500 peer-checked:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </label>
                            <!-- Book -->
                            <label class="flex items-center justify-center h-10 bg-gray-50 border border-gray-200 hover:border-gray-300 rounded-[5px] cursor-pointer relative transition-colors">
                                <input type="radio" name="icon" value="book" class="sr-only peer">
                                <span class="absolute inset-0 rounded-[5px] border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 pointer-events-none"></span>
                                <svg class="w-5 h-5 relative z-10 text-gray-500 peer-checked:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </label>
                            <!-- Idea -->
                            <label class="flex items-center justify-center h-10 bg-gray-50 border border-gray-200 hover:border-gray-300 rounded-[5px] cursor-pointer relative transition-colors">
                                <input type="radio" name="icon" value="idea" class="sr-only peer">
                                <span class="absolute inset-0 rounded-[5px] border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 pointer-events-none"></span>
                                <svg class="w-5 h-5 relative z-10 text-gray-500 peer-checked:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 01-2 2h0a2 2 0 01-2-2v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </label>
                            <!-- Heart -->
                            <label class="flex items-center justify-center h-10 bg-gray-50 border border-gray-200 hover:border-gray-300 rounded-[5px] cursor-pointer relative transition-colors">
                                <input type="radio" name="icon" value="heart" class="sr-only peer">
                                <span class="absolute inset-0 rounded-[5px] border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 pointer-events-none"></span>
                                <svg class="w-5 h-5 relative z-10 text-gray-500 peer-checked:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </label>
                            <!-- Chart -->
                            <label class="flex items-center justify-center h-10 bg-gray-50 border border-gray-200 hover:border-gray-300 rounded-[5px] cursor-pointer relative transition-colors">
                                <input type="radio" name="icon" value="chart" class="sr-only peer">
                                <span class="absolute inset-0 rounded-[5px] border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 pointer-events-none"></span>
                                <svg class="w-5 h-5 relative z-10 text-gray-500 peer-checked:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                </svg>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Pie del Modal -->
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/60 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-[5px] border border-gray-300 text-gray-600 hover:text-gray-800 hover:bg-gray-100 text-sm font-medium transition-all cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" id="btn-save" class="px-5 py-2 rounded-[5px] bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold active:scale-[0.97] transition-all cursor-pointer shadow-sm">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════ -->
    <!-- MODAL: CONFIRMAR ELIMINACIÓN                   -->
    <!-- ═══════════════════════════════════════════════ -->
    <div id="delete-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2px] opacity-0 pointer-events-none transition-all duration-200">
        <div class="w-full max-w-sm bg-white rounded-[5px] border border-gray-200 shadow-xl p-6 transform scale-95 transition-transform duration-200">
            <div class="w-11 h-11 rounded-[5px] bg-red-50 border border-red-100 text-red-500 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            <h3 class="text-base font-bold text-gray-900 mb-1">¿Eliminar carpeta?</h3>
            <p class="text-sm text-gray-500 mb-6 leading-relaxed">Esta acción enviará la carpeta "<span id="delete-folder-name" class="font-semibold text-gray-800"></span>" a la papelera. Podrás recuperarla después.</p>

            <div class="flex justify-end gap-3">
                <button onclick="closeDeleteModal()" class="px-4 py-2 rounded-[5px] border border-gray-300 text-gray-600 hover:text-gray-800 hover:bg-gray-100 text-sm font-medium transition-all cursor-pointer">
                    Cancelar
                </button>
                <button id="btn-confirm-delete" class="px-4 py-2 rounded-[5px] bg-red-600 hover:bg-red-700 text-white text-sm font-semibold active:scale-[0.97] transition-all cursor-pointer shadow-sm">
                    Eliminar
                </button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════ -->
    <!-- TOAST DE NOTIFICACIÓN                          -->
    <!-- ═══════════════════════════════════════════════ -->
    <x-toast />

    <!-- ═══════════════════════════════════════════════ -->
    <!-- JAVASCRIPT DE INTERACTIVIDAD                   -->
    <!-- ═══════════════════════════════════════════════ -->
    <script>
        // SVGs de Íconos para renderizar dinámicamente
        const ICON_MAP = {
            folder: `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>`,
            briefcase: `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>`,
            book: `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>`,
            idea: `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 01-2 2h0a2 2 0 01-2-2v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>`,
            heart: `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>`,
            chart: `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>`
        };

        // Renderizar íconos al cargar
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.folder-icon-wrapper').forEach(wrapper => {
                const icon = wrapper.getAttribute('data-icon');
                if (ICON_MAP[icon]) {
                    wrapper.innerHTML = ICON_MAP[icon];
                }
            });
        });

        // Configuración de Headers de CSRF para Fetch
        const headers = {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        };

        // Modales y Control de Formulario
        const folderModal = document.getElementById('folder-modal');
        const folderModalContent = folderModal.querySelector('div');
        const folderForm = document.getElementById('folder-form');
        const modalTitle = document.getElementById('modal-title');

        const deleteModal = document.getElementById('delete-modal');
        const deleteModalContent = deleteModal.querySelector('div');
        let folderIdToDelete = null;

        function openCreateModal() {
            modalTitle.innerText = "Nueva Carpeta";
            folderForm.reset();
            document.getElementById('folder-id').value = "";
            clearErrors();

            // Restaurar selección por defecto
            document.querySelector('input[name="color"][value="blue"]').checked = true;
            document.querySelector('input[name="icon"][value="folder"]').checked = true;

            // Restaurar botón guardar
            const btnSave = document.getElementById('btn-save');
            btnSave.disabled = false;
            btnSave.innerText = "Guardar";

            folderModal.classList.remove('pointer-events-none', 'opacity-0');
            folderModalContent.classList.remove('scale-95');
        }

        function openEditModal(id) {
            modalTitle.innerText = "Editar Carpeta";
            clearErrors();

            // Restaurar botón guardar
            const btnSave = document.getElementById('btn-save');
            btnSave.disabled = false;
            btnSave.innerText = "Guardar";

            fetch(`/folders/${id}`, { headers })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const folder = data.folder;
                        document.getElementById('folder-id').value = folder.id;
                        document.getElementById('input-name').value = folder.name;
                        document.getElementById('input-description').value = folder.description || "";

                        const colorInput = document.querySelector(`input[name="color"][value="${folder.color || 'blue'}"]`);
                        if (colorInput) colorInput.checked = true;

                        const iconInput = document.querySelector(`input[name="icon"][value="${folder.icon || 'folder'}"]`);
                        if (iconInput) iconInput.checked = true;

                        folderModal.classList.remove('pointer-events-none', 'opacity-0');
                        folderModalContent.classList.remove('scale-95');
                    }
                })
                .catch(err => {
                    showToast("Error al obtener datos de la carpeta", "error");
                });
        }

        function closeModal() {
            folderModal.classList.add('pointer-events-none', 'opacity-0');
            folderModalContent.classList.add('scale-95');
        }

        function clearErrors() {
            document.getElementById('error-name').classList.add('hidden');
            document.getElementById('error-description').classList.add('hidden');
        }

        // Crear/Actualizar carpeta mediante AJAX
        function saveFolder(e) {
            e.preventDefault();
            clearErrors();

            const id = document.getElementById('folder-id').value;
            const name = document.getElementById('input-name').value;
            const description = document.getElementById('input-description').value;
            const color = document.querySelector('input[name="color"]:checked')?.value || 'blue';
            const icon = document.querySelector('input[name="icon"]:checked')?.value || 'folder';

            const payload = { name, description, color, icon };
            const url = id ? `/folders/${id}` : '/folders';
            const method = id ? 'PUT' : 'POST';

            const btnSave = document.getElementById('btn-save');
            btnSave.disabled = true;
            btnSave.innerText = "Guardando...";

            fetch(url, {
                method: method,
                headers: headers,
                body: JSON.stringify(payload)
            })
            .then(async res => {
                // Intentar parsear JSON de forma segura
                let data;
                const contentType = res.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    data = await res.json();
                } else {
                    // El servidor devolvió HTML u otro formato (error 419, 500, etc.)
                    const text = await res.text();
                    throw { status: res.status, message: `Error del servidor (${res.status}). Recarga la página e intenta nuevamente.` };
                }

                if (!res.ok) {
                    throw { status: res.status, data };
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, "success");
                    closeModal();
                    setTimeout(() => location.reload(), 800);
                }
            })
            .catch(err => {
                btnSave.disabled = false;
                btnSave.innerText = "Guardar";

                if (err.data && err.data.errors) {
                    const errors = err.data.errors;
                    if (errors.name) {
                        const errName = document.getElementById('error-name');
                        errName.innerText = errors.name[0];
                        errName.classList.remove('hidden');
                    }
                    if (errors.description) {
                        const errDesc = document.getElementById('error-description');
                        errDesc.innerText = errors.description[0];
                        errDesc.classList.remove('hidden');
                    }
                } else if (err.message) {
                    showToast(err.message, "error");
                } else {
                    showToast("Ocurrió un error inesperado. Recarga la página e intenta nuevamente.", "error");
                }
            });
        }

        // Confirmar Eliminación
        function confirmDeleteFolder(id, name) {
            folderIdToDelete = id;
            document.getElementById('delete-folder-name').innerText = name;
            deleteModal.classList.remove('pointer-events-none', 'opacity-0');
            deleteModalContent.classList.remove('scale-95');
        }

        function closeDeleteModal() {
            deleteModal.classList.add('pointer-events-none', 'opacity-0');
            deleteModalContent.classList.add('scale-95');
            folderIdToDelete = null;
        }

        // Ejecutar eliminación mediante AJAX
        document.getElementById('btn-confirm-delete').addEventListener('click', () => {
            if (!folderIdToDelete) return;

            // Guardar el ID antes de cerrar el modal (closeDeleteModal lo pone en null)
            const deletingId = folderIdToDelete;

            fetch(`/folders/${deletingId}`, {
                method: 'DELETE',
                headers: headers
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, "success");
                    closeDeleteModal();

                    // Animación de salida y eliminación reactiva de la tarjeta
                    const card = document.getElementById(`folder-card-${deletingId}`);
                    if (card) {
                        card.style.transform = 'scale(0.95)';
                        card.style.opacity = '0';
                        card.style.transition = 'all 0.3s ease';
                        setTimeout(() => {
                            card.remove();
                            // Actualizar contador
                            const countEl = document.getElementById('folders-count');
                            if (countEl) {
                                const currentCount = parseInt(countEl.innerText) - 1;
                                countEl.innerText = currentCount;
                                if (currentCount === 0) {
                                    location.reload();
                                }
                            }
                        }, 300);
                    }
                } else {
                    showToast("No se pudo eliminar la carpeta.", "error");
                }
            })
            .catch(err => {
                showToast("Error de conexión al eliminar la carpeta", "error");
            });
        });

        // Toast de notificación
        function showToast(message, type = "success") {
            const toast = document.getElementById('toast');
            const toastIcon = document.getElementById('toast-icon');
            const toastMessage = document.getElementById('toast-message');

            toastMessage.innerText = message;

            if (type === "success") {
                toastIcon.className = "w-8 h-8 rounded-[5px] flex items-center justify-center bg-emerald-50 text-emerald-600";
                toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>`;
            } else {
                toastIcon.className = "w-8 h-8 rounded-[5px] flex items-center justify-center bg-red-50 text-red-600";
                toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>`;
            }

            toast.classList.remove('pointer-events-none', 'translate-y-10', 'opacity-0');

            setTimeout(() => {
                toast.classList.add('pointer-events-none', 'translate-y-10', 'opacity-0');
            }, 3000);
        }
    </script>
</body>
</html>
