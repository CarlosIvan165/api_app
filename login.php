<!-- Botón para abrir la modal -->
<button
    onclick="openModal()"
    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
    Abrir modal
</button>

<!-- Fondo oscuro -->
<div
    id="modal"
    onclick="closeModal()"
    class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-50">
    <div
        onclick="event.stopPropagation()"
        class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">

        <!-- Botón cerrar -->
        <button
            onclick="closeModal()"
            class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl">
            ✕
        </button>

        <!-- Contenido -->
        <h2 class="text-xl font-bold mb-4">Título de la modal</h2>
        <p class="text-gray-600 mb-4">
            Esta es una modal hecha con Tailwind y JavaScript.
        </p>

        <!-- Ejemplo con PHP -->
        <p class="text-sm text-gray-500">
            Usuario: <strong><?php echo "Carlos"; ?></strong>
        </p>

        <!-- Acciones -->
        <div class="mt-6 flex justify-end gap-2">
            <button
                onclick="closeModal()"
                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Cancelar
            </button>
            <button
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Confirmar
            </button>
        </div>
    </div>
</div>