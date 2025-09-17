<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.onload = function() {
        const showNotification = (type, message) => {
            Swal.fire({
                icon: type,
                title: type === 'success' ? 'Sucesso!' : 'Erro!',
                text: message,
            });
        };

        @if (session('success'))
            showNotification('success', '{{ session('success') }}');
        @endif

        @if (session('error'))
            showNotification('error', '{{ session('error') }}');
        @endif
    };
</script>

<script>
    function confirmDelete(identifier) {
        Swal.fire({
            title: "Tem certeza?",
            text: "Esta ação não poderá ser desfeita!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Sim, deletar!",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${identifier}`).submit();
            }
        });
    }
</script>
