<?php
// ==========================================================
// MÓDULO: inventario.php (Panel de Gestión de Inventario)
// IMPLEMENTA CRUD COMPLETO: READ, CREATE, UPDATE, DELETE
// ==========================================================
// NOTA: Recuerda descomentar y configurar la verificación de sesión (HU1)
/*
session_start();
if (!isset($_SESSION['usuario'])) { 
    header('Location: ../public/login.php'); 
    exit; 
}
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario | Admin V&R</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Estilos Oscuros para Panel de Administración (CRUD) */
        :root {
            --color-fondo-admin: #1e1e2d;
            --color-panel: #27293d;
            --color-texto-claro: #c2c7d0;
            --color-acento-principal: #007bff;
            --color-exito: #28a745;
            --color-advertencia: #ffc107;
            --color-peligro: #dc3545;
            --color-borde: #3c4055;
        }
        body {
            background-color: var(--color-fondo-admin);
            color: var(--color-texto-claro);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 95%;
            max-width: 1400px;
            margin: 30px auto;
            padding: 20px;
            background-color: var(--color-panel);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        h1 {
            border-bottom: 2px solid var(--color-acento-principal);
            padding-bottom: 10px;
            margin-bottom: 25px;
            color: white;
        }
        /* Botones de Acción */
        .btn {
            padding: 10px 15px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
            font-weight: bold;
        }
        .btn-primary { background-color: var(--color-exito); color: #fff; margin-bottom: 20px;}
        .btn-primary:hover { background-color: #1a8a36; }
        .btn-edit { background-color: var(--color-acento-principal); color: #fff; }
        .btn-edit:hover { background-color: #0056b3; }
        .btn-delete { background-color: var(--color-peligro); color: #fff; }
        .btn-delete:hover { background-color: #a71d2a; }

        /* Tabla y mensajes */
        #tabla-inventario { width: 100%; border-collapse: collapse; margin-top: 20px; }
        #tabla-inventario thead th { background-color: var(--color-borde); color: white; padding: 15px; text-align: left; }
        #tabla-inventario tbody td { padding: 12px 15px; border-bottom: 1px solid var(--color-borde); vertical-align: middle; }
        #tabla-inventario tbody tr:hover { background-color: #313449; }
        .stock-bajo { color: var(--color-peligro); font-weight: bold; }
        .stock-alto { color: var(--color-exito); }
        .mensaje-exito { color: var(--color-exito); font-weight: bold; }
        .mensaje-error { color: var(--color-peligro); font-weight: bold; }
        .mensaje-crud { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .mensaje-crud.mensaje-exito { background-color: #1f3b26; border: 1px solid var(--color-exito); }
        .mensaje-crud.mensaje-error { background-color: #4a2121; border: 1px solid var(--color-peligro); }


        /* Estilos del Modal */
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background-color: var(--color-panel);
            margin: 10% auto;
            padding: 30px;
            border: 1px solid var(--color-borde);
            width: 90%;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.8);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--color-borde);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .close-btn { color: var(--color-texto-claro); font-size: 28px; font-weight: bold; cursor: pointer; transition: color 0.2s; }
        .close-btn:hover, .close-btn:focus { color: var(--color-peligro); }
        .modal-content label { display: block; margin-bottom: 8px; margin-top: 15px; font-weight: bold; color: var(--color-texto-claro); }
        .modal-content input[type="text"], 
        .modal-content input[type="number"],
        .modal-content select { width: 95%; padding: 10px; border: 1px solid var(--color-borde); background-color: #3c4055; color: var(--color-texto-claro); border-radius: 5px; transition: border-color 0.2s; }
        .btn-submit { background-color: var(--color-acento-principal); color: white; margin-top: 20px; width: 100%; padding: 12px; font-size: 1.1em; }
        .btn-submit:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <div class="container">
        <h1><i class="fas fa-boxes"></i> Inventario de Productos (Licorería V&R)</h1>
        
        <button id="btn-crear-producto" class="btn btn-primary">
            <i class="fas fa-plus"></i> Añadir Producto
        </button>

        <p id="mensaje-estado"></p>
        <p id="mensaje-crud"></p>

        <table id="tabla-inventario">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Producto</th>
                    <th>Categoría</th>
                    <th>Precio ($)</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="6">Cargando inventario...</td></tr>
            </tbody>
        </table>
    </div>

    <div id="modal-producto" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modal-titulo">Crear Nuevo Producto</h2>
                <span class="close-btn">&times;</span>
            </div>
            
            <form id="form-producto">
                <input type="hidden" id="id" name="id" value=""> 

                <label for="nombre">Nombre del Producto:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="precio">Precio ($):</label>
                <input type="number" id="precio" name="precio" step="0.01" min="0" required>

                <label for="stock">Stock Inicial:</label>
                <input type="number" id="stock" name="stock" min="0" required>

                <label for="id_categoria">Categoría:</label>
                <select id="id_categoria" name="id_categoria" required>
                    <option value="">Seleccione una categoría</option>
                </select>

                <button type="submit" class="btn btn-submit" id="btn-guardar">
                    <i class="fas fa-save"></i> Guardar Producto
                </button>
            </form>
        </div>
    </div>
    
    <script>
        // ==========================================================
        // LÓGICA JAVASCRIPT PARA READ, CREATE, UPDATE Y DELETE
        // ==========================================================
        document.addEventListener('DOMContentLoaded', () => {
            const tbody = document.querySelector('#tabla-inventario tbody');
            const mensajeEstado = document.getElementById('mensaje-estado');
            const mensajeCRUD = document.getElementById('mensaje-crud');
            
            const btnCrearProducto = document.getElementById('btn-crear-producto');
            const modalProducto = document.getElementById('modal-producto');
            const closeBtn = document.querySelector('.close-btn');
            const formProducto = document.getElementById('form-producto');
            const btnGuardar = document.getElementById('btn-guardar');

            // APIs
            const API_READ_URL = '../api/inventario/obtenerProductos.php';
            const API_CREATE_URL = '../api/inventario/crearProducto.php';
            const API_UPDATE_URL = '../api/inventario/actualizarProducto.php';
            const API_DELETE_URL = '../api/inventario/eliminarProducto.php';
            
            let productosEnInventario = []; // Cache para datos de edición

            // --- Funciones de Mensajes ---
            function mostrarMensajeEstado(mensaje, tipo = 'info') {
                mensajeEstado.textContent = mensaje;
                mensajeEstado.className = (tipo === 'error' ? 'mensaje-crud mensaje-error' : (tipo === 'exito' ? 'mensaje-crud mensaje-exito' : ''));
            }

            function mostrarMensajeCRUD(mensaje, tipo = 'info') {
                mensajeCRUD.textContent = mensaje;
                mensajeCRUD.className = (tipo === 'error' ? 'mensaje-crud mensaje-error' : (tipo === 'exito' ? 'mensaje-crud mensaje-exito' : ''));
                if (tipo === 'exito' || tipo === 'error') {
                    setTimeout(() => { mensajeCRUD.textContent = ''; mensajeCRUD.className = ''; }, 5000);
                }
            }

            // --- Lógica de Categorías (TEMPORAL) ---
            // NOTA: En un proyecto real, se debe hacer una llamada FETCH a una API: /api/inventario/obtenerCategorias.php
            function cargarCategorias() {
                const selectCategoria = document.getElementById('id_categoria');
                
                // SIMULACIÓN DE DATOS DE CATEGORÍA
                const categoriasSimuladas = [
                    { id: 1, nombre: 'Whisky' },
                    { id: 2, nombre: 'Ron' },
                    { id: 3, nombre: 'Cerveza' },
                    { id: 4, nombre: 'Vodka' }
                ];
                
                selectCategoria.innerHTML = '<option value="" disabled selected>Seleccione una categoría</option>';
                categoriasSimuladas.forEach(cat => {
                    const option = document.createElement('option');
                    option.value = cat.id;
                    option.textContent = cat.nombre;
                    selectCategoria.appendChild(option);
                });
            }

            // --- Funciones de Modal ---
            function abrirModal(producto = null) {
                formProducto.reset();
                cargarCategorias();
                
                if (producto) {
                    // Modo EDICIÓN
                    document.getElementById('modal-titulo').textContent = 'Editar Producto ID: ' + producto.id;
                    document.getElementById('id').value = producto.id;
                    document.getElementById('nombre').value = producto.nombre;
                    document.getElementById('precio').value = producto.precio;
                    document.getElementById('stock').value = producto.stock;
                    
                    // Lógica para seleccionar la categoría: encuentra el ID por el nombre de categoría almacenado
                    const categoriasSimuladas = [
                        { id: 1, nombre: 'Whisky' }, { id: 2, nombre: 'Ron' }, 
                        { id: 3, nombre: 'Cerveza' }, { id: 4, nombre: 'Vodka' }
                    ];
                    const categoriaProducto = categoriasSimuladas.find(cat => cat.nombre === producto.categoria);
                    if (categoriaProducto) {
                        document.getElementById('id_categoria').value = categoriaProducto.id;
                    }

                    btnGuardar.innerHTML = '<i class="fas fa-save"></i> Guardar Cambios';
                } else {
                    // Modo CREACIÓN
                    document.getElementById('modal-titulo').textContent = 'Crear Nuevo Producto';
                    document.getElementById('id').value = ''; 
                    btnGuardar.innerHTML = '<i class="fas fa-save"></i> Guardar Producto';
                }
                modalProducto.style.display = 'flex';
            }

            function cerrarModal() {
                modalProducto.style.display = 'none';
            }

            // --- Lógica READ (Cargar Tabla) ---
            async function cargarInventario() {
                tbody.innerHTML = '<tr><td colspan="6">Cargando inventario...</td></tr>';
                mostrarMensajeEstado('Conectando al servicio de inventario...');
                productosEnInventario = []; 

                try {
                    const response = await fetch(API_READ_URL);
                    const data = await response.json();

                    if (data.exito && data.total > 0) {
                        productosEnInventario = data.datos; 
                        renderizarTabla(data.datos);
                        mostrarMensajeEstado(`Inventario cargado exitosamente. Total: ${data.total} productos.`, 'exito');
                    } else {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">' + (data.mensaje || 'No se encontraron productos.') + '</td></tr>';
                        mostrarMensajeEstado('Inventario vacío o error al cargar.', 'info');
                    }
                } catch (error) {
                    tbody.innerHTML = '<tr><td colspan="6" class="stock-bajo" style="text-align: center;">Error al conectar con la API: ' + error.message + '. Revise XAMPP/Ruta.</td></tr>';
                    mostrarMensajeEstado('Fallo crítico al cargar el inventario.', 'error');
                }
            }

            function renderizarTabla(productos) {
                tbody.innerHTML = ''; 
                productos.forEach(producto => {
                    const row = document.createElement('tr');
                    const claseStock = producto.stock < 10 && producto.stock > 0 ? 'stock-bajo' : (producto.stock === 0 ? 'stock-bajo' : 'stock-alto');
                    
                    row.innerHTML = `
                        <td>${producto.id}</td>
                        <td>${producto.nombre}</td>
                        <td>${producto.categoria}</td>
                        <td>$${producto.precio.toFixed(2)}</td>
                        <td class="${claseStock}">${producto.stock}</td>
                        <td>
                            <button class="btn btn-edit" data-id="${producto.id}"><i class="fas fa-edit"></i> Editar</button>
                            <button class="btn btn-delete" data-id="${producto.id}"><i class="fas fa-trash-alt"></i> Eliminar</button>
                        </td>
                    `;
                    tbody.appendChild(row);

                    // --- Evento para EDITAR (UPDATE) ---
                    row.querySelector('.btn-edit').addEventListener('click', (e) => {
                        const id = parseInt(e.currentTarget.getAttribute('data-id'));
                        const productoAEditar = productosEnInventario.find(p => p.id === id);
                        if (productoAEditar) {
                            abrirModal(productoAEditar);
                        } else {
                            mostrarMensajeCRUD('Error: Producto no encontrado en caché.', 'error');
                        }
                    });

                    // --- Evento para ELIMINAR (DELETE) ---
                    row.querySelector('.btn-delete').addEventListener('click', (e) => {
                        const id = parseInt(e.currentTarget.getAttribute('data-id'));
                        const nombre = productosEnInventario.find(p => p.id === id)?.nombre || 'este producto';
                        
                        if (confirm(`¿Está seguro de que desea eliminar el producto "${nombre}" (ID: ${id})? Esta acción es irreversible.`)) {
                             eliminarProducto(id); 
                        }
                    });
                });
            }

            // --- Lógica DELETE ---
            async function eliminarProducto(id) {
                mostrarMensajeCRUD('Eliminando producto...', 'info');

                try {
                    const response = await fetch(API_DELETE_URL, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: id })
                    });

                    const data = await response.json();
                    
                    if (response.ok && data.exito) {
                        mostrarMensajeCRUD(data.mensaje, 'exito');
                        cargarInventario(); // Recargar la tabla
                    } else if (response.status === 409) {
                         // Código 409 Conflict: Clave foránea
                        mostrarMensajeCRUD(data.mensaje, 'error');
                    } else {
                        throw new Error(data.mensaje || data.detalle || 'Error desconocido al eliminar.');
                    }

                } catch (error) {
                    mostrarMensajeCRUD('Fallo al eliminar: ' + error.message, 'error');
                    console.error('Error FETCH DELETE:', error);
                }
            }


            // --- Lógica CREATE/UPDATE (Envío del Formulario) ---
            formProducto.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                btnGuardar.disabled = true;
                
                const productoPayload = {
                    id: document.getElementById('id').value ? parseInt(document.getElementById('id').value) : null,
                    nombre: document.getElementById('nombre').value,
                    precio: parseFloat(document.getElementById('precio').value),
                    stock: parseInt(document.getElementById('stock').value),
                    id_categoria: parseInt(document.getElementById('id_categoria').value)
                };

                const isUpdate = productoPayload.id !== null;
                const url = isUpdate ? API_UPDATE_URL : API_CREATE_URL;
                const method = isUpdate ? 'PUT' : 'POST';

                btnGuardar.innerHTML = isUpdate ? '<i class="fas fa-spinner fa-spin"></i> Actualizando...' : '<i class="fas fa-spinner fa-spin"></i> Creando...';
                
                try {
                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(productoPayload)
                    });

                    const data = await response.json();

                    if (response.ok && data.exito) {
                        const mensaje = isUpdate ? `Producto ID ${productoPayload.id} actualizado con éxito.` : data.mensaje;
                        mostrarMensajeCRUD(mensaje, 'exito');
                        cerrarModal();
                        cargarInventario(); 
                    } else if (response.status === 200 && !data.exito && isUpdate) {
                        mostrarMensajeCRUD(data.mensaje, 'info');
                        cerrarModal();
                    } else {
                        throw new Error(data.mensaje || data.detalle || 'Error desconocido en la API.');
                    }

                } catch (error) {
                    mostrarMensajeCRUD('Error de operación: ' + error.message, 'error');
                    console.error('Error FETCH:', error);
                } finally {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = isUpdate ? '<i class="fas fa-save"></i> Guardar Cambios' : '<i class="fas fa-save"></i> Guardar Producto';
                }
            });

            // --- Inicialización y Event Listeners ---
            
            btnCrearProducto.addEventListener('click', () => abrirModal(null));
            closeBtn.addEventListener('click', cerrarModal);
            
            window.addEventListener('click', (event) => {
                if (event.target == modalProducto) {
                    cerrarModal();
                }
            });

            cargarInventario(); 
        });
    </script>

</body>
</html>