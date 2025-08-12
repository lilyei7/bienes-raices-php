// JavaScript principal para el sistema de bienes raíces

document.addEventListener('DOMContentLoaded', function() {
    
    // Navegación móvil
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Filtros de propiedades
    const filtros = {
        tipo: '',
        operacion: '',
        precio_min: 0,
        precio_max: 50000000,
        habitaciones: '',
        ciudad: ''
    };
    
    // Inicializar filtros
    initializarFiltros();
    
    // Búsqueda en tiempo real
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(buscarPropiedades, 300));
    }
    
    // Favoritos (usando localStorage)
    initializarFavoritos();
    
    // Galería de imágenes
    initializarGaleria();
    
    // Validación de formularios
    initializarValidacion();
    
    // Slider de precios
    initializarSliderPrecios();
    
    // Mapa (si existe)
    if (typeof initializarMapa === 'function') {
        initializarMapa();
    }
});

// Función para debounce en búsquedas
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Inicializar sistema de filtros
function initializarFiltros() {
    const filterChips = document.querySelectorAll('.filter-chip');
    filterChips.forEach(chip => {
        chip.addEventListener('click', function() {
            // Remover active de chips del mismo grupo
            const grupo = this.dataset.grupo;
            if (grupo) {
                document.querySelectorAll(`[data-grupo="${grupo}"]`).forEach(c => {
                    c.classList.remove('active');
                });
            }
            
            // Activar chip actual
            this.classList.add('active');
            
            // Aplicar filtro
            aplicarFiltro(this.dataset.filtro, this.dataset.valor);
        });
    });
}

function aplicarFiltro(tipo, valor) {
    filtros[tipo] = valor;
    filtrarPropiedades();
}

function filtrarPropiedades() {
    const propiedades = document.querySelectorAll('.property-card');
    
    propiedades.forEach(propiedad => {
        let mostrar = true;
        
        // Filtrar por tipo
        if (filtros.tipo && propiedad.dataset.tipo !== filtros.tipo) {
            mostrar = false;
        }
        
        // Filtrar por operación
        if (filtros.operacion && propiedad.dataset.operacion !== filtros.operacion) {
            mostrar = false;
        }
        
        // Filtrar por precio
        const precio = parseFloat(propiedad.dataset.precio);
        if (precio < filtros.precio_min || precio > filtros.precio_max) {
            mostrar = false;
        }
        
        // Filtrar por habitaciones
        if (filtros.habitaciones && propiedad.dataset.habitaciones !== filtros.habitaciones) {
            mostrar = false;
        }
        
        // Mostrar/ocultar propiedad
        propiedad.style.display = mostrar ? 'block' : 'none';
    });
    
    actualizarContadorResultados();
}

function buscarPropiedades() {
    const query = document.getElementById('search-input').value.toLowerCase();
    const propiedades = document.querySelectorAll('.property-card');
    
    propiedades.forEach(propiedad => {
        const titulo = propiedad.querySelector('.property-title').textContent.toLowerCase();
        const descripcion = propiedad.querySelector('.property-description').textContent.toLowerCase();
        const ubicacion = propiedad.dataset.ubicacion?.toLowerCase() || '';
        
        const coincide = titulo.includes(query) || 
                        descripcion.includes(query) || 
                        ubicacion.includes(query);
        
        propiedad.style.display = coincide ? 'block' : 'none';
    });
    
    actualizarContadorResultados();
}

function actualizarContadorResultados() {
    const propiedadesVisibles = document.querySelectorAll('.property-card[style*="block"], .property-card:not([style])');
    const contador = document.getElementById('results-counter');
    if (contador) {
        contador.textContent = `${propiedadesVisibles.length} propiedades encontradas`;
    }
}

// Sistema de favoritos
function initializarFavoritos() {
    const botonesFavoritos = document.querySelectorAll('.btn-favorito');
    
    botonesFavoritos.forEach(btn => {
        const propiedadId = btn.dataset.propiedadId;
        
        // Verificar si ya está en favoritos
        if (esFavorito(propiedadId)) {
            btn.classList.add('active');
            btn.innerHTML = '❤️';
        }
        
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            toggleFavorito(propiedadId, btn);
        });
    });
}

function toggleFavorito(propiedadId, btn) {
    let favoritos = JSON.parse(localStorage.getItem('favoritos_propiedades')) || [];
    
    if (favoritos.includes(propiedadId)) {
        // Remover de favoritos
        favoritos = favoritos.filter(id => id !== propiedadId);
        btn.classList.remove('active');
        btn.innerHTML = '🤍';
        mostrarNotificacion('Propiedad removida de favoritos');
    } else {
        // Agregar a favoritos
        favoritos.push(propiedadId);
        btn.classList.add('active');
        btn.innerHTML = '❤️';
        mostrarNotificacion('Propiedad agregada a favoritos');
    }
    
    localStorage.setItem('favoritos_propiedades', JSON.stringify(favoritos));
}

