<?php
/**
 * Parquet Prices Display Module
 *
 * @author    ATECH
 * @copyright 2025 ATECH
 * @license   Academic Free License (AFL 3.0)
 * @version   1.0.0
 * @link      https://github.com/vamlemat/parquet-prices-display
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class ParquetPrices extends Module
{
    public function __construct()
    {
        $this->name = 'parquetprices';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'ATECH';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = array('min' => '1.8.2', 'max' => _PS_VERSION_);
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Parquet Prices Display');
        $this->description = $this->l('Invierte la visualización de precios en productos con precio unitario, mostrando el precio/m² como principal.');
        $this->confirmUninstall = $this->l('¿Estás seguro de que deseas desinstalar este módulo?');
    }

    /**
     * Instalación del módulo
     */
    public function install()
    {
        return parent::install()
            && $this->registerHook('header')
            && $this->registerHook('displayProductPriceBlock')
            && $this->registerHook('actionFrontControllerSetVariables');
    }

    /**
     * Desinstalación del módulo
     */
    public function uninstall()
    {
        return parent::uninstall();
    }

    /**
     * Hook header - Carga archivos CSS y JS en el frontend
     */
    public function hookHeader($params)
    {
        // Solo cargar en páginas de producto
        if ($this->context->controller->php_self == 'product') {
            $this->context->controller->addCSS($this->_path . 'views/css/front.css');
            $this->context->controller->addJS($this->_path . 'views/js/front.js');
        }
    }

    /**
     * Hook displayProductPriceBlock - Intercepta la visualización de precios
     * 
     * @param array $params Parámetros del hook
     * @return string|null HTML generado o null
     */
    public function hookDisplayProductPriceBlock($params)
    {
        // Verificar que tengamos un producto
        if (!isset($params['product']) || empty($params['product'])) {
            return null;
        }

        $product = $params['product'];
        $type = isset($params['type']) ? $params['type'] : '';

        // Solo procesar si es el tipo 'unit_price' y el producto tiene precio unitario
        if ($type === 'unit_price' && $this->hasUnitPrice($product)) {
            // Preparar variables para el template
            $this->context->smarty->assign(array(
                'unit_price' => $this->formatPrice($product['unit_price']),
                'unity' => $product['unity'],
                'unit_price_full' => $this->formatPrice($product['unit_price']) . ' ' . $product['unity'],
            ));

            return $this->display(__FILE__, 'views/templates/hook/unit-price-main.tpl');
        }

        // Para el precio del paquete (precio principal)
        if ($type === 'price' && $this->hasUnitPrice($product)) {
            $this->context->smarty->assign(array(
                'package_price' => $this->formatPrice($product['price']),
                'package_price_amount' => $product['price'],
            ));

            return $this->display(__FILE__, 'views/templates/hook/package-price-secondary.tpl');
        }

        return null;
    }

    /**
     * Hook actionFrontControllerSetVariables - Inyecta variables adicionales
     * 
     * @param array $params Parámetros del hook
     */
    public function hookActionFrontControllerSetVariables($params)
    {
        // Verificar si estamos en página de producto
        if ($this->context->controller->php_self !== 'product') {
            return;
        }

        // Obtener el producto actual
        $product = $this->context->controller->getProduct();
        
        if (!$product || !$this->hasUnitPrice($product)) {
            return;
        }

        // Añadir variables Smarty personalizadas
        $params['templateVars']['parquet_has_unit_price'] = true;
        $params['templateVars']['parquet_unit_price'] = $this->formatPrice($product->unit_price);
        $params['templateVars']['parquet_unity'] = $product->unity;
    }

    /**
     * Verifica si un producto tiene precio unitario configurado
     * 
     * @param array|object $product Datos del producto
     * @return bool True si tiene precio unitario
     */
    private function hasUnitPrice($product)
    {
        // Convertir objeto a array si es necesario
        $productArray = is_object($product) ? (array)$product : $product;

        // Verificar que exista unit_price y unity
        $hasUnitPrice = isset($productArray['unit_price']) && $productArray['unit_price'] > 0;
        $hasUnity = isset($productArray['unity']) && !empty($productArray['unity']);

        return $hasUnitPrice && $hasUnity;
    }

    /**
     * Formatea un precio según la configuración de PrestaShop
     * 
     * @param float $price Precio a formatear
     * @return string Precio formateado
     */
    private function formatPrice($price)
    {
        return Tools::displayPrice($price);
    }

    /**
     * Página de configuración del módulo (para futuras versiones)
     */
    public function getContent()
    {
        $output = '';

        // Mensaje informativo
        $output .= $this->displayInformation();

        return $output;
    }

    /**
     * Muestra información sobre el módulo
     */
    private function displayInformation()
    {
        $html = '<div class="alert alert-info">';
        $html .= '<h4>' . $this->l('Módulo Parquet Prices Display') . '</h4>';
        $html .= '<p>' . $this->l('Este módulo funciona automáticamente sin necesidad de configuración.') . '</p>';
        $html .= '<p>' . $this->l('Para que funcione correctamente, asegúrate de que tus productos tienen:') . '</p>';
        $html .= '<ul>';
        $html .= '<li>' . $this->l('Precio por unidad configurado') . '</li>';
        $html .= '<li>' . $this->l('Unidad de medida definida (m², ml, kg, etc.)') . '</li>';
        $html .= '</ul>';
        $html .= '<p><strong>' . $this->l('Ruta:') . '</strong> ' . $this->l('Catálogo → Productos → [Producto] → Pestaña "Precios"') . '</p>';
        $html .= '<hr>';
        $html .= '<p>' . $this->l('Versión:') . ' ' . $this->version . '</p>';
        $html .= '<p>' . $this->l('Autor:') . ' ' . $this->author . '</p>';
        $html .= '<p><a href="https://github.com/vamlemat/parquet-prices-display" target="_blank">' . $this->l('Documentación en GitHub') . '</a></p>';
        $html .= '</div>';

        return $html;
    }
}
