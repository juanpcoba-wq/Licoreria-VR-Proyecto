// ==========================================================
// carrito.js: LÓGICA DE INTERACCIÓN Y PREPARACIÓN DE DATOS
// ==========================================================

document.addEventListener('DOMContentLoaded', () => {
    // 1. Enlazar el archivo JS al HTML (debes añadir <script src="js/carrito.js"></script> al final de carrito.html)
    // 2. Definición de variables clave
    const carritoItemsContainer = document.getElementById('carrito-items');
    const totalFinalValor = document.getElementById('total-final-valor');
    const subtotalNetoValor = document.getElementById('subtotal-neto-valor');
    const btnComprar = document.getElementById('btn-comprar');
    
    // Lista de todos los productos en el carrito (se actualizará dinámicamente)
    let carrito = []; 

    // Función inicial para cargar los productos (simulando que vienen de una sesión o localStorage)
    function cargarProductosIniciales() {
        // Simulación de los productos que ya están en el HTML
        document.querySelectorAll('.carrito-item').forEach(itemElement => {
            const id = itemElement.getAttribute('data-producto-id');
            const cantidadInput = itemElement.querySelector('.item-quantity-input');
            const precioElement = itemElement.querySelector('.item-price-unit span');
            
            carrito.push({
                id: parseInt(id),
                nombre: itemElement.querySelector('.item-name').textContent,
                cantidad: parseInt(cantidadInput.value),
                precioUnitario: parseFloat(precioElement.getAttribute('data-price')),
                elementoDOM: itemElement // Referencia al elemento HTML para manipulación
            });

            // Añadir eventos a cada elemento
            cantidadInput.addEventListener('change', manejarCambioCantidad);
            itemElement.querySelector('.btn-quitar').addEventListener('click', manejarEliminarItem);
        });

        actualizarTotales();
    }

    // ==========================================================
    // CÁLCULOS Y ACTUALIZACIÓN DEL DOM
    // ==========================================================

    function calcularSubtotalItem(item) {
        return item.cantidad * item.precioUnitario;
    }

    function actualizarTotales() {
        let subtotalNeto = 0;
        
        carrito.forEach(item => {
            const subtotal = calcularSubtotalItem(item);
            subtotalNeto += subtotal;
            
            // Actualizar el valor en el DOM
            if (item.elementoDOM) {
                const subtotalElement = item.elementoDOM.querySelector('.item-subtotal-valor');
                subtotalElement.textContent = subtotal.toFixed(2);
            }
        });

        // NOTA: Para simplificar, asumimos IVA 0% (Total = Subtotal Neto)
        const totalPagar = subtotalNeto;

        subtotalNetoValor.textContent = `$${subtotalNeto.toFixed(2)}`;
        totalFinalValor.textContent = `$${totalPagar.toFixed(2)}`;
    }

    // ==========================================================
    // MANEJO DE EVENTOS DEL CARRITO
    // ==========================================================

    function manejarCambioCantidad(event) {
        const input = event.target;
        const nuevoValor = parseInt(input.value);
        const productoId = input.closest('.carrito-item').getAttribute('data-producto-id');

        // Asegurar que la cantidad sea al menos 1
        if (nuevoValor < 1 || isNaN(nuevoValor)) {
            input.value = 1;
            return;
        }

        // Buscar y actualizar el producto en la lista 'carrito'
        const itemIndex = carrito.findIndex(item => item.id == productoId);
        if (itemIndex !== -1) {
            carrito[itemIndex].cantidad = nuevoValor;
            actualizarTotales();
        }
    }

    function manejarEliminarItem(event) {
        const itemElement = event.target.closest('.carrito-item');
        const productoId = itemElement.getAttribute('data-producto-id');

        // Eliminar del array 'carrito'
        carrito = carrito.filter(item => item.id != productoId);

        // Eliminar del DOM
        itemElement.remove();

        // Actualizar totales
        actualizarTotales();
        
        if (carrito.length === 0) {
            // Lógica para mostrar carrito vacío si es necesario
            console.log("Carrito vacío.");
        }
    }


    // ==========================================================
    // FUNCIÓN CLAVE: PREPARACIÓN Y ENVÍO A LA API REST (HU3)
    // ==========================================================

    async function finalizarCompra() {
        if (carrito.length === 0) {
            alert("El carrito está vacío. Agrega productos antes de finalizar.");
            return;
        }

        const nombreCliente = document.getElementById('nombre-cliente').value.trim();
        const direccionCliente = document.getElementById('direccion-cliente').value.trim();
        const emailCliente = document.getElementById('email-cliente').value.trim();

        if (!nombreCliente || !emailCliente || !direccionCliente) {
            alert("Por favor, completa tus datos de entrega.");
            return;
        }

        // Estructura de Datos para la API REST (JSON)
        const datosPedido = {
            cliente: {
                nombre: nombreCliente,
                direccion: direccionCliente,
                email: emailCliente
            },
            productos: carrito.map(item => ({
                id_producto: item.id,
                cantidad: item.cantidad,
                precio_unitario: item.precioUnitario
            })),
            total: parseFloat(totalFinalValor.textContent.replace('$', ''))
        };
        
        btnComprar.disabled = true;
        btnComprar.textContent = "Procesando...";

        console.log("Datos listos para enviar a la API (HU3):", datosPedido);
        
        // --- AQUÍ VA LA LLAMADA FETCH A TU API REST ---
        // La URL será algo como: /licoreria_vr/api/ventas/registrarPedido.php
        /*
        try {
            const response = await fetch('/licoreria_vr/api/ventas/registrarPedido.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(datosPedido)
            });

            const resultado = await response.json();

            if (resultado.exito) {
                alert(`¡Pedido # ${resultado.id_venta} registrado con éxito!`);
                // Redirigir o vaciar carrito
            } else {
                alert("Error al registrar el pedido: " + resultado.mensaje);
            }
        } catch (error) {
            console.error("Error en la comunicación con la API:", error);
            alert("Error de conexión con el servidor.");
        } finally {
            btnComprar.disabled = false;
            btnComprar.textContent = "PROCESAR PEDIDO";
        }
        */
        // Por ahora, solo simula el éxito
        setTimeout(() => {
            alert("Simulación: Pedido registrado con éxito. ¡Continúa con la implementación de la API!");
            btnComprar.disabled = false;
            btnComprar.textContent = "PROCESAR PEDIDO";
        }, 1500);

    }

    // ==========================================================
    // INICIALIZACIÓN
    // ==========================================================

    cargarProductosIniciales();
    btnComprar.addEventListener('click', finalizarCompra);
});