document.addEventListener('DOMContentLoaded', () => {
    const deleteForm = document.getElementById('deleteForm');
    const toast = document.getElementById('toast');
    const productoInput = document.getElementById('producto');
    const deleteBtn = document.getElementById('deleteBtn');

    deleteForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const producto = productoInput.value.trim();
        if (!producto) {
            showToast('Ingresa el nombre del producto', true);
            return;
        }

        deleteBtn.disabled = true;
        deleteBtn.textContent = 'Eliminando...';

        const formData = new FormData(deleteForm);

        try {
            const response = await fetch('api/delete.php', {
                method: 'POST',
                body: formData,
            });

            const result = await response.json();

            if (result.success) {
                showToast(result.message);
                deleteForm.reset();
            } else {
                showToast('Error: ' + result.message, true);
            }
        } catch (error) {
            showToast('Error de conexión con el servidor', true);
        } finally {
            deleteBtn.disabled = false;
            deleteBtn.textContent = 'Eliminar Producto';
        }
    });

    const showToast = (message, isError = false) => {
        toast.textContent = message;
        toast.style.background = isError ? 'var(--danger)' : 'var(--accent)';
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    };
});
