/**
 * Toast Notification para Setup Wizard
 */

window.showToast = function (type, message) {
    // Crear contenedor si no existe
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container flex flex-col gap-3'; //  usaamos clase global
        document.body.appendChild(container);
    }

    // Configuración de estilos según tipo
    const configs = {
        success: {
            bgClass: 'bg-green-500 dark:bg-green-600',
            icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            borderClass: 'border-green-600 dark:border-green-500'
        },
        error: {
            bgClass: 'bg-red-500 dark:bg-red-600',
            icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            borderClass: 'border-red-600 dark:border-red-500'
        },
        warning: {
            bgClass: 'bg-yellow-500 dark:bg-yellow-600',
            icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
            borderClass: 'border-yellow-600 dark:border-yellow-500'
        },
        info: {
            bgClass: 'bg-blue-500 dark:bg-blue-600',
            icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            borderClass: 'border-blue-600 dark:border-blue-500'
        }
    };

    const config = configs[type] || configs.info;

    // Crear toast
    const toast = document.createElement('div');
    const toastClasses = [
        'pointer-events-auto',
        'transform',
        'transition-all',
        'duration-500',
        'ease-out',
        'translate-x-0',
        'opacity-0',
        'max-w-md',
        'w-full',
        'bg-white',
        'dark:bg-gray-800',
        'shadow-2xl',
        'rounded-xl',
        'border-l-4',
        config.borderClass,
        'overflow-hidden'
    ];

    toast.className = toastClasses.join(' ');

    // Construir HTML del toast
    const toastHTML = `
        <div class="p-4">
            <div class="flex items-start space-x-4">
                <!-- Icono -->
                <div class="flex-shrink-0 ${config.bgClass} rounded-lg p-2 text-white shadow-lg">
                    ${config.icon}
                </div>
                
                <!-- Contenido -->
                <div class="flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mb-1">
                        ${type.charAt(0).toUpperCase() + type.slice(1)}
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                        ${message}
                    </p>
                </div>

                <!-- Botón cerrar -->
                <button 
                    class="flex-shrink-0 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors duration-200 focus:outline-none p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Barra de progreso -->
            <div class="mt-3 h-1 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="toast-progress ${config.bgClass} h-full rounded-full transition-all duration-[5000ms] ease-linear w-full"></div>
            </div>
        </div>
    `;

    toast.innerHTML = toastHTML;

    // Event listener para botón cerrar
    const closeBtn = toast.querySelector('button');
    closeBtn.addEventListener('click', function () {
        removeToast(toast, container);
    });

    // Agregar al contenedor
    container.appendChild(toast);

    // Animar entrada
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            toast.style.opacity = '1';

            // Iniciar barra de progreso
            const progressBar = toast.querySelector('.toast-progress');
            if (progressBar) {
                setTimeout(() => {
                    progressBar.style.width = '0%';
                }, 100);
            }
        });
    });

    // Auto-eliminar después de 5 segundos
    setTimeout(() => {
        removeToast(toast, container);
    }, 5000);
};

/**
 * Función para remover toast con animación
 */
function removeToast(toast, container) {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';

    setTimeout(() => {
        toast.remove();

        // Limpiar contenedor si está vacío
        if (container && container.children.length === 0) {
            container.remove();
        }
    }, 500);
}

/**
 * Inicializar listeners de Livewire
 */
document.addEventListener('livewire:init', () => {
    // Sistema de Notificaciones Toast
    Livewire.on('notify', (event) => {
        const data = Array.isArray(event) ? event[0] : event;
        window.showToast(data.type, data.message);
    });

    // Setup completo - Redirección
    Livewire.on('setupComplete', () => {
        window.showToast('success', 'Instalación completada! Redirigiendo al sistema...');
        setTimeout(() => {
            window.location.href = '/';
        }, 3000);
    });
});