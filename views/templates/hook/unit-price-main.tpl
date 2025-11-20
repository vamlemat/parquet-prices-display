{**
 * Parquet Prices Display - Precio Unitario Principal
 * Se muestra como precio principal del producto
 *
 * @author ATECH
 * @version 1.0.0
 *}

{if isset($has_unit_price) && $has_unit_price}
<div class="parquet-unit-price-main parquet-price">
    <span class="price-value">{$unit_price_formatted}</span>
    <span class="price-unity">{$unity}</span>
</div>
{/if}