function esFavorito(propiedadId) {
    const favoritos = JSON.parse(localStorage.getItem('favoritos_propiedades')) || [];
    return favoritos.includes(propiedadId);
}

// Galería de imágenes
function initializarGaleria() {
    const galeriaMain = document.getElementById('galeria-main');
    const galeriaThumbs = document.querySelectorAll('.galeria-thumb');
    
    galeriaThumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Remover active de todos los thumbs
            galeriaThumbs.forEach(t => t.classList.remove('active'));
            
            // Activar thumb actual
            this.classList.add('active');
            
            // Cambiar imagen principal
            if (galeriaMain) {
                galeriaMain.src = this.src;
                galeriaMain.alt = this.alt;
            }
        });
    });
}

// Validación de formularios
function initializarValidacion() {
    const formularios = document.querySelectorAll('form[data-validate]');
    
    formularios.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validarFormulario(this)) {
                e.preventDefault();
            }
        });
        
        // Validación en tiempo real
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validarCampo(this);
            });
        });
    });
}

function validarFormulario(form) {
    let valido = true;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        if (!validarCampo(input)) {
            valido = false;
        }
    });
    
    return valido;
}

function validarCampo(input) {
    const valor = input.value.trim();
    let valido = true;
    let mensaje = '';
    
    // Validar campo requerido
    if (input.hasAttribute('required') && !valor) {
        valido = false;
        mensaje = 'Este campo es obligatorio';
    }
    
    // Validar email
    if (input.type === 'email' && valor) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(valor)) {
            valido = false;
            mensaje = 'Ingrese un email válido';
        }
    }
    
    // Validar teléfono
    if (input.type === 'tel' && valor) {
        const telRegex = /^[\d\s\-\+\(\)]+$/;
        if (!telRegex.test(valor)) {
            valido = false;
            mensaje = 'Ingrese un teléfono válido';
        }
    }
    
    // Mostrar/ocultar mensaje de error
    mostrarErrorCampo(input, valido, mensaje);
    
    return valido;
}

function mostrarErrorCampo(input, valido, mensaje) {
    // Remover mensaje de error anterior
    const errorAnterior = input.parentNode.querySelector('.error-message');
    if (errorAnterior) {
        errorAnterior.remove();
    }
    
    if (!valido && mensaje) {
        // Agregar clase de error
        input.classList.add('error');
        
        // Crear mensaje de error
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message text-red-600 text-sm mt-1';
        errorDiv.textContent = mensaje;
        
        input.parentNode.appendChild(errorDiv);
    } else {
        input.classList.remove('error');
    }
}

// Slider de precios
function initializarSliderPrecios() {
    const sliderMin = document.getElementById('precio-min');
    const sliderMax = document.getElementById('precio-max');
    const displayMin = document.getElementById('precio-min-display');
    const displayMax = document.getElementById('precio-max-display');
    
    if (sliderMin && sliderMax) {
        sliderMin.addEventListener('input', function() {
            filtros.precio_min = parseFloat(this.value);
            if (displayMin) displayMin.textContent = formatearPrecio(this.value);
            filtrarPropiedades();
        });
        
        sliderMax.addEventListener('input', function() {
            filtros.precio_max = parseFloat(this.value);
            if (displayMax) displayMax.textContent = formatearPrecio(this.value);
            filtrarPropiedades();
        });
    }
}

// Utilidades
function formatearPrecio(precio) {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
        minimumFractionDigits: 0
    }).format(precio);
}

function mostrarNotificacion(mensaje, tipo = 'success') {
    // Crear elemento de notificación
    const notificacion = document.createElement('div');
    notificacion.className = `notification fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${tipo === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    notificacion.textContent = mensaje;
    
    document.body.appendChild(notificacion);
    
    // Animación de entrada
    setTimeout(() => notificacion.classList.add('show'), 100);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        notificacion.classList.remove('show');
        setTimeout(() => notificacion.remove(), 300);
    }, 3000);
}

// Funciones para compartir
function compartirPropiedad(id, titulo) {
    if (navigator.share) {
        navigator.share({
            title: titulo,
            url: `${window.location.origin}/detalle.php?id=${id}`
        });
    } else {
        // Fallback: copiar al clipboard
        const url = `${window.location.origin}/detalle.php?id=${id}`;
        navigator.clipboard.writeText(url).then(() => {
            mostrarNotificacion('Enlace copiado al portapapeles');
        });
    }
}

// Funciones para el modo oscuro
function toggleModoOscuro() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('dark_mode', isDark);
}

// Inicializar modo oscuro
if (localStorage.getItem('dark_mode') === 'true') {
    document.body.classList.add('dark-mode');
}
