<!--left sidebar starts-->
<div class="col-md-3">
    <div class="sidebar-left"> 
        <!-- end user basic info -->
	  	<div class="divider-line-narrow"></div>      
      	<!--menu usuario lateral-->
      	<h4 class="text-center">¿Que quieres ver?</h4>
      	<ul class="nav nav-pills nav-stacked">
            <li><a href="{Koshkil::getLink("/categorias")}">Todo</a></li>
      	{foreach $categorias as $categoria}
        	<li{if $categoria.selected} class="active"{/if}><a href="{Koshkil::getLink("/categorias/{$categoria.cat_url}")}">{$categoria.cat_nombre}</a></li>
        {/foreach}
      	</ul>
      
      	<!--spacer here-->
      	<div class="spacer-40px"></div>
	</div>
</div>
<!--left sidebar ends-->
