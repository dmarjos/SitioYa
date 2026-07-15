<div class="col-sm-6 col-md-4">
    <div class="thumbnail">
        <img src="{$negocio->imagenCabecera()}" alt="{$negocio->nombre}">
        <div class="caption">
            <h3>{$negocio->nombre}</h3>
            <p>{$negocio->descripcion_corta}</p>
            <p><a href="/negocios/{$negocio->bns_codigo}-{$negocio->bns_nombre|slug}" class="btn btn-primary" role="button">Ver más</a></p>
        </div>
    </div>
</div>