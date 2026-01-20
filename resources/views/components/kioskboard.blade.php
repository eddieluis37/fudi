{{-- 
    Componente KioskBoard - Teclado Virtual
    Uso: <x-kioskboard />
    
    Props opcionales:
    - theme: 'light' | 'dark' | 'flat' | 'material' | 'oldschool' (default: 'flat')
    - language: 'es' | 'en' | 'fr' etc. (default: 'es')
    - allowRealKeyboard: boolean (default: false)
    - capsLockActive: boolean (default: true)
    - keysFontSize: string (default: '22px')
--}}

@props([
    'theme' => config('kioskboard.theme', 'flat'),
    'language' => config('kioskboard.language', 'es'),
    'allowRealKeyboard' => config('kioskboard.allow_real_keyboard', false),
    'allowMobileKeyboard' => config('kioskboard.allow_mobile_keyboard', false),
    'capsLockActive' => config('kioskboard.caps_lock_active', true),
    'keysFontSize' => config('kioskboard.keys_font_size', '22px'),
    'autoScroll' => config('kioskboard.auto_scroll', true),
])

@once
    @push('scripts')
        <script>
            /**
             * Configuración Global de KioskBoard
             * Sistema de Teclado Virtual Enterprise
             * @version 1.0.0
             */
            (function() {
                'use strict';

                // Verificar que KioskBoard esté disponible
                if (typeof KioskBoard === 'undefined') {
                    console.error('KioskBoard no está cargado. Asegúrate de incluir kioskboard-aio-2.3.0.min.js');
                    return;
                }

                // Configuración de teclas en español (layout QWERTY)
                const KEYBOARD_LAYOUT_ES = {
                    keysArrayOfObjects: [{
                            "0": "Q",
                            "1": "W",
                            "2": "E",
                            "3": "R",
                            "4": "T",
                            "5": "Y",
                            "6": "U",
                            "7": "I",
                            "8": "O",
                            "9": "P"
                        },
                        {
                            "0": "A",
                            "1": "S",
                            "2": "D",
                            "3": "F",
                            "4": "G",
                            "5": "H",
                            "6": "J",
                            "7": "K",
                            "8": "L",
                            "9": "Ñ"
                        },
                        {
                            "0": "Z",
                            "1": "X",
                            "2": "C",
                            "3": "V",
                            "4": "B",
                            "5": "N",
                            "6": "M",
                            "7": ",",
                            "8": ".",
                            "9": "@"
                        }
                    ],
                    keysSpecialCharsArrayOfStrings: [
                        "#", "$", "%", "&", "+", "-", "*", "/", "=",
                        "(", ")", "[", "]", "{", "}", ":", ";", "?", "¿",
                        "!", "¡", "_", "\"", "'", "|", "\\", "~"
                    ],
                    keysNumpadArrayOfNumbers: [1, 2, 3, 4, 5, 6, 7, 8, 9, 0]
                };

                // Configuración de teclas en inglés (layout QWERTY)
                const KEYBOARD_LAYOUT_EN = {
                    keysArrayOfObjects: [{
                            "0": "Q",
                            "1": "W",
                            "2": "E",
                            "3": "R",
                            "4": "T",
                            "5": "Y",
                            "6": "U",
                            "7": "I",
                            "8": "O",
                            "9": "P"
                        },
                        {
                            "0": "A",
                            "1": "S",
                            "2": "D",
                            "3": "F",
                            "4": "G",
                            "5": "H",
                            "6": "J",
                            "7": "K",
                            "8": "L"
                        },
                        {
                            "0": "Z",
                            "1": "X",
                            "2": "C",
                            "3": "V",
                            "4": "B",
                            "5": "N",
                            "6": "M",
                            "7": ",",
                            "8": ".",
                            "9": "@"
                        }
                    ],
                    keysSpecialCharsArrayOfStrings: [
                        "#", "$", "%", "&", "+", "-", "*", "/", "=",
                        "(", ")", "[", "]", "{", "}", ":", ";", "?",
                        "!", "_", "\"", "'", "|", "\\", "~"
                    ],
                    keysNumpadArrayOfNumbers: [1, 2, 3, 4, 5, 6, 7, 8, 9, 0]
                };

                // Selector de layout según idioma
                const getKeyboardLayout = (language) => {
                    const layouts = {
                        'es': KEYBOARD_LAYOUT_ES,
                        'en': KEYBOARD_LAYOUT_EN,
                        // Agregar más idiomas aquí si es necesario
                    };
                    return layouts[language] || KEYBOARD_LAYOUT_EN;
                };

                // Configuración base del teclado
                const initializeKioskBoard = () => {
                    const language = @js($language);
                    const layout = getKeyboardLayout(language);

                    const config = {
                        // ============================================
                        // CONFIGURACIÓN DE TECLAS
                        // ============================================
                        keysArrayOfObjects: layout.keysArrayOfObjects,
                        keysJsonUrl: null, // Usamos array en lugar de JSON externo
                        keysSpecialCharsArrayOfStrings: layout.keysSpecialCharsArrayOfStrings,
                        keysNumpadArrayOfNumbers: layout.keysNumpadArrayOfNumbers,

                        // ============================================
                        // IDIOMA Y TEMA
                        // ============================================
                        language: language,
                        theme: @js($theme),

                        // ============================================
                        // COMPORTAMIENTO DEL TECLADO
                        // ============================================
                        capsLockActive: @json($capsLockActive),
                        allowRealKeyboard: @json($allowRealKeyboard),
                        allowMobileKeyboard: @json($allowMobileKeyboard),

                        // ============================================
                        // ANIMACIONES
                        // ============================================
                        cssAnimations: true,
                        cssAnimationsDuration: 360,
                        cssAnimationsStyle: 'slide', // 'slide' | 'fade'

                        // ============================================
                        // CONFIGURACIÓN DE TECLAS ESPECIALES
                        // ============================================
                        keysAllowSpacebar: true,
                        keysSpacebarText: language === 'es' ? 'Espacio' : 'Space',

                        // ============================================
                        // ESTILOS DE FUENTE
                        // ============================================
                        keysFontFamily: 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
                        keysFontSize: @js($keysFontSize),
                        keysFontWeight: 'normal',
                        keysIconSize: '25px',

                        // ============================================
                        // COMPORTAMIENTO DE SCROLL
                        // ============================================
                        autoScroll: @json($autoScroll),
                    };

                    try {
                        KioskBoard.init(config);
                        console.log('✅ KioskBoard inicializado correctamente');
                    } catch (error) {
                        console.error('❌ Error al inicializar KioskBoard:', error);
                    }
                };

                // Función para activar el teclado en elementos específicos
                const runKioskBoard = () => {
                    try {
                        // Activar en todos los elementos con clase .kioskboard
                        KioskBoard.run('.kioskboard', {});

                        // Activar en inputs de Livewire si existen
                        KioskBoard.run('input[wire\\:model]', {});
                        KioskBoard.run('textarea[wire\\:model]', {});

                        console.log('✅ KioskBoard activado en elementos');
                    } catch (error) {
                        console.error('❌ Error al ejecutar KioskBoard:', error);
                    }
                };

                // ============================================
                // INICIALIZACIÓN
                // ============================================

                // Esperar a que el DOM esté listo
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', () => {
                        initializeKioskBoard();
                        runKioskBoard();
                    });
                } else {
                    initializeKioskBoard();
                    runKioskBoard();
                }

                // ============================================
                // INTEGRACIÓN CON LIVEWIRE
                // ============================================

                // Reinicializar después de actualizaciones de Livewire
                if (typeof Livewire !== 'undefined') {
                    Livewire.hook('message.processed', (message, component) => {
                        // Pequeño delay para asegurar que el DOM se haya actualizado
                        setTimeout(() => {
                            runKioskBoard();
                        }, 100);
                    });

                    // Escuchar eventos de navegación de Livewire (Wire Navigate)
                    document.addEventListener('livewire:navigated', () => {
                        setTimeout(() => {
                            runKioskBoard();
                        }, 100);
                    });

                    console.log('✅ KioskBoard integrado con Livewire');
                }

                // ============================================
                // API GLOBAL (opcional)
                // ============================================

                // Exponer funciones útiles globalmente
                window.KioskBoardHelper = {
                    /**
                     * Reinicializar el teclado manualmente
                     */
                    reinitialize: () => {
                        runKioskBoard();
                    },

                    /**
                     * Activar el teclado en un elemento específico
                     * @param {string} selector - Selector CSS del elemento
                     */
                    activateOn: (selector) => {
                        try {
                            KioskBoard.run(selector, {});
                            console.log(`✅ KioskBoard activado en: ${selector}`);
                        } catch (error) {
                            console.error(`❌ Error al activar KioskBoard en ${selector}:`, error);
                        }
                    },

                    /**
                     * Desactivar el teclado (útil para modales o formularios específicos)
                     */
                    deactivate: () => {
                        // KioskBoard no tiene método nativo de desactivación
                        // pero podemos remover las clases o eventos si es necesario
                        console.log('ℹ️ KioskBoard desactivación solicitada');
                    }
                };

                console.log('🎹 KioskBoard Helper cargado. Usa window.KioskBoardHelper para control manual');

            })
            ();
        </script>
    @endpush

    {{-- Estilos personalizados opcionales --}}
    @push('styles')
        <style>
            /* Personalización del teclado virtual */
            #KioskBoard-VirtualKeyboard {
                z-index: 9999 !important;
            }

            /* Mejorar visibilidad en modo oscuro */
            .dark #KioskBoard-VirtualKeyboard {
                filter: brightness(0.9);
            }

            /* Animación suave al mostrar el teclado */
            #KioskBoard-VirtualKeyboard.kioskboard-with-animation {
                transition: all 0.36s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* Estilos para inputs que usan el teclado virtual */
            input.kioskboard:focus,
            textarea.kioskboard:focus {
                outline: 2px solid #3b82f6;
                outline-offset: 2px;
            }

            /* Indicador visual de que el input tiene teclado virtual */
            input.kioskboard,
            textarea.kioskboard {
                position: relative;
            }

            input.kioskboard::after,
            textarea.kioskboard::after {
                content: '⌨️';
                position: absolute;
                right: 8px;
                top: 50%;
                transform: translateY(-50%);
                pointer-events: none;
                opacity: 0.5;
            }
        </style>
    @endpush
@endonce
