document.addEventListener('DOMContentLoaded', () => {
    const saleForm = document.getElementById('saleForm');
    const toast = document.getElementById('toast');
    const inputCantidad = document.getElementById('cantidad');
    const inputPrecio = document.getElementById('precio');
    const inputTotal = document.getElementById('total');

    // Logic to calculate total automatically
    const calculateTotal = () => {
        const qty = parseInt(inputCantidad.value) || 0;
        const price = parseFloat(inputPrecio.value) || 0;
        
        const total = Math.max(0, qty * price);
        inputTotal.value = total.toFixed(2);
    };


    inputCantidad.addEventListener('input', calculateTotal);
    inputPrecio.addEventListener('input', calculateTotal);

    saleForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const cliente = document.getElementById('cliente').value.trim();
        const producto = document.getElementById('producto').value.trim();
        const qty = parseFloat(inputCantidad.value);
        const price = parseFloat(inputPrecio.value);
        const submitBtn = document.getElementById('submitBtn');

        // Validation logic
        if (!cliente || !producto) {
            showToast('Por favor, completa todos los campos', true);
            return;
        }

        if (qty <= 0 || price <= 0) {
            showToast('Cantidad y precio deben ser mayores a cero', true);
            return;
        }
        
        const formData = new FormData(saleForm);
        submitBtn.disabled = true;
        submitBtn.textContent = 'Guardando...';

        try {
            const response = await fetch('api/sales.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showToast('¡Venta registrada con éxito!');
                saleForm.reset();
                inputTotal.value = '0.00';
            } else {
                showToast('Error: ' + result.message, true);
            }
        } catch (error) {
            showToast('Error de conexión con el servidor', true);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Guardar Venta';
        }
    });

    const showToast = (message, isError = false) => {
        toast.textContent = message;
        toast.style.background = isError ? 'var(--danger)' : 'var(--accent)';
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    };
});
