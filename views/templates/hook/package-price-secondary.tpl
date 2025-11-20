{**
 * Parquet Prices Display - Precio del Paquete Secundario
 * Se muestra debajo del precio unitario
 *
 * @author ATECH
 * @version 1.0.0
 *}

{if isset($has_unit_price) && $has_unit_price}
<div class="parquet-package-price-secondary parquet-price">
    <span class="price-label">{l s='Precio por paquete:' mod='parquetprices'}</span>
    <span class="price-value">{$package_price_formatted}</span>
</div>
{/if}
