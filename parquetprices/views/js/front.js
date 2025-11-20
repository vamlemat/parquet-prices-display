/**
 * Parquet Prices Display Module - Frontend JavaScript
 * 
 * @author    ATECH
 * @copyright 2025 ATECH
 * @version   1.0.0
 */

(function() {
    'use strict';

    /**
     * Inicializa el módulo cuando el DOM está listo
     */
    function initParquetPrices() {
        // Verificar que estamos en una página de producto
        if (!document.querySelector('.product-prices')) {
            return;
        }

        // Esperar a que PrestaShop cargue completamente
        if (typeof prestashop !== 'undefined') {
            prestashop.on('updatedProduct', function(event) {
                reorderPriceElements();
            });
        }

        // Ordenar elementos al cargar la página
        reorderPriceElements();
    }

    /**
     * Reordena los elementos de precio para mostrar correctamente
     */
    function reorderPriceElements() {
        var pricesContainer = document.querySelector('.product-prices');
        if (!pricesContainer) {
            return;
        }

        var unitPriceMain = pricesContainer.querySelector('.parquet-unit-price-main');
        var packagePriceSecondary = pricesContainer.querySelector('.parquet-package-price-secondary');

        // Si tenemos precio unitario, asegurar que aparezca primero
        if (unitPriceMain && packagePriceSecondary) {
            // Mover precio unitario al principio si no está ya
            if (pricesContainer.firstChild !== unitPriceMain) {
                pricesContainer.insertBefore(unitPriceMain, pricesContainer.firstChild);
            }
        }
    }

    /**
     * Ejecutar cuando el DOM esté listo
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initParquetPrices);
    } else {
        initParquetPrices();
    }
})();
