@props([
    'imageUrls' => [],
])

<div id="gallery" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"></div>

<!-- Modal da imagem -->
<div id="imageModal" class="hidden">
    <div class="fixed inset-0 z-50 bg-black bg-opacity-75 flex items-center justify-center">
        <div class="relative p-4">
            <button id="closeModalButton" class="absolute top-4 right-4 p-5 text-white text-3xl font-bold">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor">
                    <path
                        d="M376.6 84.5c11.3-13.6 9.5-33.8-4.1-45.1s-33.8-9.5-45.1 4.1L192 206 56.6 43.5C45.3 29.9 25.1 28.1 11.5 39.4S-3.9 70.9 7.4 84.5L150.3 256 7.4 427.5c-11.3 13.6-9.5 33.8 4.1 45.1s33.8 9.5 45.1-4.1L192 306 327.4 468.5c11.3 13.6 31.5 15.4 45.1 4.1s15.4-31.5 4.1-45.1L233.7 256 376.6 84.5z" />
                </svg>
            </button>
            <img id="modalImage" class="w-full max-w-6xl max-h-[90vh] h-auto rounded-lg" alt="Full Image">
        </div>
    </div>
</div>

<script>
    const gallery = document.getElementById('gallery');
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const closeModalButton = document.getElementById('closeModalButton');

    // Renderiza a galeria
    gallery.innerHTML = @json($imageUrls).map(url =>
        `<div><img src="${url}" class="h-48 w-full object-cover rounded-lg cursor-pointer" alt="Imagem da Galeria" onclick="modalImage.src='${url}', modal.classList.remove('hidden')"></div>`
    ).join('');

    // Fecha o modal quando clica fora da imagem
    modal.addEventListener('click', e => {
        if (!e.target.closest('.relative')) {
            modal.classList.add('hidden');
        }
    });

    // Fecha o modal quando o botão de fechar for clicado
    closeModalButton.addEventListener('click', e => {
        e.stopPropagation();
        modal.classList.add('hidden');
    });
</script>
